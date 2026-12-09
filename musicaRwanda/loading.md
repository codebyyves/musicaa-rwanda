# loading.md — musicaRwanda Performance, Search Suggestions & Seamless Session Continuity

- **Project:** musicaRwanda (Rwandan Artist Music & Video Streaming Platform)
- **Owner & Creator:** Yves Niyonshuti (Rwanda)
- **Architecture:** Laravel (users, artists, search keyword analytics, sessions) + Node.js/Express & Mongoose (audio/video feeds, media metadata) + Client/SQLite local cache.
- **Environment Rule:** User-space execution only; no `sudo` required.

---

## 1. High-Speed Data Loading & Rendering
- **Stale-While-Revalidate (SWR) Feed Loading:**
  - Render cached home feeds, genre tabs, and artist profiles immediately from client storage (`IndexedDB` / `localStorage` / local SQLite cache) in under 100ms, then fetch fresh updates silently in the background.
- **Skeleton Placeholders (YouTube-Style):**
  - Display dark-theme shimmer skeletons matching 16:9 thumbnail cards, avatars, and title bars (`#272727` pulse) while uncached data loads so layout shift (`CLS`) stays near zero.
- **Cursor-Based Pagination & Lazy Media:**
  - Load feed items in compact pages (e.g., 12–16 cards per batch) with infinite scroll or "Load more" triggers.
  - Lazy-load offscreen thumbnails (`loading="lazy"`) and preload only metadata (`preload="metadata"`) on audio/video players until the user starts playback.
- **Lean Payloads & Compression:**
  - Return only fields needed for feed cards (ID, title, thumbnail URL, duration, artist stage name, views, timestamp) on list endpoints; defer full descriptions and comments until the Watch page opens.

---

## 2. YouTube-Style Instant Search Query Suggestions
- **Multi-Source Suggestion Ranking:**
  - Combine three sources into a fast, deduplicated dropdown (max 8–10 suggestions):
    1. **User's Recent Searches:** Stored locally on the user's device for instant zero-network display on focus.
    2. **Most-Searched Keywords:** Top trending Rwandan search terms aggregated safely (parameterized/validated queries) and cached with a short TTL.
    3. **Live Catalog Matches:** Prefix/fuzzy matches against Rwandan artist stage names, song/video titles, and genres (`Afrobeat`, `Gakondo`, `Kinyatrap`, `Gospel`, `R&B`, `Hip-Hop`).
- **Debouncing & Request Cancellation:**
  - Debounce keystrokes by `150–200ms` and cancel in-flight requests (`AbortController`) when the user keeps typing so stale responses never overwrite newer ones.
- **Client Prefix Cache:**
  - Cache suggestion responses by normalized query prefix in memory/local storage for 5–10 minutes to make repeated backspaces and edits instantaneous.

---

## 3. Fast User-Side Caching & Local Storage Sync
- **Layered Client Cache:**
  - **Memory Cache:** Instant in-session lookup for already visited feeds, artist channels, and search suggestions.
  - **Persistent Device Cache (SQLite / IndexedDB / Local Storage):** Persist recent feeds, saved playlists, user preferences, and top search keywords so repeat visits and slow connections load immediately.
- **Smart Cache Invalidation:**
  - Tag cached items with version/timestamp keys (`feed_v1`, `artist_{id}_v1`). When the user likes a track, uploads media, or edits a profile, update the local cache optimistically and refresh the affected key in the background.

---

## 4. Seamless & Secure Session Management (No Abrupt Logout)
When an active access token or short-lived session window reaches expiry, keep the user signed in smoothly without kicking them back to the login screen:
- **Silent Token Refresh (Rotating Refresh Tokens):**
  - Pair short-lived access tokens (e.g., 15 minutes) with secure `HttpOnly`, `SameSite` refresh tokens (or rolling Laravel session renewal).
  - When an API request returns `401 Unauthorized` due to an expired access token, an HTTP interceptor automatically calls `/api/auth/refresh` in the background, rotates the token, and retries the user's original request transparently.
- **Request Queueing During Refresh:**
  - If multiple requests fire at the exact moment a token expires, queue them behind a single refresh call so only one renewal runs and all pending actions complete smoothly.
- **Graceful Fallback Only on Revoked/Invalid Sessions:**
  - Only prompt for re-authentication if the refresh token itself is explicitly revoked, compromised (reuse detected), or expired after extended inactivity—preserving the user's current page, player state, and draft inputs.     