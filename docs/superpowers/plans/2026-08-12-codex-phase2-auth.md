# CodeX Cyberpunk Upgrade — Phase 2: Auth — Implementation Plan

> **For agentic workers:** implement task-by-task; each task ends with a passing test/verification and a commit.

**Goal:** Replace the plaintext nickname-as-password with a real hashed "neural passkey", gate protected routes with middleware, and rebuild login/register on the design system — without locking out existing accounts.

**Architecture:** Add a hashed `password` column to `cyber_users`. Login = handle (`cyber_nickname`) + passkey (`password`) via `Hash::check`. Register hashes the passkey. Existing rows get a passkey defaulted to a hash of their nickname (so they keep working). A `cyber.auth` middleware guards the operative-only routes. The homepage is rebuilt as a standard-POST form on `layouts.codex` with inline errors + toast flashes.

**Tech Stack:** Laravel 10, Blade, Tailwind/Vite design system (Phase 1), SQLite for tests.

## Global Constraints

- Preserve access for existing `cyber_users` rows (legacy passkey = `Hash::make(cyber_nickname)`).
- Keep cyberpunk framing: "handle", "neural passkey", "imprint authenticated".
- Passkey rules: required, min 6 chars, confirmed.
- Do not touch real `codex` data in tests (SQLite in-memory).

---

### Task 1: Migration — hashed passkey column + legacy backfill

**Files:**
- Create: `database/migrations/2026_08_12_000001_add_password_to_cyber_users_table.php`

- [ ] **Step 1:** Write migration: add `password` (string, nullable) after `cyber_nickname`; then backfill every existing row with `password = Hash::make(cyber_nickname)` so legacy operatives can log in using their nickname as the passkey. `down()` drops the column.
- [ ] **Step 2:** Run `php artisan migrate` against the real DB; verify column exists: `php artisan db:table cyber_users` shows `password`.
- [ ] **Step 3:** Commit `feat(auth): add hashed password column with legacy backfill`.

### Task 2: Model — make password fillable + hidden

**Files:**
- Modify: `app/Models/CyberUser.php`

- [ ] **Step 1:** Add `'password'` to `$fillable`; add `protected $hidden = ['password'];`; add `protected $casts = ['password' => 'hashed'];` (Laravel 10 auto-hash cast) — but since controllers will `Hash::make` explicitly, DO NOT also use the cast (double-hash). Decision: use `$hidden` only, hash in the controller/seeder. Keep it explicit.
- [ ] **Step 2:** Commit `refactor(auth): expose password on CyberUser as fillable+hidden`.

### Task 3: EnsureCyberAuth middleware

**Files:**
- Create: `app/Http/Middleware/EnsureCyberAuth.php`
- Modify: `app/Http/Kernel.php` (register alias `cyber.auth`)
- Test: `tests/Feature/Auth/EnsureCyberAuthTest.php`

**Interfaces:**
- Produces: route middleware alias `cyber.auth` that redirects to `route('home')` with `error` flash when `session('cyber_user_id')` is missing/invalid; passes otherwise.

- [ ] **Step 1: Failing test** — a route `Route::get('/__protected', fn () => 'ok')->middleware('cyber.auth')` defined inside the test; assert guest is redirected to `/` and an authed session gets 200. (Define the test route via `Route::middleware('web')` in the test's `setUp` using `app('router')`.)
- [ ] **Step 2:** Run → fails (alias unknown).
- [ ] **Step 3:** Implement middleware + register alias.
- [ ] **Step 4:** Run → passes.
- [ ] **Step 5:** Commit `feat(auth): add cyber.auth middleware`.

### Task 4: Rebuild login/register controller actions (hashed)

**Files:**
- Modify: `app/Http/Controllers/CyberController.php` (`login`, `register`)
- Test: `tests/Feature/Auth/AuthFlowTest.php`

**Interfaces:**
- `login(Request)`: validates `cyber_nickname` + `password` (bag `login`); on success sets `session('cyber_user_id')`, redirects to `dashboard` (has crew) or `team.assign`; on failure `back()->withInput()->withErrors([...],'login')->with('error',...)`.
- `register(Request)`: validates `real_name`, unique `cyber_nickname`, confirmed `password` min:6 (bag `register`); `Hash::make`; sets session; redirects to `team.assign` with success flash.

- [ ] **Step 1: Failing tests** (AuthFlowTest): register hashes + logs in + redirects to team.assign; register rejects duplicate nickname; register requires confirmed min-6 passkey; login succeeds with correct passkey; login fails wrong passkey; login fails unknown handle; legacy user (password = Hash::make(nickname)) logs in with nickname.
- [ ] **Step 2:** Run → fail.
- [ ] **Step 3:** Implement the two actions (standard POST + redirect, `Hash::make`/`Hash::check`).
- [ ] **Step 4:** Run → pass.
- [ ] **Step 5:** Commit `feat(auth): hashed passkey login/register with redirects`.

### Task 5: Rebuild homepage view on the design system

**Files:**
- Modify: `resources/views/homepage.blade.php` (extend `layouts.codex`, login+register toggle, `@csrf`, inline `@error` from bags, `old()` repopulation, passkey + confirm fields)

- [ ] **Step 1:** Rewrite homepage extending `layouts.codex`: terminal-boot header, two `.cx-panel` forms (login: handle + passkey; register: real name + handle + passkey + confirm), toggle via a small script, inline errors from `$errors->login` / `$errors->register`, active tab = register-bag-has-errors ? register : login.
- [ ] **Step 2:** `npm run build`; verify `/` renders 200 (`php artisan test --filter=AuthFlowTest` still green + a `HomepageRendersTest` asserting 200 + sees "NEURAL").
- [ ] **Step 3:** Browser check `http://localhost/CodeX/` — forms styled, toggle works, submit a bad login shows error toast/inline.
- [ ] **Step 4:** Commit `feat(auth): rebuild login/register on codex design system`.

### Task 6: Protect routes + seeder

**Files:**
- Modify: `routes/web.php` (wrap operative routes in `Route::middleware('cyber.auth')->group`)
- Create: `database/seeders/CyberSeeder.php`; Modify: `database/seeders/DatabaseSeeder.php`
- Test: `tests/Feature/Auth/ProtectedRoutesTest.php`

- [ ] **Step 1: Failing test** — guest GET `/dashboard`, `/idea-forge`, `/ops-board`, `/datavault`, `/mini-game` each redirect to `/`; authed operative (with crew) gets non-redirect.
- [ ] **Step 2:** Run → fail (currently open).
- [ ] **Step 3:** Wrap those routes (team-assign, assign-role, dashboard, profile.get, idea-forge.*, ops-board.*, datavault.*, games/mini-game) in the `cyber.auth` group. Keep `/`, `/login`, `/register`, `/logout`, `/styleguide` public. Write `CyberSeeder` creating an idempotent demo team + operatives with known passkeys (leader `v`/`password`).
- [ ] **Step 4:** Run → pass; run full suite.
- [ ] **Step 5:** Commit `feat(auth): gate operative routes + demo seeder`.

## Self-Review
- Spec §5 coverage: hashed column (T1), model (T2), middleware (T3), login/register (T4), view (T5), protected group + legacy (T1/T6). ✓
- Legacy access preserved via nickname-hash backfill (T1) and tested (T4). ✓
- No double-hash: password cast NOT used; explicit `Hash::make` (T2 note). ✓
