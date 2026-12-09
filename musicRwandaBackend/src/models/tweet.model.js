import { model, Schema } from "mongoose";

const tweetSchema = new Schema(
    {
        // MySQL users.id stored as a string
        owner: {
            type: String,
            required: true,
            index: true,
        },
        content: {
            type: String,
            required: true,
        },
        attachments: [
            {
                type: String,
                default: [],
            },
        ],
    },
    { timestamps: true }
);

const Tweet = model("Tweet", tweetSchema);

export default Tweet;
