import { Router } from "express";
import { getNotificationFeed } from "../controllers/notification.controller.js";

const router = Router();

router.get("/feed", getNotificationFeed);

export default router;
