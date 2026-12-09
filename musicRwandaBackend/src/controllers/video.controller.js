import { asyncHandler } from "../utils/asyncHandler.js";
import Video, { RWANDA_GENRES } from "../models/video.model.js";
import User from "../models/user.model.js";
import ApiError from "../utils/ApiError.js";
import { ApiResponse } from "../utils/ApiResponse.js";
import {
    deleteFromCloudinary,
    uplodOnCloudinary,
} from "../utils/cloudinary.js";

const attachOwnerDetails = async (videos) => {
    const list = Array.isArray(videos) ? videos : [videos];
    const ownerIds = [...new Set(list.map((v) => v.owner).filter(Boolean))];

    if (ownerIds.length === 0) return list;

    const owners = await User.findAll({
        where: { id: ownerIds },
        attributes: [
            "id",
            "fullName",
            "username",
            "avatar",
            "is_artist",
            "stage_name",
            "city",
            "region",
        ],
    });
    const ownerMap = new Map(owners.map((o) => [String(o.id), o.toJSON()]));

    return list.map((video) => {
        const plain =
            typeof video.toObject === "function" ? video.toObject() : video;
        return {
            ...plain,
            ownerDetails: ownerMap.get(String(plain.owner)) || null,
        };
    });
};

const getAllVideos = asyncHandler(async (req, res) => {
    const {
        page = 1,
        limit = 10,
        q,
        genre,
        artist,
        region,
        sortBy = "createdAt",
        sortType = "desc",
    } = req.query;

    const filter = { isPublished: true };
    if (genre) filter.genre = genre;
    if (region) filter.region = region;
    if (artist) {
        filter.$or = [
            { artistName: new RegExp(artist, "i") },
            { stageName: new RegExp(artist, "i") },
        ];
    }
    if (q) {
        filter.$and = [
            {
                $or: [
                    { title: new RegExp(q, "i") },
                    { description: new RegExp(q, "i") },
                    { artistName: new RegExp(q, "i") },
                ],
            },
        ];
    }

    const pageNum = Math.max(Number(page) || 1, 1);
    const limitNum = Math.min(Number(limit) || 10, 100);
    const sortOrder = String(sortType).toLowerCase() === "asc" ? 1 : -1;
    const sortableFields = ["createdAt", "views", "title", "releaseYear"];
    const sortField = sortableFields.includes(sortBy) ? sortBy : "createdAt";

    const [videos, total] = await Promise.all([
        Video.find(filter)
            .sort({ [sortField]: sortOrder })
            .skip((pageNum - 1) * limitNum)
            .limit(limitNum),
        Video.countDocuments(filter),
    ]);

    const videosWithOwner = await attachOwnerDetails(videos);

    return res.status(200).json(
        new ApiResponse(
            200,
            {
                videos: videosWithOwner,
                total,
                page: pageNum,
                limit: limitNum,
                totalPages: Math.ceil(total / limitNum),
            },
            "Videos fetched successfully"
        )
    );
});

const publishVideo = asyncHandler(async (req, res) => {
    const { title, description } = req.body;
    if (!title || !description) {
        throw new ApiError(400, "Title and description are required");
    }

    if (req.user?.verifiedEmail === false) {
        throw new ApiError(403, "Email not verified");
    }

    const videoLocalPath = req.files?.video?.[0]?.path;
    const thumbnailLocalPath = req.files?.thumbnail?.[0]?.path;
    if (!videoLocalPath || !thumbnailLocalPath) {
        throw new ApiError(400, "Video and thumbnail are required");
    }

    const video = await uplodOnCloudinary(videoLocalPath);
    const thumbnail = await uplodOnCloudinary(thumbnailLocalPath);

    if (!video || !thumbnail) {
        throw new ApiError(500, "Failed to upload video or thumbnail");
    }

    const genre = req.body.genre || req.user.genre || "Other";
    if (!RWANDA_GENRES.includes(genre)) {
        throw new ApiError(
            400,
            `Invalid genre. Allowed: ${RWANDA_GENRES.join(", ")}`
        );
    }

    const newVideo = await Video.create({
        videoFile: video.secure_url || video.url,
        thumbnail: thumbnail.secure_url || thumbnail.url,
        title,
        description,
        duration: video.duration || 0,
        owner: String(req.user.id),
        genre,
        artistName:
            req.body.artistName ||
            req.user.stage_name ||
            req.user.fullName,
        stageName: req.body.stageName || req.user.stage_name || undefined,
        region: req.body.region || req.user.region || "Kigali",
        city: req.body.city || req.user.city || "Kigali",
        language: req.body.language || "Kinyarwanda",
        releaseYear: req.body.releaseYear
            ? Number(req.body.releaseYear)
            : undefined,
    });

    const createdVideo = await attachOwnerDetails(newVideo);

    return res
        .status(201)
        .json(
            new ApiResponse(
                201,
                createdVideo[0] || createdVideo,
                "Video uploaded successfully"
            )
        );
});

const getVideoById = asyncHandler(async (req, res) => {
    const { videoId } = req.params;
    const video = await Video.findById(videoId);
    if (!video) {
        throw new ApiError(404, "Video not found");
    }

    if (video.isPublished === true) {
        video.views += 1;

        const user = await User.findByPk(req.user.id);
        if (user) {
            const history = Array.isArray(user.watchHistory)
                ? user.watchHistory
                : [];
            const videoIdStr = String(video._id);
            if (
                history.length === 0 ||
                String(history[history.length - 1]) !== videoIdStr
            ) {
                history.push(videoIdStr);
                user.watchHistory = history;
                user.changed("watchHistory", true);
                await Promise.all([user.save(), video.save()]);
            } else {
                await video.save();
            }
        } else {
            await video.save();
        }
    }

    const enriched = await attachOwnerDetails(video);

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                enriched[0] || enriched,
                "Video fetched successfully"
            )
        );
});

const deleteVideo = asyncHandler(async (req, res) => {
    const { videoId } = req.params;
    const video = await Video.findById(videoId);
    if (!video) {
        throw new ApiError(404, "Video not found");
    }

    if (String(video.owner) !== String(req.user.id)) {
        throw new ApiError(403, "You are not authorized to delete this video");
    }

    const videoFile = video.videoFile;
    const thumbnailFile = video.thumbnail;
    const resultDeletingFromCloudinary = await deleteFromCloudinary([
        videoFile,
        thumbnailFile,
    ]);

    const resultDeletingFromDB = await video.deleteOne();

    const resultDeleting = {
        resultDeletingFromCloudinary,
        resultDeletingFromDB,
    };
    return res
        .status(200)
        .json(
            new ApiResponse(200, resultDeleting, "Video deleted successfully")
        );
});

const updateVideo = asyncHandler(async (req, res) => {
    const { videoId } = req.params;
    const video = await Video.findById(videoId);
    if (!video) {
        throw new ApiError(404, "Video not found");
    }

    if (String(video.owner) !== String(req.user.id)) {
        throw new ApiError(403, "You are not authorized to update this video");
    }

    const {
        title,
        description,
        genre,
        artistName,
        stageName,
        region,
        city,
        language,
        releaseYear,
    } = req.body;

    if (genre && !RWANDA_GENRES.includes(genre)) {
        throw new ApiError(
            400,
            `Invalid genre. Allowed: ${RWANDA_GENRES.join(", ")}`
        );
    }

    if (title) video.title = title;
    if (description) video.description = description;
    if (genre) video.genre = genre;
    if (artistName) video.artistName = artistName;
    if (stageName) video.stageName = stageName;
    if (region) video.region = region;
    if (city) video.city = city;
    if (language) video.language = language;
    if (releaseYear) video.releaseYear = Number(releaseYear);

    await video.save();

    return res
        .status(200)
        .json(new ApiResponse(200, video, "Video updated successfully"));
});

const togglePublishStatus = asyncHandler(async (req, res) => {
    const { videoId } = req.params;
    const video = await Video.findById(videoId);
    if (!video) {
        throw new ApiError(404, "Video not found");
    }

    if (String(video.owner) !== String(req.user.id)) {
        throw new ApiError(403, "You are not authorized to update this video");
    }

    video.isPublished = !video.isPublished;
    await video.save();

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                video,
                "Video publish status updated successfully"
            )
        );
});
export {
    getAllVideos,
    publishVideo,
    getVideoById,
    deleteVideo,
    updateVideo,
    togglePublishStatus,
};
