import { Schema, model } from "mongoose";

const RWANDA_GENRES = [
    "Afrobeat",
    "Gakondo",
    "Kinyatrap",
    "Gospel",
    "R&B",
    "Hip-Hop",
    "Afropop",
    "Traditional",
    "Other",
];

const videoSchema = new Schema(
    {
        videoFile: {
            type: String,
            required: true,
        },
        thumbnail: {
            type: String,
            required: true,
        },
        title: {
            type: String,
            required: true,
            trim: true,
        },
        description: {
            type: String,
        },
        duration: {
            type: Number,
            required: true,
        },
        views: {
            type: Number,
            required: true,
            default: 0,
        },
        isPublished: {
            type: Boolean,
            required: false,
            default: false,
        },
        // MySQL users.id (kept as a string, no Mongo ObjectId user reference)
        owner: {
            type: String,
            required: true,
            index: true,
        },
        // Rwandan music metadata
        genre: {
            type: String,
            enum: RWANDA_GENRES,
            default: "Other",
            index: true,
        },
        artistName: {
            type: String,
            trim: true,
            index: true,
        },
        stageName: {
            type: String,
            trim: true,
        },
        region: {
            type: String,
            default: "Kigali",
        },
        city: {
            type: String,
            default: "Kigali",
        },
        language: {
            type: String,
            default: "Kinyarwanda",
        },
        releaseYear: {
            type: Number,
        },
    },
    { timestamps: true }
);

videoSchema.index({ title: "text", description: "text", artistName: "text" });

const Video = model("Video", videoSchema);

export { RWANDA_GENRES };
export default Video;
