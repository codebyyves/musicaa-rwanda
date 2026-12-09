import Video from "../models/video.model.js";
import Comment from "../models/comment.model.js";
import Tweet from "../models/tweet.model.js";
import Subscription from "../models/subscription.model.js";
import Like from "../models/like.model.js";
import User from "../models/user.model.js";
import { ApiResponse } from "../utils/ApiResponse.js";
import { asyncHandler } from "../utils/asyncHandler.js";

const getChannelStats = asyncHandler(async (req, res) => {
    const userId = String(req.user.id);

    const [totalVideos, totalViewsAgg, totalSubscribers, videoIds, commentIds, tweetIds] =
        await Promise.all([
            Video.countDocuments({ owner: userId }),
            Video.aggregate([
                { $match: { owner: userId } },
                { $group: { _id: null, totalViews: { $sum: "$views" } } },
            ]),
            Subscription.countDocuments({ channel: userId }),
            Video.find({ owner: userId }).distinct("_id"),
            Comment.find({ owner: userId }).distinct("_id"),
            Tweet.find({ owner: userId }).distinct("_id"),
        ]);

    const totalLikes = await Like.countDocuments({
        $or: [
            { video: { $in: videoIds } },
            { comment: { $in: commentIds } },
            { tweet: { $in: tweetIds } },
        ],
    });

    return res.status(200).json(
        new ApiResponse(200, {
            totalVideos,
            totalViews: totalViewsAgg[0]?.totalViews || 0,
            totalSubscribers,
            totalLikes,
        })
    );
});

const getChannelVideos = asyncHandler(async (req, res) => {
    const userId = String(req.user.id);
    const videos = await Video.find({ owner: userId }).lean();

    const owner = await User.findByPk(req.user.id, {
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

    const videosWithOwner = videos.map((video) => ({
        ...video,
        ownerDetails: owner ? owner.toJSON() : null,
    }));

    return res.status(200).json(new ApiResponse(200, videosWithOwner));
});

export { getChannelStats, getChannelVideos };
