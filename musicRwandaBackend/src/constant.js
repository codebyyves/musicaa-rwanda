export const DB_NAME = process.env.MONGODB_DB_NAME || "musica_rwanda";

export const PROJECT = {
    name: "musicaRwanda",
    description:
        "Backend for musicaRwanda, a platform dedicated to Rwandan artists and music.",
    owner: "Yves Niyonshuti",
    location: "Kigali, Rwanda",
    version: "1.0.0",
    architecture: {
        users: "MySQL (Sequelize)",
        videos: "MongoDB (Mongoose)",
        comments: "MongoDB (Mongoose)",
        playlists: "MongoDB (Mongoose)",
    },
    genres: [
        "Afrobeat",
        "Gakondo",
        "Kinyatrap",
        "Gospel",
        "R&B",
        "Hip-Hop",
        "Afropop",
        "Traditional",
        "Other",
    ],
};
