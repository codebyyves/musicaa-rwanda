import cookieParser from "cookie-parser";
import cors from "cors";
import express from "express";
import ApiError from "./utils/ApiError.js";
import { PROJECT } from "./constant.js";
import { isMySQLReady, isMongoReady } from "./db/index.js";

const app = express();

app.use(
    cors({
        origin: process.env.CORS_ORIGIN || "*",
        credentials: true,
    })
);

app.use(express.json({ limit: "16kb" }));
app.use(express.urlencoded({ extended: true, limit: "16kb" }));
app.use(express.static("public"));
app.use(cookieParser());

// Project info / health
app.get("/", (req, res) => {
    res.status(200).json({
        success: true,
        project: PROJECT.name,
        description: PROJECT.description,
        owner: PROJECT.owner,
        location: PROJECT.location,
        version: PROJECT.version,
    });
});

app.get("/api/v1/health", (req, res) => {
    const host = process.env.HOST || "0.0.0.0";
    const port = Number(process.env.PORT) || 8000;
    const displayHost = host === "0.0.0.0" ? "localhost" : host;

    res.status(200).json({
        success: true,
        project: PROJECT.name,
        owner: PROJECT.owner,
        location: PROJECT.location,
        uptime: process.uptime(),
        server: {
            host,
            port,
            url: `http://${displayHost}:${port}`,
        },
        databases: {
            mysql: isMySQLReady() ? "connected" : "disconnected",
            mongodb: isMongoReady() ? "connected" : "disconnected",
        },
        architecture: PROJECT.architecture,
    });
});

//routes import

import userRouter from "./routes/user.routes.js";
import videoRouter from "./routes/video.routes.js";
import subscriptionRouter from "./routes/subscription.routes.js";
import tweetRouter from "./routes/tweet.routes.js";
import likeRouter from "./routes/like.routes.js";
import playlistRouter from "./routes/playlist.routes.js";
import commentRouter from "./routes/comment.routes.js";
import dashboardRouter from "./routes/dashboard.routes.js";
import notificationRouter from "./routes/notification.routes.js";

//routes declaration
app.use("/api/v1/users", userRouter);
app.use("/api/v1/videos", videoRouter);
app.use("/api/v1/subscriptions", subscriptionRouter);
app.use("/api/v1/tweets", tweetRouter);
app.use("/api/v1/likes", likeRouter);
app.use("/api/v1/playlists", playlistRouter);
app.use("/api/v1/comments", commentRouter);
app.use("/api/v1/dashboard", dashboardRouter);
app.use("/api/v1/notifications", notificationRouter);

app.use((req, res, next) => {
    next(new ApiError(404, `Route not found: ${req.method} ${req.originalUrl}`));
});

app.use((err, req, res, next) => {
    // Use the provided error if it's an instance of ApiError, otherwise create a generic ApiError
    const error =
        err instanceof ApiError
            ? err
            : new ApiError(
                  err.status || 500,
                  err.message || "Internal Server Error",
                  [],
                  process.env.NODE_ENV === "development" ? err.stack : undefined
              );

    if (process.env.NODE_ENV === "development") {
        console.log(err.stack);
    }

    return res.status(error.statusCode).json({
        success: error.success,
        status: error.statusCode,
        message: error.message,
        errors: error.errors,
        stack: process.env.NODE_ENV === "development" ? error.stack : undefined,
    });
});

export { app };
