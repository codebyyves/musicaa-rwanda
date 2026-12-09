# DESIGN_COLOR.md — YouTube Dark-Theme Color Tokens & Typography (musicaRwanda)
Owner: **Yves Niyonshuti, Kigali, Rwanda**. Use these tokens consistently across all frontend views.

## Color Tokens (CSS Custom Properties / Tailwind equivalents)

| Token | Value | Usage | Tailwind note |
|---|---|---|---|
| `--yt-bg-base` | `#0f0f0f` | Main app background | `bg-[#0f0f0f]` |
| `--yt-bg-elevated` | `#212121` | Menus, dropdowns, modals | `bg-[#212121]` |
| `--yt-bg-surface` | `#272727` | Pills, secondary buttons, hover chips, cards | `bg-[#272727]` |
| `--yt-bg-surface-hover` | `#3f3f3f` | Active hover state | `hover:bg-[#3f3f3f]` |
| `--yt-bg-input` | `#121212` | Search input field | `bg-[#121212]` |
| `--yt-border-subtle` | `#303030` | Dividers, input borders | `border-[#303030]` |
| `--yt-text-primary` | `#f1f1f1` | Titles, primary labels | `text-[#f1f1f1]` |
| `--yt-text-secondary` | `#aaaaaa` | Artist names, view counts, timestamps | `text-[#aaaaaa]` |
| `--yt-accent-red` | `#ff0000` | Brand mark, live/progress bar accent | `text-[#ff0000]` / `bg-[#ff0000]` |
| `--yt-accent-blue` | `#3ea6ff` | Links, active focus rings, verified badges | `text-[#3ea6ff]` |
| `--yt-chip-active-bg` | `#f1f1f1` | Selected category chip background | `bg-[#f1f1f1]` |
| `--yt-chip-active-text` | `#0f0f0f` | Selected category chip text | `text-[#0f0f0f]` |

## Supporting Values
- Scrollbar/thumb (subtle): `#717171`
- Danger/destructive: `#ff4444` (use sparingly)
- Success: `#2e7d32` (use sparingly)

## Typography
- Font family: `Roboto, Arial, sans-serif` (load Roboto via Bunny/Google fonts).
- Base size: `14px`.
- Video title (card): `16px`, weight `600`, line-height `1.4`, max 2 lines (clamp).
- Video title (watch): `20px`, weight `700`, line-height `1.4`.
- Metadata / secondary: `13px`, weight `400`, line-height `1.4`, color `--yt-text-secondary`.
- Section headings: `18px-20px`, weight `700`.
- Buttons/pills: `14px`, weight `500`.

## Spacing & Radii
- Thumbnail radius: `12px` (cards), `12px` (player).
- Pill/chip radius: `8px` (chips) or `9999px` (action pills/search).
- Grid gap: `16px` (row gap `24-32px` for feed).
- Masthead height: `56px`.

## Interaction
- Hover on surfaces: transition to `--yt-bg-surface-hover`.
- Focus ring: `2px` `--yt-accent-blue` outline offset.
- Keep contrast high; never place `--yt-text-secondary` on light backgrounds.
