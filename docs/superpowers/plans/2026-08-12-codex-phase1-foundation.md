# CodeX Cyberpunk Upgrade — Phase 1: Foundation — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Establish the shared design system, master layout, and current-user plumbing that every module will be rebuilt on — producing a working, themed shell verified in the browser.

**Architecture:** Tailwind (via Vite, no CDN) provides layout/spacing/responsive utilities; a hand-crafted cyberpunk **token layer** (CSS custom properties) + `@layer components` (`.cx-*` classes) own the neon aesthetic, with `tailwind.config.js` wired to the same tokens so utilities and components never disagree. One `layouts/codex.blade.php` master layout that all future modules extend. A view composer shares the logged-in `CyberUser` with every view.

**Tech Stack:** Laravel 10, PHP 8.2, MySQL, Blade, Vite 5, Tailwind CSS 3, PostCSS, Autoprefixer.

## Global Constraints

- **No CDN runtime dependencies** for core styling/fonts — everything compiles through Vite.
- **Single source of truth for design tokens:** CSS custom properties in `resources/css/app.css`; `tailwind.config.js` references them.
- **Palette (exact):** neon-cyan `#00f0ff`, neon-magenta `#ff2e97`, neon-green `#00ff9c`, warn-amber `#ffb020`, danger-red `#ff003c`, bg-void `#05060a`, bg-panel `#0c0f18`, bg-elevated `#141a28`, text-primary `#e6f6ff`, text-muted `#7d8bab`, border-glow `rgba(0,240,255,0.25)`.
- **Fonts:** display = `Orbitron`, mono = `Share Tech Mono`, body = `Rajdhani`. Self-hosted via `@fontsource/*` packages (installed through npm, bundled by Vite) — no Google Fonts CDN link.
- **Aesthetic:** bold but usable — readability and hierarchy win over effects.
- Preserve all existing routes/behavior; Phase 1 adds infrastructure and does not remove any module yet.

---

### Task 1: Install & wire Tailwind + PostCSS + fonts through Vite

**Files:**
- Modify: `package.json` (add devDependencies + `@fontsource` deps)
- Create: `tailwind.config.js`
- Create: `postcss.config.js`
- Modify: `resources/css/app.css` (create if absent — currently only `resources/js` exists)
- Modify: `vite.config.js` (ensure `resources/css/app.css` is an input)
- Modify: `resources/js/app.js` (import the css entry so Vite emits it, or add css to vite input)

**Interfaces:**
- Produces: a Vite build that emits `public/build/assets/app-*.css` containing Tailwind's base/components/utilities + the token/component layers; the `@vite(['resources/css/app.css','resources/js/app.js'])` directive usable in Blade.

- [ ] **Step 1: Install dependencies**

```bash
npm install -D tailwindcss@^3.4 postcss@^8.4 autoprefixer@^10.4
npm install @fontsource/orbitron @fontsource/share-tech-mono @fontsource/rajdhani
```

- [ ] **Step 2: Create `postcss.config.js`**

```js
export default {
  plugins: {
    tailwindcss: {},
    autoprefixer: {},
  },
};
```

- [ ] **Step 3: Create `tailwind.config.js` wired to CSS variables**

```js
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        'neon-cyan': 'var(--cx-cyan)',
        'neon-magenta': 'var(--cx-magenta)',
        'neon-green': 'var(--cx-green)',
        'warn-amber': 'var(--cx-amber)',
        'danger-red': 'var(--cx-red)',
        'void': 'var(--cx-void)',
        'panel': 'var(--cx-panel)',
        'elevated': 'var(--cx-elevated)',
        'txt': 'var(--cx-text)',
        'txt-muted': 'var(--cx-text-muted)',
      },
      fontFamily: {
        display: ['Orbitron', 'sans-serif'],
        mono: ['"Share Tech Mono"', 'monospace'],
        body: ['Rajdhani', 'sans-serif'],
      },
      boxShadow: {
        'glow-cyan': '0 0 20px rgba(0,240,255,0.35)',
        'glow-magenta': '0 0 20px rgba(255,46,151,0.35)',
      },
      borderColor: {
        glow: 'var(--cx-border-glow)',
      },
    },
  },
  plugins: [],
};
```

- [ ] **Step 4: Confirm `resources/css/app.css` is a Vite input**

In `vite.config.js`, ensure the `laravel({ input: [...] })` array includes `'resources/css/app.css'` and `'resources/js/app.js'`. Put a temporary minimal `app.css` in place (real content in Task 2):

```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

- [ ] **Step 5: Build and verify Tailwind compiles**

Run: `npm run build`
Expected: exits 0; `public/build/manifest.json` exists and references an `app-*.css` asset. Verify Tailwind is present:

```bash
grep -l "tailwind" public/build/assets/app-*.css >/dev/null && echo "tailwind emitted" || (echo "MISSING" && exit 1)
```
Expected output: `tailwind emitted`

- [ ] **Step 6: Commit**

```bash
git add package.json package-lock.json tailwind.config.js postcss.config.js vite.config.js resources/css/app.css resources/js/app.js
git commit -m "build: add Tailwind + PostCSS + self-hosted fonts via Vite"
```
> (If git is not initialized, skip commit steps for this project — noted in handoff.)

---

### Task 2: Design token layer + `.cx-*` component classes

**Files:**
- Modify: `resources/css/app.css` (full token + component layers)

**Interfaces:**
- Produces (CSS classes consumed by every later task): `.cx-panel`, `.cx-btn` + `.cx-btn--primary/--ghost/--danger`, `.cx-input`, `.cx-label`, `.cx-badge` + role/threat modifiers, `.cx-nav`, `.cx-nav__link` (+ `.is-active`), `.cx-chip`, `.cx-modal`, `.cx-toast` + `.cx-toast--success/--error/--warn`, `.cx-grid-bg`, `.cx-scanlines`, `.cx-glitch`, `.cx-meter` + `.cx-meter__fill`.

- [ ] **Step 1: Write token `:root` block + font imports** with the exact palette from Global Constraints, importing the `@fontsource` CSS at the top of `app.css`, e.g. `@import '@fontsource/orbitron/700.css';` etc., then `:root { --cx-cyan:#00f0ff; ... }`.

- [ ] **Step 2: Write base layer** — `body` uses `var(--cx-void)` background + `var(--cx-text)` + `font-body`; heading defaults to `font-display`; selection color; custom neon scrollbar.

- [ ] **Step 3: Write `@layer components`** — implement each `.cx-*` class listed in Interfaces with real CSS (glass panel with border-glow + backdrop blur; buttons with neon border, glow-on-hover, disabled state; inputs with focus glow; badges color-mapped to role/threat; nav bar; toast slide-in; `.cx-grid-bg` animated grid via layered `linear-gradient`; `.cx-scanlines` repeating-linear-gradient overlay; `.cx-glitch` text-shadow glitch keyframes; `.cx-meter` fill bar).

- [ ] **Step 4: Build**

Run: `npm run build`
Expected: exits 0. Then verify a sample component class is emitted:
```bash
grep -q "cx-panel" public/build/assets/app-*.css && echo OK || (echo MISSING && exit 1)
```
Expected: `OK`

- [ ] **Step 5: Commit** (`style: add cyberpunk design tokens + component classes`).

---

### Task 3: Master layout + shared partials

**Files:**
- Create: `resources/views/layouts/codex.blade.php`
- Create: `resources/views/partials/nav.blade.php`
- Create: `resources/views/partials/user-chip.blade.php`
- Create: `resources/views/partials/toast.blade.php`
- Create: `resources/js/codex.js` (toast helper + nav interactions), imported from `resources/js/app.js`

**Interfaces:**
- Consumes: `.cx-*` classes (Task 2), `$currentUser` (Task 4 — may be null in Phase 1, template must null-guard).
- Produces: a layout other views extend via `@extends('layouts.codex')` with `@section('content')`; a JS `window.cxToast(message, type)` helper; nav links to `dashboard`, `idea-forge.index`, `ops-board`, `datavault.index`, `game.center`, and `team` (route added in a later phase — use `url('/team')` placeholder guarded by `Route::has`).

- [ ] **Step 1:** Build `layouts/codex.blade.php`: `<!doctype html>`, `<head>` with `@vite(['resources/css/app.css','resources/js/app.js'])`, meta viewport, CSRF meta tag, `<title>@yield('title','CodeX')</title>`. `<body class="cx-grid-bg">` containing `.cx-scanlines` overlay, `@include('partials.nav')`, `<main>@yield('content')</main>`, `@include('partials.toast')`, `@stack('scripts')`.
- [ ] **Step 2:** Build `partials/nav.blade.php`: `.cx-nav` with glitch wordmark "CODEX" and `.cx-nav__link` items; mark active via `request()->routeIs(...)`; include `@include('partials.user-chip')`; hamburger toggle for mobile.
- [ ] **Step 3:** Build `partials/user-chip.blade.php`: null-guarded — if `$currentUser` show handle + role badge + team tag + access level + logout link; else show a "AUTHENTICATE" link to `route('home')`.
- [ ] **Step 4:** Build `partials/toast.blade.php`: a fixed container `#cx-toasts`; and `resources/js/codex.js` exposing `window.cxToast` that appends a `.cx-toast--{type}` node, plus flashing Laravel `session('success'/'error'/'info')` on load.
- [ ] **Step 5: Verify render** — temporarily add `Route::get('/__smoke', fn () => view('layouts.codex'))` is not needed; instead covered by Task 5's styleguide. Just build: `npm run build` (exits 0) and `php -l` the blade is not applicable. Confirm no Blade compile errors via Task 5.
- [ ] **Step 6: Commit** (`feat: add codex master layout + nav/user-chip/toast partials`).

---

### Task 4: Current-user view composer + presence hook

**Files:**
- Create: `app/Http/View/Composers/CurrentUserComposer.php`
- Create: `app/Providers/CyberViewServiceProvider.php` (or register in existing `AppServiceProvider`)
- Modify: `config/app.php` providers array (if new provider) — or `app/Providers/AppServiceProvider.php@boot`
- Test: `tests/Feature/CurrentUserComposerTest.php`

**Interfaces:**
- Consumes: `session('cyber_user_id')`, `App\Models\CyberUser` with `crewMember.team`.
- Produces: every view receives `$currentUser` (a `CyberUser` or `null`).

- [ ] **Step 1: Write the failing test**

```php
public function test_current_user_is_shared_with_views_when_logged_in(): void
{
    $user = \App\Models\CyberUser::create(['real_name' => 'Neo', 'cyber_nickname' => 'trinity_'.uniqid()]);
    $this->withSession(['cyber_user_id' => $user->id]);
    view()->composer('*', \App\Http\View\Composers\CurrentUserComposer::class);
    $shared = view('partials.user-chip')->render();
    $this->assertStringContainsString($user->cyber_nickname, $shared);
}

public function test_current_user_is_null_when_logged_out(): void
{
    $shared = view('partials.user-chip')->render();
    $this->assertStringContainsString('AUTHENTICATE', $shared);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=CurrentUserComposerTest`
Expected: FAIL (composer class not found).

- [ ] **Step 3: Implement composer** — `CurrentUserComposer::compose(View $view)` reads `session('cyber_user_id')`, loads `CyberUser::with('crewMember.team')->find($id)` (or null), computes access level, and calls `$view->with('currentUser', $user)`. Register it for `'*'` in the service provider's `boot()`.

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=CurrentUserComposerTest`
Expected: PASS (2 assertions).

- [ ] **Step 5: Commit** (`feat: share current CyberUser with all views via composer`).

---

### Task 5: Style-guide page (visual proof of the system)

**Files:**
- Create: `resources/views/styleguide.blade.php`
- Modify: `routes/web.php` (add `Route::get('/styleguide', fn () => view('styleguide'))->name('styleguide');`)

**Interfaces:**
- Consumes: `layouts.codex`, all `.cx-*` components.
- Produces: a browseable `/styleguide` page rendering every component — the acceptance surface for Phase 1.

- [ ] **Step 1:** Build `styleguide.blade.php` extending `layouts.codex`, with sections rendering: color swatches, all button variants (incl. disabled + loading), inputs + labels, panels, role badges (all 6 roles), threat badges, meters at several fill levels, a demo modal trigger, and toast trigger buttons calling `window.cxToast(...)`.
- [ ] **Step 2: Build assets** — `npm run build` (exits 0).
- [ ] **Step 3: Route smoke test**

```php
// tests/Feature/StyleguideTest.php
public function test_styleguide_renders(): void
{
    $this->get('/styleguide')->assertOk()->assertSee('CODEX', false);
}
```
Run: `php artisan test --filter=StyleguideTest` → PASS.

- [ ] **Step 4: Visual verification in browser** — serve the app (`php artisan serve` or XAMPP vhost) and open `/styleguide`; confirm neon panels/buttons/badges/meters render, fonts load (Orbitron headings, Share Tech Mono data), grid + scanline background animate, and a toast fires. (Agentic worker: use the browser preview tool to screenshot and confirm.)
- [ ] **Step 5: Commit** (`feat: add /styleguide component gallery`).

---

## Self-Review

- **Spec coverage (Phase 1 scope):** §4.1 design system → Tasks 1–2; §4.2 master layout → Task 3; §4.3 current-user injection → Task 4; verification surface → Task 5. Auth (§5), modules (§6), features (§7), data model (§8) are later phases — intentionally out of Phase 1.
- **Placeholder scan:** token/component CSS is specified by concrete class list + behavior (real values live in `app.css` during execution — appropriate for bespoke visual CSS; not vague "add styling"). Config files and the composer test are given in full.
- **Type consistency:** class names in Task 2 Interfaces are reused verbatim in Tasks 3 & 5; `$currentUser` (Task 4) is null-guarded in Task 3.

---

## Phase Roadmap (subsequent plans — written after each phase is verified)

- **Phase 2 — Auth upgrade:** `password` migration + reseed/legacy default; hashed login/register rebuild on the system; `EnsureCyberAuth` middleware + protected route group; feature tests.
- **Phase 3 — Global nav live + Dashboard HUD:** activate nav across app; rebuild dashboard as the operative hub (status panels, quick links, access level, activity feed slot).
- **Phase 4 — Module rebuilds:** Idea Forge (drop Tailwind-2 CDN), Ops Board (kanban, split the 2,739-line file), Data Vault — each on the design system, behavior preserved.
- **Phase 5 — Team roster + activity feed:** `/team` page, `activities` table + event writes, `last_seen_at` presence, dashboard feed.
- **Phase 6 — Game Center + leaderboards:** restyle hub + 3 games; `game_scores` table + submit/list endpoints + leaderboard panels.
- **Phase 7 — Notifications + polish + hygiene:** unified toasts everywhere, loading/empty states, sound FX + mute, responsive pass, route/model cleanup (dedupe routes, `CrewMember` rename, retire `neural_imprints`/unused `User`), full test sweep.
