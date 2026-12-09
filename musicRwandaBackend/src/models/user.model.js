import jwt from "jsonwebtoken";
import bcrypt from "bcrypt";
import { DataTypes, Model } from "sequelize";
import sequelize from "../db/mysql.js";

class User extends Model {
    async isPasswordCorrect(password) {
        if (!this.password) return false;
        return bcrypt.compare(password, this.password);
    }

    generateAccessToken() {
        return jwt.sign(
            {
                id: this.id,
                email: this.email,
                username: this.username,
                fullName: this.fullName,
                isArtist: !!this.is_artist,
            },
            process.env.ACCESS_TOKEN_SECRET,
            { expiresIn: process.env.ACCESS_TOKEN_EXPIRY || "1d" }
        );
    }

    generateRefreshToken() {
        return jwt.sign({ id: this.id }, process.env.REFRESH_TOKEN_SECRET, {
            expiresIn: process.env.REFRESH_TOKEN_EXPIRY || "10d",
        });
    }

    toJSON() {
        const values = { ...this.get() };
        delete values.password;
        delete values.refreshToken;
        return values;
    }
}

User.init(
    {
        id: {
            type: DataTypes.INTEGER.UNSIGNED,
            autoIncrement: true,
            primaryKey: true,
        },
        fullName: {
            type: DataTypes.STRING,
            allowNull: false,
        },
        username: {
            type: DataTypes.STRING,
            allowNull: false,
            unique: true,
        },
        email: {
            type: DataTypes.STRING,
            allowNull: false,
            unique: true,
            validate: { isEmail: true },
        },
        password: {
            type: DataTypes.STRING,
            allowNull: false,
        },
        avatar: {
            type: DataTypes.STRING,
            allowNull: true,
        },
        coverImage: {
            type: DataTypes.STRING,
            allowNull: true,
        },
        refreshToken: {
            type: DataTypes.TEXT,
            allowNull: true,
        },
        verifiedEmail: {
            type: DataTypes.BOOLEAN,
            allowNull: false,
            defaultValue: false,
            field: "verified_email",
        },
        is_artist: {
            type: DataTypes.BOOLEAN,
            allowNull: false,
            defaultValue: false,
        },
        stage_name: {
            type: DataTypes.STRING,
            allowNull: true,
        },
        bio: {
            type: DataTypes.TEXT,
            allowNull: true,
        },
        city: {
            type: DataTypes.STRING,
            allowNull: false,
            defaultValue: "Kigali",
        },
        region: {
            type: DataTypes.STRING,
            allowNull: false,
            defaultValue: "Kigali",
        },
        genre: {
            type: DataTypes.STRING,
            allowNull: true,
        },
        watchHistory: {
            type: DataTypes.JSON,
            allowNull: true,
            defaultValue: null,
            field: "watch_history",
        },
    },
    {
        sequelize,
        modelName: "User",
        tableName: "users",
        timestamps: true,
        hooks: {
            beforeSave: async (user) => {
                if (user.changed("password")) {
                    user.password = await bcrypt.hash(user.password, 10);
                }
            },
        },
    }
);

export default User;
