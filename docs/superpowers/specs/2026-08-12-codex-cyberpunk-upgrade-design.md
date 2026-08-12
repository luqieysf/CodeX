# CodeX — Unified Cyberpunk Upgrade — Design Spec

- **Date:** 2026-08-12
- **Status:** Approved (design) — pending implementation plan
- **Stack:** Laravel 10, PHP 8.1+, MySQL (`codex` on XAMPP), Blade, Vite 5

## 1. Goal

Turn CodeX from seven disconnected, inconsistently-styled modules into **one cohesive,
usable, cyberpunk-themed team-collaboration platform** with a shared design system,
global navigation, real authentication, and a set of connective features (presence,
team roster + activity feed, game leaderboards, notifications/polish).

Aesthetic direction: **bold but usable** — neon glow, glitch accents, scanlines, animated
grid, but visual hierarchy and readability always win.

## 2. Current state (summary of analysis)

Seven modules exist and broadly work:

| Module | Route | Controller |
|---|---|---|
| Neural Auth (login/register) | `/` | `CyberController` |
| Team Assign | `/team-assign` | `CyberController` |
| Dashboard | `/dashboard` | `CyberController` |
| Idea Forge (ideas + voting) | `/idea-forge` | `IdeaForgeController` |
| Ops Board (mission kanban) | `/ops-board` | `OpsBoardController` |
| Data Vault (files + comments) | `/datavault` | `DataVaultController` |
| Game Center (3 mini-games) | `/mini-game` | `GameController` |

Problems this upgrade fixes:

1. **No shared foundation** — five divergent layout approaches; no master layout; **no
   navigation between modules** (each is an island). `idea-forge.blade.php` pulls Tailwind
   2.2 from a CDN; `opsboard.blade.php` is 2,739 lines of inline everything.
2. **No design system** — colors (`#0ff`, `#00ff41`, `#00f0ff`, `#ff003c`) and fonts
   (Courier New / Share Tech Mono / Arial) drift page to page.
3. **Security** — `cyber_nickname` acts as a password but is stored/matched in **plaintext**;
   auth is hand-rolled `session('cyber_user_id')` checks copy-pasted into every controller
   (no middleware).
4. **Code hygiene** — duplicate game routes + `GameController` methods shadowed by closures;
   `Crewmember` vs `CrewMember` naming; dead `neural_imprints` table; unused default `User`
   model; giant inline Blade files.

## 3. Decisions (locked)

- **Scope:** Full unified upgrade across all 7 modules.
- **Auth:** Add a real **hashed passkey** + Laravel-style guard/middleware, keeping cyberpunk framing.
- **New features:** Global nav + presence; Team roster + activity feed; Game leaderboards; Notifications + polish.
- **Aesthetic:** Bold but usable.
- **Styling architecture:** **Tailwind (via Vite, not CDN) + a hand-crafted cyberpunk token
  layer & component classes.** Tailwind's theme is wired to the CSS custom-property tokens so
  there is a single source of truth. Tailwind handles spacing/layout/responsive utilities;
  the token layer + `.cx-*` component classes own the bespoke neon aesthetic.

## 4. Architecture

### 4.1 Design system (single source of truth)

- `resources/css/app.css` — Tailwind entry (`@tailwind base/components/utilities`) plus:
  - **Token layer** (`:root` CSS custom properties): color palette, fonts, spacing accents,
    radii, neon glow shadows, transition timings.
  - **Component layer** (`@layer components`): `.cx-panel` (glass-neon card), `.cx-btn`
    (`--primary/--ghost/--danger`), `.cx-input`, `.cx-badge` (role/threat badges), `.cx-nav`,
    `.cx-modal`, `.cx-toast`, `.cx-grid-bg` + `.cx-scanlines` overlays, `.cx-glitch` text util,
    `.cx-meter` (vote/progress meters).
- `tailwind.config.js` — `theme.extend` maps `colors`, `fontFamily`, `boxShadow`, etc. to the
  CSS variables so utilities and components never disagree.
- **Palette:** neon cyan `#00f0ff`, magenta `#ff2e97`, green `#00ff9c`, warn amber `#ffb020`,
  danger red `#ff003c`; base void `#05060a`, panel `#0c0f18`, border-glow rgba.
- **Type:** display = Orbitron/Rajdhani (headings), mono = Share Tech Mono / JetBrains Mono
  (data/terminal), body = Rajdhani/Inter. Loaded **once** in the master layout (self-hosted or
  a single Google Fonts link) — no per-page font drift.
- Built through the existing Vite pipeline; **no CDN runtime dependencies** for core styling.

### 4.2 Master layout

- `resources/views/layouts/codex.blade.php` — the ONE layout every module extends:
  `@vite` assets, animated grid + scanline background, **global nav**, `@yield('content')`,
  a toast container, and the shared JS bundle. Retire `layouts/app`, `layouts/apps`,
  `layouts/idea-forge` (fold unique bits into module CSS/partials).
- Shared partials: `partials/nav.blade.php`, `partials/user-chip.blade.php`,
  `partials/toast.blade.php`.

### 4.3 Current-user injection

- A `View Composer` (or middleware) resolves the logged-in `CyberUser` (with team + role)
  and shares it with all views as `$currentUser`, so the nav/user-chip always have data and
  controllers stop duplicating session lookups.

## 5. Auth redesign

- **Migration:** add `password` (hashed) to `cyber_users`; keep `real_name` as display/profile.
- **Login:** handle (`cyber_nickname`) + passkey (`password`) verified with `Hash::check`.
- **Register:** passkey + confirmation field, with a strength hint; `Hash::make` on store.
- **Middleware:** `EnsureCyberAuth` replaces scattered `session('cyber_user_id')` checks;
  applied to a route group covering dashboard, idea-forge, ops-board, datavault, team, games.
- **Legacy data:** a reseed seeder creates sample operatives/teams with known passkeys; a
  migration sets a default hashed passkey on any pre-existing passwordless row so nothing breaks.
- Cyberpunk framing preserved ("neural passkey", "imprint authenticated").

## 6. Module rebuilds (all extend the master layout + design system)

- **Auth (homepage):** terminal-boot login/register on the shared system; handle + passkey;
  tasteful glitch; unified toasts.
- **Team Assign:** neon role cards (leader/hacker/strategist/enforcer/scout/fixer), create/join
  team, live team list.
- **Dashboard:** operative **HUD hub** — status panels, quick links to every module, team
  summary, compact activity feed, access level.
- **Idea Forge:** **remove Tailwind-2 CDN**; rebuild — idea cards, neon vote meters, winner
  highlight, workspace switching, end/reset voting.
- **Ops Board:** cyberpunk **kanban** (To Do / In Progress / Done), threat-color-coded mission
  cards, deadline countdown, status moves; split the 2,739-line file into layout + CSS/JS.
- **Data Vault:** file grid/list with type icons, version chips, live comments, drag-drop
  upload, download.
- **Game Center + games:** themed hub; Memory / Skribbl / Codenames restyled; leaderboards (below).

## 7. New features

### 7.1 Global nav + presence
Persistent cyberpunk nav (master layout): links to Dashboard / Idea Forge / Ops Board /
Data Vault / Games / Team; user chip = handle + role badge + team tag + access level + logout;
active module highlighted. Backed by the current-user composer (§4.3).

### 7.2 Team roster + activity feed
- `/team` page: roster (members, roles, skills, join date, presence/last-seen) + team identity
  (name/tag/motto).
- New `activities` table, written on key events (idea posted/voted, mission created/moved,
  file uploaded, member joined). Surfaced on `/team` and (compact) on the dashboard.
- `last_seen_at` on `crew_members`, touched by the current-user middleware, drives presence.

### 7.3 Game leaderboards
- New `game_scores` table (`game`, `cyber_user_id`, `score`, `meta` JSON, `played_at`).
- Endpoints to submit + list scores; leaderboard panels on the game center and per game.

### 7.4 Notifications + polish
- One unified themed **toast** system (replaces ad-hoc SweetAlert usage; Swal may remain only
  for confirm dialogs, themed to tokens).
- Loading/disabled states on all async actions; empty states; optional **sound FX** (reuse
  `public/audio`) with a mute toggle; **mobile-responsive** layouts throughout.

## 8. Data model changes

- `cyber_users`: add `password` (string, hashed).
- `crew_members`: add `last_seen_at` (timestamp, nullable) for presence.
- New `activities`: `id`, `cyber_user_id`, `team_id` (nullable), `type`, `subject_type`,
  `subject_id` (nullable), `message`, `meta` (JSON, nullable), `timestamps`.
- New `game_scores`: `id`, `game`, `cyber_user_id`, `score` (int), `meta` (JSON, nullable),
  `played_at`, `timestamps`.
- Remove/retire dead `neural_imprints` table and its `cyber_users.neural_imprint_id` FK
  (drop via migration after confirming nothing reads it).

## 9. Code hygiene ("correct format")

- Dedupe routes in `web.php`; remove `GameController` closures shadowing methods; group routes
  under the auth middleware with consistent names.
- Rename model `Crewmember` → `CrewMember` (fix references); remove unused default `User` model
  (or repurpose); retire `neural_imprints`.
- Consistent JSON response envelope across controllers.
- Move inline `<style>`/`<script>` from giant Blade files into Vite-compiled CSS and
  `resources/js` modules.

## 10. Testing strategy

Laravel feature tests:
- Auth: register hashes passkey; login succeeds with correct passkey, fails with wrong; legacy
  default-passkey path.
- Middleware: protected routes redirect unauthenticated visitors; allow authenticated.
- Idea Forge: submit idea; vote increments; end/reset voting.
- Ops Board: create operation; status update moves column.
- Leaderboard: submit score; list returns ranked scores.
- Activity feed: key events write an `activities` row.

## 11. Non-goals (YAGNI)

- No real-time websockets (presence is last-seen polling / on-load, not live sockets).
- No multi-tenant orgs beyond the existing team concept.
- No email/password-reset flow (passkey is set at register; reset is out of scope for now).
- No rewrite of game *logic* — games are restyled and given score submission only.

## 12. Risks & verification

- **Build toolchain:** Tailwind-via-Vite needs Node/npm available and `npm run build` to
  succeed on this XAMPP box — verify before relying on `@vite`. Fallback: Tailwind standalone CLI.
- **DB running:** XAMPP MySQL must be up to run migrations/seeders — verify first.
- **Legacy auth data:** confirm the default-passkey migration + reseed path before touching login.
- Each large Blade file is audited as it's touched; behavior preserved unless explicitly changed.

## 13. Suggested build order

1. Foundation: Vite + Tailwind + token/component layers + master layout + current-user composer.
2. Auth upgrade (migration + middleware + login/register rebuild) + tests.
3. Global nav + dashboard HUD.
4. Idea Forge (drop CDN) → Ops Board → Data Vault rebuilds.
5. Team roster + activity feed.
6. Game Center restyle + leaderboards.
7. Notifications/polish + responsive pass + final test sweep.
