import { Sequelize } from "sequelize";

const isTrue = (value) => String(value).toLowerCase() === "true";

const buildSequelize = () => {
    const commonOptions = {
        dialect: "mysql",
        logging:
            process.env.NODE_ENV === "development"
                ? (msg) => console.log(`[mysql] ${msg}`)
                : false,
        pool: {
            max: Number(process.env.MYSQL_POOL_MAX) || 10,
            min: 0,
            acquire: 30000,
            idle: 10000,
        },
        define: {
            underscored: true,
            freezeTableName: true,
        },
        dialectOptions:
            isTrue(process.env.MYSQL_SSL) || /ssl|tidb|planetscale|aiven/i.test(
                process.env.MYSQL_URI || process.env.DATABASE_URL || ""
            )
                ? {
                      ssl: {
                          require: true,
                          rejectUnauthorized:
                              process.env.MYSQL_SSL_REJECT_UNAUTHORIZED !==
                              "false",
                      },
                  }
                : undefined,
    };

    // Preferred: a single cloud/remote connection string
    // e.g. mysql://user:pass@host:3306/dbname
    const uri = process.env.MYSQL_URI || process.env.DATABASE_URL;
    if (uri) {
        return new Sequelize(uri, commonOptions);
    }

    return new Sequelize(
        process.env.MYSQL_DATABASE || "musica_rwanda",
        process.env.MYSQL_USER || "root",
        process.env.MYSQL_PASSWORD || "",
        {
            ...commonOptions,
            host: process.env.MYSQL_HOST || "127.0.0.1",
            port: Number(process.env.MYSQL_PORT) || 3306,
        }
    );
};

const sequelize = buildSequelize();

let mysqlReady = false;

const connectMySQL = async () => {
    try {
        await sequelize.authenticate();
        mysqlReady = true;
        console.log(
            `\n MySQL connected !! DB HOST: ${
                sequelize.config.host || "connection-string"
            } / DB: ${sequelize.config.database || "(from URI)"}`
        );

        if (process.env.MYSQL_SYNC !== "false") {
            await sequelize.sync();
            console.log(" MySQL models synchronised (sync).");
        }
    } catch (error) {
        mysqlReady = false;
        console.error("MYSQL CONNECTION ERROR:", error.message);
        console.error(
            "Set MYSQL_URI or MYSQL_HOST/MYSQL_USER/MYSQL_PASSWORD/MYSQL_DATABASE in .env"
        );

        if (isTrue(process.env.DB_CONNECT_REQUIRED)) {
            throw error;
        }

        console.warn(
            "Continuing without MySQL. The server will boot so you can inspect routes, but user/auth endpoints will fail until MySQL is reachable."
        );
    }
    return mysqlReady;
};

const isMySQLReady = () => mysqlReady;

export { sequelize, connectMySQL, isMySQLReady };
export default sequelize;
