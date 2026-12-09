import { asyncHandler } from "../utils/asyncHandler.js";
import { ApiResponse } from "../utils/ApiResponse.js";
import Video from "../models/video.model.js";
import User from "../models/user.model.js";

const attachOwners = async (videos) => {
    const ownerIds = [...new Set(videos.map((v) => v.owner).filter(Boolean))];
    if (ownerIds.length === 0) return videos;

    const owners = await User.findAll({
        where: { id: ownerIds },
        attributes: ["id", "fullName", "username", "avatar", "stage_name"],
    });
    const ownerMap = new Map(owners.map((o) => [String(o.id), o.toJSON()]));

    return videos.map((video) => {
        const plain =
            typeof video.toObject === "function" ? video.toObject() : video;
        return {
            ...plain,
            owner: ownerMap.get(String(plain.owner)) || plain.owner,
        };
    });
};

// Notification feed for musicaRwanda (Express + Mongoose media side, MySQL owners).
// Returns new releases, top-playing songs, and a daily digest. Safe read-only queries.
export const getNotificationFeed = asyncHandler(async (req, res) => {
    const fields =
        "title thumbnail views duration owner createdAt description genre artistName stageName region";

    const [newReleases, topPlayingSongs] = await Promise.all([
        Video.find({ isPublished: true })
            .sort({ createdAt: -1 })
            .limit(10)
            .select(fields),
        Video.find({ isPublished: true })
            .sort({ views: -1, createdAt: -1 })
            .limit(10)
            .select(fields),
    ]);

    const [newReleasesWithOwner, topPlayingWithOwner] = await Promise.all([
        attachOwners(newReleases),
        attachOwners(topPlayingSongs),
    ]);

    const featured = topPlayingWithOwner[0]?.owner;
    const topArtist =
        featured?.stage_name || featured?.fullName || featured?.username ||
        "Rwandan artists";

    const dailyDigest = {
        date: new Date().toISOString().slice(0, 10),
        title: "Daily Rwanda Music Digest",
        featuredArtist: topArtist,
        freshDropsCount: newReleasesWithOwner.length,
        topMovers: topPlayingWithOwner
            .slice(0, 3)
            .map((v) => ({ id: v._id, title: v.title, views: v.views })),
        message: `Today's featured spotlight: ${topArtist}. ${newReleasesWithOwner.length} fresh drops and top chart movers are ready.`,
    };

    return res
        .status(200)
        .json(
            new ApiResponse(
                200,
                {
                    newReleases: newReleasesWithOwner,
                    topPlayingSongs: topPlayingWithOwner,
                    dailyDigest,
                },
                "Notification feed fetched"
            )
        );
});
