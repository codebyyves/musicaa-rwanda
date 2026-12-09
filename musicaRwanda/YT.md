# YT.md — YouTube-Inspired Layout & Component Architecture (musicaRwanda)
Owner: **Yves Niyonshuti, Kigali, Rwanda**. All frontend views must follow this structure.

## Core Page Shells

### 1) Sticky Top Masthead (`56px` height)
- Fixed top, full width, `--yt-bg-base` with `--yt-border-subtle` bottom border.
- **Left:** menu toggle (hamburger) + `musicaRwanda` logo mark (red play/accent mark + "musicaRwanda" wordmark; small "by Yves Niyonshuti · Kigali" attribution in footer/about, not cluttering masthead).
- **Center:** pill-shaped search input. Styles: bg `#121212`, border `1px solid #303030`, text `#f1f1f1`, placeholder `#aaaaaa`. Right-attached search button bg `#222222` with border `#303030`. Placeholder: `Search Rwandan songs, artists, genres...`
- **Right:** Upload/Studio action (icon pill), notifications placeholder (optional), user avatar/profile menu; guests see Sign in pill.

### 2) Collapsible Left Navigation Rail
- **Expanded:** `240px`. **Mini rail:** `72px` (icons + short labels). Collapses on smaller screens to overlay drawer.
- Items (with icons): Home, Trending Rwanda, Genres/Explore, Artists/Subscriptions, Playlists, Artist Studio.
- Active item: `--yt-bg-surface` background, bold/filled icon. Hover: `--yt-bg-surface`.

### 3) Sticky Horizontal Genre Chips Bar
- Sits below masthead, above feed. Scrollable horizontally (no wrap).
- Pills: default `--yt-bg-surface` bg, `--yt-text-primary` text, `--yt-border-subtle` border. Hover `--yt-bg-surface-hover`.
- Active chip: bg `#f1f1f1`, text `#0f0f0f`.
- Default chips: `All`, `Afrobeat`, `Gakondo`, `Kinyatrap`, `Gospel`, `R&B`, `Hip-Hop`, `Audio`, `Music Videos`.

### 4) Home Feed Grid
- Responsive grid, `16px` gap. 1 col mobile, 2 col sm, 3 col lg/xl, 4 col 2xl (when rail collapsed/space allows).
- Card: 16:9 thumbnail, `border-radius: 12px`, overflow hidden, hover subtle scale.
- Bottom-right badge: duration (video) or `AUDIO` badge; dark translucent bg.
- Below thumb: `36px` circular artist avatar (left) + meta (right).
- Title: 2-line clamp, `16px`/`600`, `line-height 1.4`, `--yt-text-primary`.
- Meta: artist stage name (line 1), `views · upload time` (line 2), `13px`/`400`, `--yt-text-secondary`.

### 5) Watch / Player View
- Two-column on desktop: primary (fluid) + right sidebar (`402px` max) "Up next" queue. Stacks on mobile.
- **Primary:** 16:9 video or audio visualizer player (rounded 12px). Title (20px/700). Action pill buttons row: Like (with count), Share, Save to Playlist. Artist channel row: avatar, name + city, Subscribe/Follow state button. Collapsible description box (`--yt-bg-surface`, rounded 12px) showing views/date + description. Comments thread below.
- **Up Next:** vertical list of compact media cards (thumb left, meta right).

## Responsive Behavior
- <640px: single column, sidebar becomes overlay drawer, search collapses to icon/row.
- 640–1024px: 2-col feed, mini rail.
- >1024px: expanded rail (toggleable), 3-4 col feed.
