<?php

namespace App\Http\Controllers;

use App\Events\DrawChanged;
use App\Models\DrawGame;
use App\Models\User;
use App\Support\Live;
use Illuminate\Http\Request;

class DrawController extends Controller
{
    /** Goes to the team's running game, or opens a new one. */
    public function open()
    {
        $game = $this->me()->team->drawGames()->current()->first();
        if (! $game) {
            $game = $this->me()->team->drawGames()->create(['scores' => [], 'used_words' => [], 'guessed' => []]);
            Live::changed($this->me(), 'games', 'opened a drawing game');
        }

        return redirect()->route('draw', $game);
    }

    public function show(DrawGame $draw)
    {
        $me = $this->me()->id;
        $joined = $draw->locked(function (DrawGame $game) use ($me) {
            if ($game->status !== 'lobby' || array_key_exists($me, $game->scores) || count($game->scores) >= DrawGame::MOST_PLAYERS) {
                return false;
            }
            $game->update(['scores' => $game->scores + [$me => 0]]);

            return true;
        });
        if ($joined) {
            Live::send(new DrawChanged($draw->id));
        }

        return view('games.draw', ['game' => $draw]);
    }

    public function state(DrawGame $draw)
    {
        if ($draw->advance()) {
            Live::send(new DrawChanged($draw->id));
            if ($draw->status === 'finished') {
                Live::changed($this->me(), 'games');
            }
        }
        $me = $this->me()->id;
        $names = User::whereKey($draw->players())->pluck('name', 'id');
        $drawer = $draw->drawerId();
        $seesWord = $draw->status === 'reveal' || $drawer === $me || in_array($me, $draw->guessed, true);

        return [
            'status' => $draw->status,
            'turn' => $draw->turn,
            'turns' => DrawGame::ROUNDS * max(1, count($draw->scores)),
            'drawer' => $drawer,
            'playing' => array_key_exists($me, $draw->scores),
            'word' => $draw->word && $draw->status !== 'finished' ? ($seesWord ? $draw->word : preg_replace('/\S/u', '_', $draw->word)) : null,
            'knows' => $seesWord,
            // Seconds instead of a time of day, because the clocks of two computers differ.
            'left' => $draw->ends_at ? max(0, round(now()->diffInMilliseconds($draw->ends_at) / 1000, 1)) : null,
            'seconds' => DrawGame::SECONDS,
            'players' => collect($draw->scores)->map(fn ($score, $id) => [
                'id' => (int) $id, 'name' => $names[$id] ?? 'Someone', 'score' => $score, 'guessed' => in_array((int) $id, $draw->guessed, true),
            ])->values(),
        ];
    }

    public function start(DrawGame $draw)
    {
        abort_unless(array_key_exists($this->me()->id, $draw->scores), 403);
        abort_unless($draw->start(), 422, 'The game needs at least two players.');
        Live::send(new DrawChanged($draw->id));

        return ['started' => true];
    }

    public function guess(Request $request, DrawGame $draw)
    {
        $text = $request->validate(['guess' => 'required|string|max:40'])['guess'];
        $result = $draw->guess($this->me(), $text);
        if ($result !== 'ignored') {
            Live::send($result === 'right' ? new DrawChanged($draw->id) : new DrawChanged($draw->id, $this->me()->name, $text));
        }

        return ['result' => $result];
    }
}
