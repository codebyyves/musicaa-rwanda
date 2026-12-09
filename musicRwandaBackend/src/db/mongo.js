import mongoose from "mongoose";
import { DB_NAME } from "../constant.js";

let mongoReady = false;

const withDatabaseName = (uri) => {
    const [base, query] = uri.split("?");
    const cleanBase = base.replace(/\/$/, "");
    const schemeEnd = cleanBase.indexOf("://") + 3;
    const afterScheme = cleanBase.slice(schemeEnd);
    const hasDbPath = afterScheme.includes("/");
    const withDb = hasDbPath ? cleanBase : `${cleanBase}/${DB_NAME}`;
    return query ? `${withDb}?${query}` : withDb;
};

const connectMongo = async () => {
    const uri = process.env.MONGODB_URI || process.env.MONGO_URI;

    if (!uri) {
        console.error("MONGODB_URI is not set. Media/engagement routes need MongoDB.");
        if (String(process.env.DB_CONNECT_REQUIRED).toLowerCase() === "true") {
            throw new Error("MONGODB_URI is required");
        }
        return false;
    }

    try {
        const connectionInstance = await mongoose.connect(withDatabaseName(uri), {
            serverSelectionTimeoutMS:
                Number(process.env.MONGO_SERVER_SELECTION_TIMEOUT_MS) || 8000,
        });
        mongoReady = true;
        console.log(
            `\n MongoDB connected !! DB HOST: ${connectionInstance.connection.host}`
        );
    } catch (error) {
        mongoReady = false;
        console.error("MONGO CONNECTION ERROR:", error.message);

        if (String(process.env.DB_CONNECT_REQUIRED).toLowerCase() === "true") {
            throw error;
        }

        console.warn(
            "Continuing without MongoDB. Video/comment/playlist endpoints will fail until MongoDB is reachable."
        );
    }
    return mongoReady;
};

const isMongoReady = () => mongoReady;

export { connectMongo, isMongoReady };
export default connectMongo;
