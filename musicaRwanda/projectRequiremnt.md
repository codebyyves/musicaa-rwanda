# projectRequiremnt.md — musicaRwanda

- **Project:** musicaRwanda
- **Owner / Creator:** Yves Niyonshuti (Kigali, Rwanda)
- **Vision:** A YouTube-inspired platform for streaming and promoting Rwandan music and videos.
- **Environment constraint:** No `sudo`. All tooling installs/runs in user space (e.g., `~/.local/bin`, project-local binaries). Use existing system binaries when available.

## 1. Architecture Split (must preserve)
| Concern | Stack | Responsibility |
|---|---|---|
| Identity & relational data | **Laravel (PHP) + SQLite** | Users, artist profiles, roles, sessions, relational/foreign-key tables, auth providers, notifications metadata, user preferences/settings. |
| Media & engagement | **Express + Mongoose (MongoDB)** | Audio/video uploads, streaming URLs/metadata, likes, comments, playlists, play counts/events. |

- Coordinate records via stable `userId` (Laravel user ID) and signed auth tokens/JWTs passed to the Express API.
- Keep existing working backend routes and functionality intact; extend via new versioned endpoints/controllers rather than breaking changes.
- Laravel is the source of truth for users/artists; Express is the source of truth for media objects and engagement.

## 2. Authentication (Sign-in)
Support the following sign-in methods (Laravel-side identity, unified user record):
- **Email + password:** Standard registration/login with verified email. Passwords hashed with bcrypt/argon2 (`Hash::make`), never stored/plain-logged.
- **Google/YouTube sign-in (OAuth 2.0):** Sign in with Google/YouTube account for creator-friendly onboarding. Store provider id, email, avatar; link to existing user by verified email.
- **Spotify sign-in (OAuth 2.0):** Sign in with Spotify for listener identity/import potential. Store provider id/token metadata securely.

Implementation rules:
- Use OAuth state parameter + PKCE where applicable; validate redirect URIs.
- Store OAuth tokens encrypted; refresh tokens only when needed; never expose in frontend.
- Account linking: same verified email can link Email/YouTube/Spotify providers to one Laravel user (`oauth_accounts` table, FK `user_id`).
- Express media API trusts only short-lived Laravel-issued tokens containing `userId`, `role`, `exp`.

## 3. Strict Session Management
- Use secure, server-side sessions (Laravel session driver; SQLite/database-backed in production-like local mode).
- Cookies: `HttpOnly`, `SameSite=Lax` (or `Strict` where possible), `Secure` in HTTPS; short idle timeout + absolute lifetime.
- Regenerate session ID on login, privilege change, and logout; invalidate old sessions on password reset.
- CSRF protection on all state-changing Laravel web routes (`@csrf`, VerifyCsrfToken).
- API auth: short-lived access tokens + refresh flow; revoke on logout; rate-limit login/OAuth endpoints.
- Role/ownership checks on every protected action (artist studio, playlist mutation, comment/delete).

## 4. SQL Injection Prevention
- Use Laravel Eloquent/Query Builder parameter binding for all queries; never concatenate user input into SQL.
- Validate and whitelist all inputs (genre, media_type, sort, IDs/slugs) via Form Requests/controllers.
- Migrations/foreign keys enforce integrity (`constrained()->cascadeOnDelete()` where appropriate).
- For any raw queries (avoid): use bindings only. No dynamic table/column names from user input.
- Encode output in Blade (`{{ }}` default) to prevent XSS; sanitize rich text if ever introduced.

## 5. Data Caching & SQLite (Local/Device-Stored User Data)
- **Primary local DB:** SQLite (`DB_CONNECTION=sqlite`, `database/database.sqlite`) for zero-root local setup; migrations remain MySQL-compatible.
- **Server/app cache:** Laravel cache for hot reads (home feed, trending, genre counts, artist cards) with keys + TTL; invalidate on upload/like/comment/delete.
- **Client/device cache (progressive):**
  - Cache static assets via Vite build hashing.
  - Store non-sensitive UI preferences locally (theme, audio/video mode, data-saver, volume) in `localStorage`.
  - Cache recently viewed track metadata/playlists for fast reopen; never store secrets/tokens in localStorage.
  - Optional IndexedDB/service-worker cache for thumbnails and recently played media metadata in data-saver mode (respect user setting).
- **Media caching:** Express serves media with proper cache/range headers; support resumable streaming.

## 6. Notification Management
- Notification types: new upload from followed artist, comment/reply on your track, like/milestone, playlist update, system/security alerts.
- Laravel stores notification records (SQLite) and user notification preferences (`database`, optional mail/push channels).
- In-app notification center: unread count, mark read/unread, mark all read, per-type opt-in/out.
- Delivery: in-app real-time/polling first; email optional; web push only with explicit permission.
- Respect privacy: no sensitive content in notification payloads; deep links use authorized routes.

## 7. Mode Management
- **Theme mode:** Dark (default, YouTube-style tokens from `DESIGN_COLOR.md`) and Light mode. Persist per user (DB) and locally (device) for guests; follow system preference on first load.
- **Playback/content mode:**
  - **Video mode:** show/play video media.
  - **Audio-only mode:** play audio track / audio stream only for video items when available to save data.
  - **Data-saver / cached mode:** prefer lower bitrate/media poster, avoid autoplay, reuse cached metadata/thumbnails, limit prefetch.
- **UI mode state:** global toggle in masthead/settings; applied via CSS variables / `data-theme` attribute.
- Defaults: dark + normal video mode; user choice overrides and syncs to profile when logged in.

## 8. Frontend / UX Consistency
- Follow `YT.md`, `DESIGN_COLOR.md`, and `UI_ELEMENTS.md` for YouTube-inspired dark UI.
- Swappable demo data: `resources/js/demoData.js` + `config/musicarwanda.php` (`MUSICARWANDA_DEMO_MODE`) with a clean adapter so real Laravel/Express data replaces demo without UI rewrites.

## 9. Security & Operations Checklist
- No `sudo`; user-space services only.
- Validate uploads (MIME, size, extension), store outside web root/public via controlled disk, serve safely.
- Rate limit auth, comments, likes, and upload endpoints.
- Secrets in `.env` only; never commit secrets.
- Log auth/security events without leaking credentials/tokens.
- Back up SQLite DB and media storage; keep migrations reversible.
