import dotenv from "dotenv";
import connectDB from "./db/index.js";
import { app } from "./app.js";

dotenv.config();

const HOST = process.env.HOST || "0.0.0.0";
const PORT = Number(process.env.PORT) || 8000;

const startServer = async () => {
    try {
        const status = await connectDB();
        console.log(
            `Database status -> MySQL: ${
                status.mysql ? "connected" : "disconnected"
            }, MongoDB: ${status.mongo ? "connected" : "disconnected"}`
        );
    } catch (error) {
        console.error("DATABASE CONNECTION ERROR:", error.message);
        if (String(process.env.DB_CONNECT_REQUIRED).toLowerCase() === "true") {
            process.exit(1);
        }
    }

    app.listen(PORT, HOST, () => {
        const displayHost = HOST === "0.0.0.0" ? "localhost" : HOST;
        console.log(
            `musicaRwanda API (owner: Yves Niyonshuti, Kigali, Rwanda)`
        );
        console.log(`Host: ${HOST}`);
        console.log(`Port: ${PORT}`);
        console.log(`URL:  http://${displayHost}:${PORT}`);
        console.log(`Health: http://${displayHost}:${PORT}/api/v1/health`);
    });
};

startServer();
