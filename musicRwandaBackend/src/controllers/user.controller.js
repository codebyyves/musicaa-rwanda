import { Op } from "sequelize";
import { asyncHandler } from "../utils/asyncHandler.js";
import ApiError from "../utils/ApiError.js";
import User from "../models/user.model.js";
import Video from "../models/video.model.js";
import Subscription from "../models/subscription.model.js";
import { uplodOnCloudinary } from "../utils/cloudinary.js";
import { ApiResponse } from "../utils/ApiResponse.js";
import jsonwebtoken from "jsonwebtoken";
import aj from "../utils/arcjet.js";
import emailVerificationLink from "../utils/emailVerify.js";

const generateAccessAndRefreshToken = async (userId) => {
    try {
        const user = await User.findByPk(userId);
        const accessToken = user.generateAccessToken();
        const refreshToken = user.generateRefreshToken();

        user.refreshToken = refreshToken;
        await user.save({ validate: false });

        return { accessToken, refreshToken };
    } catch (error) {
        throw new ApiError(
            500,
            "Something went wrong while generating refresh and access token"
        );
    }
};

const parseArtistFields = (body = {}) => {
    const fields = {};
    if (body.is_artist !== undefined) {
        fields.is_artist = [true, "true", "1", 1].includes(body.is_artist);
    }
    if (body.stage_name !== undefined) fields.stage_name = body.stage_name;
    if (body.stageName !== undefined) fields.stage_name = body.stageName;
    if (body.bio !== undefined) fields.bio = body.bio;
    if (body.city !== undefined) fields.city = body.city || "Kigali";
    if (body.region !== undefined) fields.region = body.region || "Kigali";
    if (body.genre !== undefined) fields.genre = body.genre;
    return fields;
};

const registerUser = asyncHandler(async (req, res) => {
    const { fullName, username, email, password } = req.body;
    if (
        [fullName, email, username, password].some(
            (field) => !field || String(field).trim() === ""
        )
    ) {
        throw new ApiError(400, "All fields are required");
    }

    const decision = await aj.protect(req, { email });
    if (decision.isDenied()) {
        if (decision.reason?.isEmail?.()) {
            throw new ApiError(403, "Improper Email");
        }
        throw new ApiError(403, "Forbidden");
    }

    const existedUser = await User.findOne({
        where: {
            [Op.or]: [
                { username: String(username).toLowerCase() },
                { email: String(email).toLowerCase() },
            ],
        },
    });
    if (existedUser) {
        throw new ApiError(409, "User with email or username already exists");
    }

    const avatarLocalPath = req.files?.avatar?.[0]?.path;
    const coverImageLocalPath = req.files?.coverImage?.[0]?.path;

    const avatar = avatarLocalPath
        ? await uplodOnCloudinary(avatarLocalPath)
        : null;
    const coverImage = coverImageLocalPath
        ? await uplodOnCloudinary(coverImageLocalPath)
        : null;

    const user = await User.create({
        fullName,
        username: String(username).toLowerCase(),
        email: String(email).toLowerCase(),
        password,
        avatar: avatar?.url || avatar?.secure_url || null,
        coverImage: coverImage?.url || coverImage?.secure_url || null,
        watchHistory: [],
        ...parseArtistFields(req.body),
    });

    const createdUser = await User.findByPk(user.id, {
        attributes: { exclude: ["password", "refreshToken"] },
    });

    if (!createdUser) {
        throw new ApiError(
            500,
            "Something went wrong while registering the user"
        );
    }

    return res
        .status(201)
        .json(
            new ApiResponse(200, createdUser, "User registered Successfully")
        );
});

const loginUser = asyncHandler(async (req, res) => {
    const { username, email, password } = req.body;

    if (!username && !email) {
        throw new ApiError(400, "username or email is required");
    }

    const user = await User.findOne({
        where: {
            [Op.or]: [
                username ? { username: String(username).toLowerCase() } : null,
                email ? { email: String(email).toLowerCase() } : null,
            ].filter(Boolean),
        },
    });

    if (!user) {
        throw new ApiError(404, "User doesn't exist.");
    }

    const isPasswordValid = await user.isPasswordCorrect(password);

    if (!isPasswordValid) {
        throw new ApiError(404, "User doesn't exist.");
    }

    const { accessToken, refreshToken } = await generateAccessAndRefreshToken(
        user.id
    );

    const loggedInUser = await User.findByPk(user.id, {
        attributes: { exclude: ["password", "refreshToken"] },
    });

    const options = {
        httpOnly: true,
        secure: process.env.NODE_ENV === "production",
    };

    return res
        .status(200)
        .cookie("accessToken", accessToken, options)
        .cookie("refreshToken", refreshToken, options)
        .json(
            new ApiResponse(200, {
                user: loggedInUser,
                refreshToken,
                accessToken,
            })
        );
});

const logoutUser = asyncHandler(async (req, res) => {
    await User.update(
        { refreshToken: null },
        { where: { id: req.user.id } }
    );

    const options = {
        httpOnly: true,
        secure: process.env.NODE_ENV === "production",
    };

    return res
        .status(200)
        .clearCookie("accessToken", options)
        .clearCookie("refreshToken", options)
        .json(new ApiResponse(200, "User logged out successfully"));
});

const refreshAccessToken = asyncHandler(async (req, res) => {
    const incomingRefreshToken =
        req.cookies?.refreshToken || req.body.refreshToken;
    if (!incomingRefreshToken) {
        throw new ApiError(401, "unauthorized request");
    }

    try {
        const decodedToken = jsonwebtoken.verify(
            incomingRefreshToken,
            process.env.REFRESH_TOKEN_SECRET
        );

        const userId = decodedToken?.id ?? decodedToken?._id;
        const user = await User.findByPk(userId);

        if (!user) {
            throw new ApiError(401, "Invalid refresh Token");
        }

        if (incomingRefreshToken !== user.refreshToken) {
            throw new ApiError(401, "refresh Token is expired or wrong");
        }

        const options = {
            httpOnly: true,
            secure: process.env.NODE_ENV === "production",
        };

        const { accessToken, refreshToken: newRefreshToken } =
            await generateAccessAndRefreshToken(user.id);

        return res
            .status(200)
            .cookie("accessToken", accessToken, options)
            .cookie("refreshToken", newRefreshToken, options)
            .json(
                new ApiResponse(
                    200,
                    { accessToken, refreshToken: newRefreshToken },
                    "Access token refreshed"
                )
            );
    } catch (error) {
        throw new ApiError(401, error?.message || "Invalid Refresh Token");
    }
});

const changeCurrentPassword = asyncHandler(async (req, res) => {
    const { oldPassword, newPassword } = req.body;

    const user = await User.findByPk(req.user.id);

    const isPasswordCorrect = await user.isPasswordCorrect(oldPassword);

    if (!isPasswordCorrect) {
        throw new ApiError(400, "Invalid old password");
    }

    user.password = newPassword;
    await user.save();

    return res
        .status(200)
        .json(new ApiResponse(200, {}, "Password changed successfully"));
});

const getCurrentUser = asyncHandler(async (req, res) => {
    return res
        .status(200)
        .json(
            new ApiResponse(200, req.user, "Current user fetched successfully")
        );
});

const updateAccountDetails = asyncHandler(async (req, res) => {
    const { fullName, email } = req.body;

    if (!fullName && !email) {
        throw new ApiError(400, "All fields are required");
    }

    const user = await User.findByPk(req.user.id);

    if (fullName) user.fullName = fullName;
    if (email) {
        user.email = String(email).toLowerCase();
        user.verifiedEmail = false;
    }

    await user.save();

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                user.toJSON(),
                "Account details updated successfully"
            )
        );
});

const updateArtistProfile = asyncHandler(async (req, res) => {
    const user = await User.findByPk(req.user.id);
    if (!user) {
        throw new ApiError(404, "User not found");
    }

    const fields = parseArtistFields(req.body);
    if (Object.keys(fields).length === 0) {
        throw new ApiError(400, "No artist fields were provided");
    }

    // Becoming an artist is explicit: at least one artist field implies opt-in.
    if (fields.is_artist === undefined && user.is_artist === false) {
        fields.is_artist = true;
    }

    await user.update(fields);

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                user.toJSON(),
                "Artist profile updated successfully"
            )
        );
});

const getArtists = asyncHandler(async (req, res) => {
    const { genre, limit = 20, page = 1 } = req.query;
    const where = { is_artist: true };
    if (genre) where.genre = genre;

    const offset = (Math.max(Number(page), 1) - 1) * Number(limit);
    const { rows, count } = await User.findAndCountAll({
        where,
        attributes: { exclude: ["password", "refreshToken"] },
        order: [["createdAt", "DESC"]],
        limit: Math.min(Number(limit) || 20, 100),
        offset,
    });

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                { artists: rows, total: count, page: Number(page) },
                "Rwandan artists fetched successfully"
            )
        );
});

const updateUserAvatar = asyncHandler(async (req, res) => {
    const avatarLocalPath = req.file?.path;

    if (!avatarLocalPath) {
        throw new ApiError(400, "Avatar file is missing");
    }

    const newCloudinaryAvatar = await uplodOnCloudinary(avatarLocalPath);

    if (!newCloudinaryAvatar?.url && !newCloudinaryAvatar?.secure_url) {
        throw new ApiError(400, "Error while uploading avatar");
    }

    const user = await User.findByPk(req.user.id);
    user.avatar =
        newCloudinaryAvatar.url || newCloudinaryAvatar.secure_url;
    await user.save();

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                user.toJSON(),
                "Avatar updated successfully"
            )
        );
});

const updateCoverImage = asyncHandler(async (req, res) => {
    const coverImageLocalPath = req.file?.path;

    if (!coverImageLocalPath) {
        throw new ApiError(400, "Cover Image file is missing");
    }

    const newCloudinaryCoverImage = await uplodOnCloudinary(
        coverImageLocalPath
    );

    if (
        !newCloudinaryCoverImage?.url &&
        !newCloudinaryCoverImage?.secure_url
    ) {
        throw new ApiError(400, "Error while uploading coverImage");
    }

    const user = await User.findByPk(req.user.id);
    user.coverImage =
        newCloudinaryCoverImage.url || newCloudinaryCoverImage.secure_url;
    await user.save();

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                user.toJSON(),
                "Cover Image updated successfully"
            )
        );
});

const getUserChannelProfile = asyncHandler(async (req, res) => {
    const { username } = req.params;

    if (!username) {
        throw new ApiError(400, "username is required");
    }

    const channel = await User.findOne({
        where: { username: String(username).toLowerCase() },
        attributes: { exclude: ["password", "refreshToken"] },
    });

    if (!channel) {
        throw new ApiError(404, "Channel not found");
    }

    const channelId = String(channel.id);
    const [subscribersCount, channelSubscribedToCount, isSubscribed] =
        await Promise.all([
            Subscription.countDocuments({ channel: channelId }),
            Subscription.countDocuments({ subscriber: channelId }),
            req.user
                ? Subscription.exists({
                      channel: channelId,
                      subscriber: String(req.user.id),
                  })
                : false,
        ]);

    return res.status(200).json(
        new ApiResponse(
            200,
            {
                ...channel.toJSON(),
                subscribersCount,
                channelSubscribedToCount,
                isSubscribed: Boolean(isSubscribed),
            },
            "Channel fetched successfully"
        )
    );
});

const getWatchHistory = asyncHandler(async (req, res) => {
    const user = await User.findByPk(req.user.id);
    const historyIds = Array.isArray(user?.watchHistory)
        ? user.watchHistory
        : [];

    if (historyIds.length === 0) {
        return res
            .status(200)
            .json(
                new ApiResponse(
                    200,
                    [],
                    "Watch history fetched successfully"
                )
            );
    }

    const videos = await Video.find({ _id: { $in: historyIds } }).lean();

    const ownerIds = [...new Set(videos.map((v) => v.owner).filter(Boolean))];
    const owners = await User.findAll({
        where: { id: ownerIds },
        attributes: ["id", "fullName", "username", "avatar", "stage_name"],
    });
    const ownerMap = new Map(owners.map((o) => [String(o.id), o.toJSON()]));

    const ordered = historyIds
        .map((id) => videos.find((v) => String(v._id) === String(id)))
        .filter(Boolean)
        .map((video) => ({
            ...video,
            ownerDetails: ownerMap.get(String(video.owner)) || null,
        }));

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                ordered,
                "Watch history fetched successfully"
            )
        );
});

const startEmailVerification = asyncHandler(async (req, res) => {
    const email = await emailVerificationLink(req.user);
    if (email === null) {
        throw new ApiError(403, "Email Already Verified");
    }
    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                "Email Verification Link Sent Successfully"
            )
        );
});

const verifyEmail = asyncHandler(async (req, res) => {
    try {
        const token = req.params.token;
        if (!token) {
            throw new ApiError(400, "Invalid Token");
        }

        const decodedToken = jsonwebtoken.verify(
            token,
            process.env.REFRESH_TOKEN_SECRET
        );

        const userId = decodedToken.id ?? decodedToken._id;
        const user = await User.findByPk(userId);
        if (!user) {
            throw new ApiError(400, "Invalid Token");
        }
        if (user.email === decodedToken.email && user.verifiedEmail) {
            throw new ApiError(400, "Email Already Verified");
        }
        if (user.email !== decodedToken.email) {
            throw new ApiError(400, "Invalid Token");
        }

        user.verifiedEmail = true;
        await user.save();

        return res
            .status(200)
            .json(new ApiResponse(200, "Email Verified Successfully"));
    } catch (error) {
        throw new ApiError(
            error.statusCode || 400,
            error.message || "Invalid Token or token expired"
        );
    }
});

export {
    registerUser,
    loginUser,
    logoutUser,
    changeCurrentPassword,
    getCurrentUser,
    refreshAccessToken,
    updateAccountDetails,
    updateArtistProfile,
    getArtists,
    updateUserAvatar,
    updateCoverImage,
    getUserChannelProfile,
    getWatchHistory,
    startEmailVerification,
    verifyEmail,
};
