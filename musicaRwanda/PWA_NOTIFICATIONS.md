# PWA & Notification Management — musicaRwanda

- **Project:** musicaRwanda
- **Owner:** Yves Niyonshuti (Kigali, Rwanda)
- **Rule:** No `sudo`. User-space only. Keeps existing Laravel/Express routes intact.

## PWA Install
- `public/manifest.webmanifest`: name/short_name `musicaRwanda`, `display: standalone`, `background_color/theme_color: #0f0f0f`, icons.
- `public/sw.js`: offline shell cache (app shell + icons) + `push` / `notificationclick` handlers.
- `resources/views/components/install-app-popup.blade.php`: listens for `beforeinstallprompt`, defers prompt, shows dark YT-styled banner ("Install musicaRwanda..."). `Install App` triggers prompt; `Later` stores dismiss timestamp in `localStorage` (`mr_install_dismissed_at`) with 7-day cooldown. Hidden in standalone (`display-mode: standalone` / `navigator.standalone`). iOS Safari shows "Tap Share -> Add to Home Screen" guide.
- Registered in `resources/js/app.js` and rendered in `layouts/app.blade.php`.

## Notification Categories
1. **New Releases** — when a Rwandan artist publishes new audio/video.
2. **Top Playing** — daily/trending ranking of most-played Rwandan songs.
3. **Daily Digest** — featured Rwandan artist, fresh drops, chart movers.

## Frontend UI
- **Header bell + unread badge** (`layouts/navigation.blade.php`): opens YouTube-style dark panel (`#212121`) with tabs `All | New Releases | Top Playing | Daily Digest`, "Mark all as read", and preference toggles (stored locally; synced to Laravel when authed).
- **Live toast popup** (`components/notification-toasts.blade.php`): slide-in cards for incoming updates with "Play Now" / "Dismiss".
- **Push opt-in**: "Turn on desktop/phone push alerts" button calls `Notification.requestPermission()` only on user click, then POSTs subscription to Laravel.

## Backend Wiring
- **Laravel (source of truth for users/prefs/history):**
  - `notifications` table (id, user_id FK, type, title, body, data json, read_at, created_at) + `notification_preferences` / `push_subscriptions` tables.
  - Endpoints: `GET /notifications/feed`, `POST /notifications/read-all`, `POST /notifications/{id}/read`, `POST /notifications/preferences`, `POST /notifications/push-subscribe` (auth, CSRF, validated, Eloquent parameterized).
- **Express + Mongoose (media source):**
  - `GET /api/notifications/feed` returns `{ newReleases, topPlayingSongs, dailyDigest }` from Mongo media/play stats for panel/toasts (read-only, safe query params).
  - Existing routes remain intact.

## How to Test
1. `cd musicaRwanda && /opt/lampp/bin/php artisan serve --host=127.0.0.1 --port=8000` (Laravel).
2. `cd musicRwandaBackend && npm run dev` (Express; needs Mongo configured per `.env.sample`).
3. Open http://127.0.0.1:8000 — install banner appears (non-standalone). Use browser DevTools > Application to inspect manifest/SW.
4. Click bell icon for notification drawer; use "Enable push alerts" (requires HTTPS/localhost permission).
5. For demo, feed falls back to seeded/demo items when API unavailable.
