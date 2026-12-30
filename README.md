# CodeX, a neon workspace for small teams

[![Tests](https://github.com/luqieysf/CodeX/actions/workflows/test.yml/badge.svg)](https://github.com/luqieysf/CodeX/actions/workflows/test.yml)

Teams plan missions, vote on ideas, share files and play games together. When someone changes something, everyone else sees it straight away. Built with Laravel 13, WebSockets and MySQL.

It began as a group hangout app that five of us built at CodeDayKL in December 2025, where I made the games, the task page and the file uploads. This is a rebuilt version from December 2026.

![The missions board with four columns: To do, In progress, Done and Cancelled](docs/missions.png)

## What it does

| | |
| --- | --- |
| **Missions** | Drag them between columns, give them to a teammate, add steps and comments, and filter by person, priority or late |
| **Ideas** | Everyone suggests and votes. The leader ends the vote, and the winner can become a mission. Past votes are kept |
| **Files** | Upload a newer version and still download every older one |
| **Games** | Draw and guess from different computers, find pairs, or play a word game. The best scores are saved |
| **Team** | Join with a code or ask the leader. See who is online and what changed |

Press <kbd>Ctrl</kbd> <kbd>K</kbd> to search everything.

### Home

![The home page: open missions, my missions, the current vote, and who is online](docs/home.png)

### Quick Draw, on two computers

One person draws, and the lines appear on the other screens while they draw.

![The same drawing on two screens. Aina sees the word, Daniel only sees how long it is](docs/draw.png)

### Voting

![Three ideas with their votes](docs/ideas.png)

### File versions

![A poster with two versions and a comment](docs/file.png)

### On a phone

![Home, missions, ideas and a game on a phone](docs/phone.png)

## Try it

You need [Docker](https://www.docker.com/products/docker-desktop/).

```
docker compose up --build
```

Open http://localhost:8100 and choose **Enter as the leader** or **Enter as a member**. The demo team is made up. To see the live updates, open the leader in one browser and the member in another.

For a real team, set `DEMO` to `"false"` in `docker-compose.yml` first and create an account.

<details>
<summary>Run it without Docker</summary>

You need PHP 8.4, Composer, Node.js and MySQL 8 with an empty database called `codex`.

```
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

In a second terminal, start the live updates:

```
php artisan reverb:start
```

</details>

## How it keeps teams safe

- **Teams are separate.** Every mission, idea, file, comment and game is looked up inside your own team. Anything else gives "not found", even if you guess its address.
- **One vote per person.** The database itself refuses a second one, so another browser does not help.
- **Files are stored privately** under random names, outside the public folder. They are sent as downloads, so an uploaded program never runs.
- **Leaders decide** who joins, when a vote ends and who leads next. The server checks this, not only the buttons.
- **Guessing is limited**, for passwords and for invite codes.
- **The drawing game keeps its secret.** The server only sends the word to the person who draws, and it checks the guesses.
- **Only its own scripts run.** The pages forbid scripts and styles from anywhere else.

## How the live updates work

```mermaid
flowchart LR
    A[Aina's browser] -- 1. moves a mission --> S[Laravel]
    S -- 2. saves --> D[(MySQL)]
    S -- 3. missions changed --> R[Reverb]
    R -- 4. missions changed --> B[Daniel's browser]
    B -- 5. asks for the new board --> S
```

The message only says *which part* changed, never what is in it. Each browser then asks for that part itself, so the usual checks decide what it may see. If the live server stops, work is still saved, and pages catch up when it is back.

| Folder | What is inside |
| --- | --- |
| `app/Http/Controllers` | One class for each area, such as missions, ideas and files |
| `app/Models` | Teams and their work. `BelongsToTeam` keeps teams apart, and `DrawGame` runs the drawing game |
| `resources/js` | Live updates, the board and the three games |
| `resources/views` | The pages |
| `tests/Feature` | The tests. `PrivacyTest` tries to reach another team's work |

## Tests

```
vendor/bin/phpunit
```

They use an empty database in memory, so they never touch your data.

## Credits

Icons by [Lucide](https://lucide.dev). Fonts: Orbitron, Rajdhani and Share Tech Mono.
