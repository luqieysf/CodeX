<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One question the team votes on. Old rounds are kept, so past decisions can be looked up. */
class Round extends Model
{
    use BelongsToTeam;

    protected $fillable = ['question', 'closed_at'];

    protected $casts = ['closed_at' => 'datetime'];

    public function ideas(): HasMany
    {
        return $this->hasMany(Idea::class);
    }

    public function isOpen(): bool
    {
        return $this->closed_at === null;
    }

    public function ranked()
    {
        return $this->ideas()->with(['user', 'voters'])->withCount('voters')->orderByDesc('voters_count')->orderBy('id')->get();
    }

    /** The idea or ideas with the most votes, once voting has ended. */
    public function winners()
    {
        if ($this->isOpen()) {
            return collect();
        }
        $ideas = $this->ranked();
        $most = $ideas->max('voters_count');

        return $most ? $ideas->where('voters_count', $most)->values() : collect();
    }
}
