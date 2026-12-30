<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'tag', 'motto'];

    protected static function booted(): void
    {
        static::creating(fn (Team $team) => $team->invite_code ??= self::newCode());
        static::created(fn (Team $team) => $team->currentRound());
    }

    /** Leaves out letters and numbers that look alike. */
    public static function newCode(): string
    {
        return collect(range(1, 8))->map(fn () => 'ABCDEFGHJKMNPQRSTUVWXYZ23456789'[random_int(0, 30)])->implode('');
    }

    public function members(): HasMany
    {
        return $this->hasMany(User::class)->orderBy('name');
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function joinRequests(): HasMany
    {
        return $this->hasMany(JoinRequest::class);
    }

    public function missions(): HasMany
    {
        return $this->hasMany(Mission::class);
    }

    public function rounds(): HasMany
    {
        return $this->hasMany(Round::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(SharedFile::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(GameScore::class);
    }

    public function drawGames(): HasMany
    {
        return $this->hasMany(DrawGame::class);
    }

    /** The newest voting round. Every team always has one. */
    public function currentRound(): Round
    {
        return $this->rounds()->latest('id')->first() ?? $this->rounds()->create(['question' => 'What should we do next?']);
    }

    /** Best score of each person, highest first. */
    public function leaderboard(string $game)
    {
        return $this->scores()->where('game', $game)
            ->selectRaw('user_id, max(score) as best')->groupBy('user_id')
            ->orderByDesc('best')->limit(5)->with('user')->get();
    }
}
