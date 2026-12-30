<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * One drawing game. The server keeps the word, the clock and the score,
 * so nobody can find the word by looking inside the page.
 */
class DrawGame extends Model
{
    use BelongsToTeam;

    public const ROUNDS = 2;

    public const SECONDS = 70;

    public const PAUSE = 6;

    public const MOST_PLAYERS = 8;

    public const WORDS = [
        'apple', 'umbrella', 'bicycle', 'robot', 'pizza', 'rocket', 'guitar', 'elephant', 'ladder', 'camera', 'volcano', 'penguin',
        'sandwich', 'castle', 'octopus', 'headphones', 'lighthouse', 'butterfly', 'ice cream', 'airplane', 'cactus', 'dinosaur', 'keyboard',
        'snowman', 'treasure', 'mushroom', 'scissors', 'rainbow', 'spider', 'burger', 'windmill', 'durian', 'kite', 'mosque', 'satay',
        'tiger', 'boat', 'glasses', 'candle', 'football', 'submarine', 'crown', 'pineapple', 'ghost', 'train', 'island', 'bridge', 'whale',
    ];

    protected $fillable = ['status', 'scores', 'turn', 'word', 'used_words', 'guessed', 'ends_at'];

    protected $casts = ['scores' => 'array', 'used_words' => 'array', 'guessed' => 'array', 'ends_at' => 'datetime'];

    protected $dateFormat = 'Y-m-d H:i:s.v';

    /** A game that people can still join. Forgotten games stop counting after an hour. */
    public function scopeCurrent($query)
    {
        return $query->where('status', '!=', 'finished')->where('updated_at', '>', now()->subHour())->latest('id');
    }

    public function players(): array
    {
        return array_map('intval', array_keys($this->scores));
    }

    public function drawerId(): ?int
    {
        return in_array($this->status, ['drawing', 'reveal'], true) ? $this->players()[$this->turn % count($this->players())] : null;
    }

    /** Changes the game while nobody else can. Returns what the callback returns. */
    public function locked(callable $change): mixed
    {
        return DB::transaction(function () use ($change) {
            $this->setRawAttributes(self::whereKey($this->id)->lockForUpdate()->firstOrFail()->getAttributes(), true);

            return $change($this);
        });
    }

    public function start(): bool
    {
        return $this->locked(function () {
            if ($this->status !== 'lobby' || count($this->scores) < 2) {
                return false;
            }
            $this->beginTurn(0);

            return true;
        });
    }

    /** Moves on when the time is up. It is safe for every player's page to ask at once. */
    public function advance(): bool
    {
        if (! $this->ends_at || $this->ends_at->isFuture()) {
            return false;
        }

        return $this->locked(function () {
            if (! $this->ends_at || $this->ends_at->isFuture()) {
                return false;
            }
            if ($this->status === 'drawing') {
                $this->reveal();
            } elseif ($this->turn + 1 < self::ROUNDS * count($this->scores)) {
                $this->beginTurn($this->turn + 1);
            } else {
                $this->finish();
            }

            return true;
        });
    }

    /** @return string right, wrong or ignored */
    public function guess(User $user, string $text): string
    {
        return $this->locked(function () use ($user, $text) {
            $canGuess = $this->status === 'drawing' && $this->ends_at->isFuture() && $user->id !== $this->drawerId()
                && array_key_exists($user->id, $this->scores) && ! in_array($user->id, $this->guessed, true);
            if (! $canGuess) {
                return 'ignored';
            }
            if (self::plain($text) !== self::plain($this->word)) {
                return 'wrong';
            }
            $left = max(0, now()->diffInSeconds($this->ends_at));
            $scores = $this->scores;
            $scores[$user->id] += 50 + (int) round(50 * $left / self::SECONDS);
            $scores[$this->drawerId()] += 25;
            $this->fill(['scores' => $scores, 'guessed' => [...$this->guessed, $user->id]]);
            count($this->guessed) >= count($scores) - 1 ? $this->reveal() : $this->save();

            return 'right';
        });
    }

    private static function plain(string $text): string
    {
        return preg_replace('/[^\p{L}\p{N}]+/u', '', mb_strtolower($text));
    }

    private function beginTurn(int $turn): void
    {
        $word = collect(self::WORDS)->diff($this->used_words)->random();
        $this->fill(['status' => 'drawing', 'turn' => $turn, 'word' => $word, 'guessed' => [], 'used_words' => [...$this->used_words, $word], 'ends_at' => now()->addSeconds(self::SECONDS)])->save();
    }

    private function reveal(): void
    {
        $this->fill(['status' => 'reveal', 'ends_at' => now()->addSeconds(self::PAUSE)])->save();
    }

    private function finish(): void
    {
        $this->fill(['status' => 'finished', 'ends_at' => null])->save();
        $stillHere = User::whereKey($this->players())->where('team_id', $this->team_id)->pluck('id');
        foreach ($stillHere as $id) {
            GameScore::create(['team_id' => $this->team_id, 'user_id' => $id, 'game' => 'draw', 'score' => $this->scores[$id]]);
        }
    }
}
