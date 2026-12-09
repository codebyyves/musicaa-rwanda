# UI_ELEMENTS.md — Reusable UI Primitives & Swappable Demo Data (musicaRwanda)
Owner: **Yves Niyonshuti, Kigali, Rwanda**.

## Reusable Components (Blade/JS primitives)

### `MastheadBar`
- Props: auth user, search query. Contains menu toggle, logo, search form, upload/profile actions.
- Behavior: toggles sidebar rail (Alpine `sidebarOpen` / `mini` state persisted in localStorage).

### `SidebarRail`
- Props: active route. Renders nav items with icon+label. Expanded 240px / mini 72px; mobile drawer overlay.
- Items: Home (`/`), Trending Rwanda (`/?sort=trending`), Genres/Explore (`/#genres`), Artists (`/artists`), Playlists (`/playlists`), Artist Studio (`/studio`).

### `CategoryChipBar`
- Props: chips array, active value, base URL/query key. Renders horizontal scrollable pills.
- Active uses `--yt-chip-active-bg/text`; others use `--yt-bg-surface`.

### `MediaCard`
- Props: track/media object (id/slug, title, thumbnail, duration/label, media_type, artist{name,avatar,slug}, views, created_at).
- Renders 16:9 thumb, bottom-right badge (`AUDIO` for mp3/audio, duration for video), avatar, 2-line title, artist + meta.
- Must support both `.mp4` video and `.mp3` audio indicators.

### `PlayerStage`
- Props: media object. Renders `<video>` for video types, styled audio visualizer/poster + `<audio>` for audio types.
- Uses `--yt-bg-base`/black stage, 16:9, rounded 12px.

### `ActionPillGroup`
- Actions: Like (POST, count), Share (copy link), Save to Playlist (menu). Pill style: `--yt-bg-surface` hover `--yt-bg-surface-hover`, rounded-full.

### `ArtistChannelRow`
- Props: artist (name, avatar, city, subscribers/tracks count). Shows avatar, name, meta, Subscribe/Follow button (primary white pill like YT).

### `CommentItem`
- Props: author avatar/name, time, body. Simple vertical thread; input at top for authed users.

## Swappable Demo Data Rules
- **Location:** `resources/js/demoData.js` (frontend) and `config/musicarwanda.php` (`demo_mode` flag). Seed data lives in `database/seeders/RwandaMusicSeeder.php`.
- **Single toggle:** set `MUSICARWANDA_DEMO_MODE=true` in `.env` (or `config('musicarwanda.demo_mode')`). Frontend reads `window.__MR_CONFIG__.demoMode` / imports from `demoData.js`.
- **Contract (shape):** each media item: `{ id, slug, title, description, genre, media_type: 'audio'|'video', media_url, thumbnail_url, duration, views_count, likes_count, created_at_human, artist: { id, name, stage_name, city, avatar_url, slug } }`.
- **Swap rule:** When real API is ready, set `demo_mode=false` and point `window.__MR_CONFIG__.mediaApiBase` to the Express+Mongoose backend (for media/likes/comments/playlists) while Laravel remains source of truth for users/artists (`/api/artists`, auth). UI components consume the same shape; only the data source adapter changes.
- **No UI rewrites:** components must never hardcode demo values; they read from props or the data adapter.
