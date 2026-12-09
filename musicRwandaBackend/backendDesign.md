# backendDesign.md — musicaRwanda

- **Project:** musicaRwanda (Rwandan Artist Music & Video Streaming Backend)
- **Owner & Creator:** Yves Niyonshuti (Kigali, Rwanda)
- **Base Template:** `https://github.com/rounakkumarsingh/youtube-backend.git` (Node.js, Express, JWT, Mongoose, Cloudinary/Storage)
- **Environment Assumption:** All credentials in `.env` are valid and ready; runs in user space with no `sudo` required.

---

## 1. Core Design Principle: Preserve the YouTube Backend

Keep the existing YouTube backend structure, routes, and video/comment/playlist behavior intact rather than rewriting working modules from scratch:

- Keep `src/app.js`, `src/index.js`, `src/constants.js`, `src/controllers/`, `src/models/`, `src/routes/`, `src/middlewares/`, and `src/utils/`.
- Preserve existing endpoints and behavior:
  - Auth: `POST /api/auth/signup`, `POST /api/auth/login`
  - Videos: `POST /api/videos/upload`, `GET /api/videos/:id`, `DELETE /api/videos/:id`
  - Comments: `POST /api/videos/:id/comments`, `DELETE /api/comments/:id`
  - Likes: Toggle / record user likes on videos (`userId` + `videoId`)
  - Playlists: `POST /api/playlists`, `GET /api/playlists/:userId`
- Do not break existing YouTube request/response contracts; add Rwandan artist/music metadata fields (`genre`, `artistStageName`, `region` defaulting to `Kigali`) as optional/supported attributes on tracks/videos where needed.

---

## 2. Hybrid Database Architecture (MySQL + Mongoose)

**musicaRwanda** splits storage by data responsibility while coordinating every action through the MySQL `user_id` and JWT payload:

| Database / Store | Owned Domain Data | Key / Identifier |
| --- | --- | --- |
| **MySQL** | Users, Rwandan artist profiles (`is_artist`, `stage_name`, `bio`, `city`), credentials, and authentication identity | Primary key `id` (e.g., `1`, `2`, ...) |
| **MongoDB (Mongoose)** | Videos/tracks, likes, comments, and playlists | `userId` (`String` matching MySQL `users.id`) + Mongo `_id` for media/interactions |
| **Media Storage (Cloudinary / Storage)** | Uploaded video/audio/thumbnail assets | URL / asset reference stored on Mongoose documents |

---

## 3. Cross-Database Coordination Flow

### A. Authentication & JWT Issuance (MySQL)
1. User signs up or logs in via `POST /api/auth/signup` or `POST /api/auth/login`.
2. MySQL creates or verifies the user record and hashes/checks passwords securely.
3. The backend signs a JWT containing `{ id: user.id, email: user.email, stage_name: user.stage_name, is_artist: user.is_artist }` using `ACCESS_TOKEN_SECRET`.

### B. Protected Routes & Middleware Verification
1. Client sends `Authorization: Bearer <token>` on protected requests (upload video, like video, post/delete comment, create playlist).
2. Auth middleware verifies the JWT and attaches `req.user` with `id: String(decoded.id)` (plus `stage_name` and `is_artist`).

### C. Coordinating Actions Across Databases (Example: User Likes a Video)
1. **Request:** Authenticated user `id = "12"` calls the like endpoint for `videoId = "<mongoVideoId>"`.
2. **Mongoose Write:** Query/upsert or toggle `{ videoId, userId: String(req.user.id) }` in the Mongoose `Like` collection and update the video's like count in MongoDB.
3. **Hydrating User Details for Responses:** When returning videos, likes, or comments that show who created or liked them:
   - Collect unique `userId` strings from the Mongoose documents (`[...new Set(items.map(i => i.userId))]`).
   - Run a single batched MySQL lookup (`SELECT id, name, stage_name, city FROM users WHERE id IN (...)`).
   - Attach the matching MySQL user summary object onto each returned item while keeping the underlying Mongoose schema and endpoints intact.

---

## 4. Reference Schemas & Coordination Contract

### MySQL `users` Table
```sql
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  stage_name VARCHAR(150) NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  is_artist BOOLEAN NOT NULL DEFAULT FALSE,
  bio TEXT NULL,
  city VARCHAR(100) NOT NULL DEFAULT 'Kigali',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Mongoose `userId` Reference Pattern
- Store `userId: { type: String, required: true, index: true }` (or `ownerId: { type: String, required: true, index: true }`) in Mongoose schemas (`Video`, `Like`, `Comment`, `Playlist`) instead of a Mongo `ObjectId` user ref so MySQL IDs coordinate directly.
- Add a unique compound index `{ videoId: 1, userId: 1 }` on likes so a MySQL user cannot duplicate the same like on a video.
- Always compare ownership using string equality: `String(doc.userId) === String(req.user.id)`.

---

## 5. Environment & Startup Checklist (No `sudo`)

All credentials are already available—set them in `.env` and start the server directly in user space:

```bash
# 1. Install dependencies in project folder
npm install

# 2. Verify .env contains all required variables:
# PORT, MONGODB_URI, MYSQL_HOST, MYSQL_PORT, MYSQL_DATABASE, MYSQL_USER, MYSQL_PASSWORD,
# ACCESS_TOKEN_SECRET, ACCESS_TOKEN_EXPIRY, REFRESH_TOKEN_SECRET, REFRESH_TOKEN_EXPIRY,
# CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, CLOUDINARY_API_SECRET

# 3. Start the server using the repo's existing script
npm run dev
```

---

## 6. Attribution

**musicaRwanda** is created and owned by **Yves Niyonshuti** in **Kigali, Rwanda**, supporting Rwandan artists and music/video streaming on top of the standard YouTube backend structure.