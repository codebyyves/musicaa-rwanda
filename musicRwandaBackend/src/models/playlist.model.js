import { Schema, model } from "mongoose";

const playlistSchema = new Schema(
    {
        name: {
            type: String,
            required: true,
        },
        description: {
            type: String,
            required: true,
        },
        videos: [
            {
                type: Schema.Types.ObjectId,
                ref: "Video",
                default: [],
            },
        ],
        // MySQL users.id stored as a string
        owner: {
            type: String,
            required: true,
            index: true,
        },
    },
    { timestamps: true }
);

const Playlist = model("Playlist", playlistSchema);

export default Playlist;
