import arcjet, { detectBot, shield, tokenBucket } from "@arcjet/node";

const hasKey = Boolean(process.env.ARCJET_KEY);

const stub = {
    protect: async () => ({
        isDenied: () => false,
        reason: { isEmail: () => false },
    }),
};

let aj = stub;

if (hasKey) {
    try {
        aj = arcjet({
            key: process.env.ARCJET_KEY,
            characteristics: ["ip.src"],
            rules: [
                shield({ mode: "LIVE" }),
                detectBot({
                    mode: "LIVE",
                    allow: ["CATEGORY:SEARCH_ENGINE"],
                }),
                tokenBucket({
                    mode: "LIVE",
                    refillRate: 5,
                    interval: 10,
                    capacity: 10,
                }),
            ],
        });
    } catch (error) {
        console.warn(
            "Arcjet failed to initialise, continuing without it:",
            error.message
        );
        aj = stub;
    }
} else {
    console.warn("ARCJET_KEY is not set; Arcjet protection is disabled.");
}

export default aj;
