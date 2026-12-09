import { connectMySQL, isMySQLReady, sequelize } from "./mysql.js";
import { connectMongo, isMongoReady } from "./mongo.js";
import "../models/user.model.js";

const connectDB = async () => {
    const [mysql, mongo] = await Promise.all([
        connectMySQL(),
        connectMongo(),
    ]);

    return { mysql, mongo };
};

export { connectDB, connectMySQL, connectMongo, isMySQLReady, isMongoReady, sequelize };
export default connectDB;
