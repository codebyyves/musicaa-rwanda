import { asyncHandler } from "../utils/asyncHandler.js";
import User from "../models/user.model.js";
import Subscription from "../models/subscription.model.js";
import { ApiResponse } from "../utils/ApiResponse.js";
import ApiError from "../utils/ApiError.js";

const publicUserAttributes = [
    "id",
    "fullName",
    "username",
    "avatar",
    "is_artist",
    "stage_name",
    "bio",
    "city",
    "region",
    "genre",
];

const usersByIds = async (ids) => {
    if (ids.length === 0) return new Map();
    const users = await User.findAll({
        where: { id: ids },
        attributes: publicUserAttributes,
    });
    return new Map(users.map((u) => [String(u.id), u.toJSON()]));
};

const getSubscribedChannels = asyncHandler(async (req, res) => {
    const { subscriberId } = req.params;
    const subscriber = await User.findByPk(subscriberId);

    if (!subscriber) {
        throw new ApiError(404, "Subscriber not found");
    }

    const subscriptions = await Subscription.find({
        subscriber: String(subscriber.id),
    });

    const channelMap = await usersByIds(
        [...new Set(subscriptions.map((s) => String(s.channel)))]
    );

    const subscribedChannels = subscriptions.map((subscription) => ({
        ...subscription.toObject(),
        channelDetails:
            channelMap.get(String(subscription.channel)) || null,
    }));

    res.status(200).json(
        new ApiResponse(
            200,
            subscribedChannels,
            "Subscribed channels fetched successfully"
        )
    );
});

const toggleSubscription = asyncHandler(async (req, res) => {
    const { channelId } = req.params;
    const channel = await User.findByPk(channelId);

    if (!channel) {
        throw new ApiError(404, "Channel not found");
    }

    if (req.user.verifiedEmail === false) {
        throw new ApiError(403, "Email not verified");
    }

    if (String(channel.id) === String(req.user.id)) {
        throw new ApiError(400, "You cannot subscribe to yourself");
    }

    const subscription = await Subscription.findOne({
        subscriber: String(req.user.id),
        channel: String(channel.id),
    });

    if (subscription) {
        await subscription.deleteOne();
        res.status(200).json(
            new ApiResponse(200, null, "Subscription removed successfully")
        );
    } else {
        await Subscription.create({
            subscriber: String(req.user.id),
            channel: String(channel.id),
        });
        res.status(201).json(
            new ApiResponse(201, null, "Subscription added successfully")
        );
    }
});

const getUserChannelSubscribers = asyncHandler(async (req, res) => {
    const { channelId } = req.params;
    const channel = await User.findByPk(channelId);
    if (!channel) {
        throw new ApiError(404, "Channel not found");
    }

    const subscriptions = await Subscription.find({
        channel: String(channel.id),
    });

    const subscriberMap = await usersByIds(
        [...new Set(subscriptions.map((s) => String(s.subscriber)))]
    );

    const subscribers = subscriptions.map((subscription) => ({
        ...subscription.toObject(),
        subscriberDetails:
            subscriberMap.get(String(subscription.subscriber)) || null,
    }));

    res.status(200).json(
        new ApiResponse(
            200,
            subscribers,
            "Channel subscribers fetched successfully"
        )
    );
});

export { getSubscribedChannels, toggleSubscription, getUserChannelSubscribers };
