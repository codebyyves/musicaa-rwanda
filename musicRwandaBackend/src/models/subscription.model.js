import { model, Schema } from "mongoose";

const subscriptionSchema = new Schema(
    {
        // Both reference MySQL users.id, stored as strings
        subscriber: {
            type: String,
            required: true,
            index: true,
        },
        channel: {
            type: String,
            required: true,
            index: true,
        },
    },
    { timestamps: true }
);

const Subscription = model("Subscription", subscriptionSchema);

export default Subscription;
