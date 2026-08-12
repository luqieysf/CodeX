<?php

namespace App\Http\Controllers;

use App\Models\GameScore;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GameController extends Controller
{
    /** Game keys → display labels. */
    public const GAMES = [
        'memory'    => 'Memory Matrix',
        'skribbl'   => 'Neural Draw',
        'codenames' => 'Code Breaker',
    ];

    public function center()
    {
        $leaderboards = [];
        foreach (array_keys(self::GAMES) as $key) {
            $leaderboards[$key] = $this->topScores($key);
        }

        return view('game-center', compact('leaderboards'));
    }

    public function memory()
    {
        return view('games.memory-game', ['leaderboard' => $this->topScores('memory')]);
    }

    public function skribbl()
    {
        return view('games.skribbl-game');
    }

    public function codenames()
    {
        return view('games.codenames-game');
    }

    /** Record a score for the authenticated operative. */
    public function storeScore(Request $request)
    {
        $data = $request->validate([
            'game' => 'required|string|in:'.implode(',', array_keys(self::GAMES)),
            'score' => 'required|integer|min:0',
            'meta' => 'nullable|array',
        ]);

        GameScore::create([
            'game' => $data['game'],
            'cyber_user_id' => session('cyber_user_id'),
            'score' => $data['score'],
            'meta' => $data['meta'] ?? null,
            'played_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'leaderboard' => $this->topScores($data['game']),
        ]);
    }

    private function topScores(string $game, int $limit = 5)
    {
        return GameScore::with('user')
            ->where('game', $game)
            ->orderByDesc('score')
            ->orderBy('played_at')
            ->limit($limit)
            ->get()
            ->map(fn ($s) => [
                'handle' => optional($s->user)->cyber_nickname ?? 'anon',
                'score' => $s->score,
            ]);
    }
}
