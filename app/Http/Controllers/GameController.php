<?php

namespace App\Http\Controllers;

use App\Support\Live;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /** The highest score each game can really give. Drawing scores are counted by the server. */
    private const MOST = ['memory' => 100, 'code' => 10];

    public function index()
    {
        $team = $this->me()->team;

        return view('games.index', [
            'boards' => ['draw' => $team->leaderboard('draw'), 'memory' => $team->leaderboard('memory'), 'code' => $team->leaderboard('code')],
            'live' => $team->drawGames()->current()->first(),
        ]);
    }

    public function memory()
    {
        return view('games.memory', ['members' => $this->others()]);
    }

    public function code()
    {
        return view('games.code', ['members' => $this->others()]);
    }

    public function score(Request $request)
    {
        $data = $request->validate([
            'game' => 'required|in:memory,code',
            'scores' => 'required|array|min:1|max:2',
            'scores.*.player' => ['required', 'integer', 'distinct', $this->teammate()],
            'scores.*.score' => ['required', 'integer', 'min:0', 'max:'.(self::MOST[$request->input('game')] ?? 0)],
        ]);
        // Someone can only save a game that they played in.
        abort_unless(collect($data['scores'])->contains('player', $this->me()->id), 422);
        foreach ($data['scores'] as $row) {
            $this->me()->team->scores()->create(['user_id' => $row['player'], 'game' => $data['game'], 'score' => $row['score']]);
        }
        Live::changed($this->me(), 'games');

        return ['saved' => true];
    }

    private function others()
    {
        return $this->me()->team->members->where('id', '!=', $this->me()->id);
    }
}
