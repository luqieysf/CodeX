# CodeX — Cyberpunk Team Collaboration Platform

A neon, cyberpunk-themed collaboration hub for crews: authenticate as an operative,
join a team, pitch and vote on ideas, run missions on a kanban board, share files,
and blow off steam in the game center — all wrapped in one cohesive design system.

Built with **Laravel 10 · PHP 8.2 · MySQL · Blade · Tailwind + Vite**.

---

## Features

| Module | What it does |
|--------|--------------|
| **Neural Auth** | Register/login with a **hashed passkey**; middleware-gated operative routes |
| **Team Assign** | Pick a role (leader / hacker / strategist / enforcer / scout / fixer), create or join a crew |
| **Dashboard** | Operative HUD — access level, squad stats (count-up), quick launch, activity feed |
| **Idea Forge** | Submit ideas, live vote, end / reopen voting, auto-pick the winner |
| **Ops Board** | Mission **kanban** with **drag-and-drop** status, threat levels, live deadline countdowns |
| **Data Vault** | Upload files (drag-drop), previews, versions, live comments |
| **Team** | Crew roster with online-presence dots + a team activity feed |
| **Game Center** | Memory / Skribbl / Codenames with a persistent leaderboard |

**Extras:** ⌘K / Ctrl-K command palette, Web-Audio UI sound FX (with mute), animated
aurora background, toast notifications, mobile-responsive layouts.

---

## Requirements

- PHP **8.1+** (tested on 8.2) with the usual Laravel extensions
- Composer 2
- Node **18+** and npm
- MySQL (or MariaDB) — e.g. via **XAMPP**

---

## Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database + asset path:

```ini
DB_DATABASE=codex
DB_USERNAME=root
DB_PASSWORD=

# This app is served from the PROJECT ROOT (front controller in ./index.php),
# while compiled assets live in ./public. ASSET_URL points asset()/@vite at the
# public dir so CSS/JS/fonts resolve. On XAMPP under htdocs/CodeX use:
ASSET_URL=/CodeX/public
```

```bash
# 3. Create the database (name must match DB_DATABASE), then:
php artisan migrate --seed      # runs migrations + seeds the demo world

# 4. Build the front-end assets
npm run build                   # or: npm run dev  (live reload while editing)
```

> **Important:** the CSS/JS is compiled by Vite into `public/build/` (gitignored).
> After a fresh clone — or any edit to `resources/css/app.css` / `resources/js/*` —
> run `npm run build` (or `npm run dev`) or the styling won't appear.

---

## Running it

**With XAMPP:** start Apache + MySQL and open
<http://localhost/CodeX/> (adjust the path to your folder name).

**Or with the built-in server:**

```bash
php artisan serve
```

…then open the printed URL (set `ASSET_URL=/public` in `.env` for this mode).

---

## Using it

`php artisan migrate --seed` creates a demo crew you can log in with immediately:

| Handle | Passkey | Role |
|--------|---------|------|
| `v` | `password` | Leader of *Neon Runners* |
| `trinity` | `password` | Hacker |
| `morpheus` | `password` | Strategist |
| `dozer` | `password` | Enforcer |

1. Open the app and **log in** as `v` / `password` (or **register** a new operative).
2. New operatives pick a **role** on the Team Assign screen (leaders create a crew; others join one).
3. Use the top nav — or hit **⌘K / Ctrl-K** — to jump between modules.
4. Toggle UI sound with the **🔊** button in the nav.

The seeder fills every module with sample data (ideas with votes, missions across the
board, files, a leaderboard, and an activity feed) so nothing looks empty. Re-run
`php artisan db:seed --class=DemoSeeder` any time to reset the demo world.

---

## Testing

```bash
php artisan test
```

Feature tests run against an **in-memory SQLite** database (configured in
`phpunit.xml`), so they never touch your real `codex` data.

---

## Project layout

- `resources/css/app.css` — the entire cyberpunk **design system** (tokens + `.cx-*` components)
- `resources/js/codex.js` — toasts, command palette, sound engine, count-up
- `resources/views/layouts/codex.blade.php` — the shared master layout every page extends
- `app/Http/Controllers/` — one controller per module
- `database/seeders/DemoSeeder.php` — the demo world

---

## License

Coursework / educational project. Laravel itself is MIT-licensed.
