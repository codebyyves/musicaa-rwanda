# projectRequiremnt.md — musicaRwanda

- **Project Name:** musicaRwanda (Rwandan Artist Music & Video Streaming Platform)
- **Owner & Creator:** Yves Niyonshuti (Rwanda)
- **Architecture:** Laravel (users, artists, relational foreign tables, auth/sessions) + Node.js/Express & Mongoose (audio/video media, likes, comments, playlists) + SQLite (local/client or device-stored cache & saved user data).
- **Environment Rule:** Runs in user space without requiring `sudo`.

---

## 1. Authentication & Sign-In Methods
Support multiple sign-in options so listeners and Rwandan artists can access accounts smoothly:
- **Email & Password Sign-In:** Account registration and login using email + strong hashed password (bcrypt/Argon2), with validation and rate limiting.
- **Spotify OAuth Sign-In:** Allow users to sign in or link their account using Spotify OAuth (with optional artist/music profile import where permitted).
- **YouTube / Google OAuth Sign-In:** Allow users to sign in or link their account using YouTube/Google OAuth (useful for creators and music fans).
- **Account Linking & Role Support:** Link OAuth providers (`spotify`, `youtube`) cleanly to a single user record in Laravel without creating duplicate accounts for the same verified email, while supporting Rwandan artist profiles (`is_artist`, `stage_name`, `bio`, `city`).

---

## 2. Session Management & Security (SQL Injection Prevention)
- **Session & Token Management:**
  - Use secure HTTP-only, `SameSite` session cookies (for Laravel web sessions) and/or short-lived access tokens + rotating refresh tokens (for API/media backend calls).
  - Regenerate session IDs on login/privilege change, support logout/session revocation, and enforce idle/absolute expiration rules.
- **SQL Injection Prevention:**
  - Never concatenate raw user input into SQL strings.
  - Always use parameterized queries, Eloquent ORM bindings, or prepared statements across Laravel and any SQL queries.
  - Validate and sanitize all inputs (`email`, `provider`, search terms, IDs, filters) on the server before querying databases.

---

## 3. Data Caching & SQLite Local / Device Storage
- **Server & API Caching:**
  - Cache read-heavy endpoints (trending Rwandan tracks, genre feeds, artist profile lookups, and frequently viewed metadata) with short TTLs and cache invalidation when tracks, likes, or artist profiles change.
- **SQLite Support & User Device Storage:**
  - Use **SQLite** as a lightweight local/embedded database for local caching, offline-ready metadata, or loading data stored on the user's device/storage.
  - Allow the app to **load/import user info or saved track/profile data from a user-selected local storage file/SQLite/JSON source** on the device (with explicit user action and schema/size validation) and sync or merge safely when online.

---

## 4. Notification Management
- **User Controls & Preferences:**
  - Let users manage notification preferences per category (new releases from followed Rwandan artists, likes, comments, playlist updates, system/account alerts).
  - Support toggling channels (in-app notifications, email alerts, or push/browser alerts where enabled) and muting specific artists or threads.
- **Notification Feed & State:**
  - Provide an in-app notification list showing unread counts, mark-as-read / mark-all-read actions, and deep links directly to the relevant track, artist channel, or comment.

---

## 5. Mode Management
- **Theme / Display Mode:**
  - Support **Dark Mode** (default YouTube-inspired dark theme), **Light Mode**, and **System/Auto Mode**, persisted in user preferences and local storage so reloads keep the chosen mode immediately.
- **Playback & Connectivity Mode:**
  - Support switching between **Audio Mode** (data-friendly listening for songs) and **Video Mode** (music videos), plus a **Data-Saver / Cached-First Mode** that prioritizes cached/local SQLite/device data when network speed is low.

---

## 6. Cross-Service Coordination (Laravel + Express/Mongoose + SQLite)
- **Laravel:** Manages `users`, `artists`, OAuth provider links (`email`, `spotify`, `youtube`), relational foreign keys, sessions, and notification preferences.
- **Express + Mongoose:** Manages audio/video tracks, streaming/media URLs, likes, comments, and playlists, referencing the authenticated user ID.
- **SQLite / Device Storage:** Stores local cache / device-loaded user data and preferences without requiring root (`sudo`) privileges.