# musicaRwanda Backend

Backend API for **musicaRwanda**, a YouTube-inspired streaming home dedicated to
**Rwandan artists and music**.

-   **Owner:** Yves Niyonshuti
-   **Location:** Kigali, Rwanda
-   **Mission:** Discover, watch and celebrate the sounds of Rwanda — from Gakondo
    and Kinyatrap to Afrobeat, Gospel, R&B and Hip-Hop.

This project was adapted from the open-source `youtube-backend` and converted to a
**hybrid database architecture**.

## Hybrid Database Architecture

| Domain | Database | Driver |
| --- | --- | --- |
| Users, Artists, Auth, JWT, profiles | **MySQL** | `mysql2` + **Sequelize** |
| Videos / Tracks | **MongoDB** | Mongoose |
| Comments | **MongoDB** | Mongoose |
| Playlists | **MongoDB** | Mongoose |
| Likes, Tweets, Subscriptions | **MongoDB** | Mongoose |

MongoDB documents store the MR **MySQL `users.id`** as a `String` (e.g. `owner`,
`likedBy`, `subscriber`, `channel`). User lookups and JWT verification read from
MySQL; media and engagement records live in MongoDB.

### User / Artist fields (MySQL `users` table)

`fullName`, `username`, `email`, `password`, `avatar`, `coverImage`,
`verifiedEmail`, `refreshToken`, `is_artist`, `stage_name`, `bio`,
`city` (default **Kigali**), `region` (default **Kigali**), `genre`,
`watchHistory`.

### Rwandan music metadata (MongoDB `videos`)

`genre` (`Afrobeat`, `Gakondo`, `Kinyatrap`, `Gospel`, `R&B`, `Hip-Hop`,
`Afropop`, `Traditional`, `Other`), `artistName`, `stageName`, `region`,
`city`, `language` (default `Kinyarwanda`), `releaseYear`.

## Tech Stack

-   Node.js + Express (ES modules)
-   MySQL via Sequelize (`mysql2`)
-   MongoDB via Mongoose
-   JWT auth, bcrypt password hashing
-   Cloudinary for media storage
-   Arcjet (optional) and Resend (optional) — both degrade gracefully when unset

## Project Structure

```
musicRwandaBackend/
├── src/
│   ├── controllers/   # Route handlers
│   ├── models/        # Sequelize (user) + Mongoose models
│   ├── routes/        # API routes
│   ├── middlewares/   # Auth, upload
│   ├── db/            # mysql.js, mongo.js, index.js
│   ├── utils/         # Helpers
│   ├── app.js         # Express app + health/info routes
│   ├── constant.js    # Project metadata, genres, DB name
│   └── index.js       # Entry point
├── .env.sample        # Copy to .env and fill in
├── package.json
└── README.md
```

## Getting Started (no sudo required)

### Prerequisites

-   Node.js 18+ (verified with `node -v`)
-   A MySQL database (local or cloud: PlanetScale, Aiven, TiDB, remote MySQL)
-   A MongoDB database (local or MongoDB Atlas)
-   Optional: Cloudinary, Arcjet, Resend

Install dependencies in user space:

```bash
npm install
# MySQL packages are already listed in package.json:
#   mysql2, sequelize
```

### Environment

```bash
cp .env.sample .env
# then edit .env
```

MySQL can be configured either way:

```env
# Option A — one cloud/remote connection string (recommended)
MYSQL_URI=mysql://user:password@host:3306/musica_rwanda

# Option B — discrete fields
MYSQL_HOST=127.0.0.1
MYSQL_PORT=3306
MYSQL_USER=your_mysql_user
MYSQL_PASSWORD=your_mysql_password
MYSQL_DATABASE=musica_rwanda
```

MongoDB:

```env
# Local
MONGODB_URI=mongodb://127.0.0.1:27017
# or Atlas
MONGODB_URI=mongodb+srv://user:pass@cluster0.xxxxx.mongodb.net
MONGODB_DB_NAME=musica_rwanda
```

> **Fallback / mock dev note:** `DB_CONNECT_REQUIRED=false` (default) means the
> server boots even when MySQL and/or MongoDB are unreachable, so you can inspect
> routes and hit `/` and `/api/v1/health`. Auth/media endpoints will return errors
> until the databases are reachable. Set `DB_CONNECT_REQUIRED=true` in production
> to fail fast.

Tables are created automatically from the Sequelize models when
`MYSQL_SYNC=true` (default). Set `MYSQL_SYNC=false` if you prefer migrations.

### Run

```bash
npm run dev     # nodemon
npm start       # plain node
```

If port `8000` is already in use, set another port:

```bash
PORT=8010 npm start
```

On boot the server prints the exact host, port and URL it is using, e.g.:

```
musicaRwanda API (owner: Yves Niyonshuti, Kigali, Rwanda)
Host: 0.0.0.0
Port: 8012
URL:  http://localhost:8012
Health: http://localhost:8012/api/v1/health
```

`HOST=0.0.0.0` binds all interfaces (reachable from other devices on your
network); use `HOST=127.0.0.1` to restrict to localhost only.

## Health & Info

-   `GET /` — project info (name, owner, location, version)
-   `GET /api/v1/health` — uptime + MySQL / MongoDB connection status

## Main API Routes (`/api/v1`)

Users / Artists

-   `POST /users/register` — signup (multipart: `avatar`, `coverImage`; body may
    include `is_artist`, `stage_name`, `bio`, `city`, `genre`, `region`)
-   `POST /users/login`
-   `POST /users/logout`, `POST /users/refresh-token`
-   `GET /users/current-user`, `PATCH /users/update-account`
-   `PATCH /users/artist-profile` — update artist fields
-   `GET /users/artists` — public artist directory (`?genre=`, `?page=`, `?limit=`)
-   `GET /users/channel/:username`
-   `POST /users/verify-email`, `GET /users/verify-email/:token`

Videos / Tracks

-   `GET /videos` — list published tracks (`?q=`, `?genre=`, `?artist=`,
    `?region=`, pagination)
-   `POST /videos` — publish (multipart: `video`, `thumbnail`; optional `genre`,
    `artistName`, `stageName`, `region`, `city`, `language`, `releaseYear`)
-   `GET /videos/:videoId`, `PATCH /videos/:videoId`, `DELETE /videos/:videoId`
-   `PATCH /videos/toggle/publish/:videoId`

Comments, Playlists, Likes, Tweets, Subscriptions, Dashboard

-   `/comments`, `/playlists`, `/likes`, `/tweets`, `/subscriptions`, `/dashboard`

> All routes except `register`, `login`, `artists`, `refresh-token` and email
> verification require a JWT (`Authorization: Bearer <accessToken>` or the
> `accessToken` cookie).

## Notes on Adapting from the Original

-   Replaced the Mongoose `User` model with a **Sequelize MySQL** model.
-   Auth middleware now verifies JWTs and loads the user from **MySQL**.
-   `owner` / `likedBy` / `subscriber` / `channel` in Mongo models are now
    **strings** holding the MySQL user id.
-   Video/comment/playlist/tweet/subscription/dashboard controllers attach user
    details by querying **MySQL** instead of Mongoose `populate`.
-   Added Rwandan music metadata, artist profile fields, an artist directory,
    project info and health routes.

## License

ISC. Original upstream project: `rounakkumarsingh/youtube-backend`.
