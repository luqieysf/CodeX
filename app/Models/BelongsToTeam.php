<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Keeps teams apart. When a web address names a record, it is only looked up
 * inside the signed-in person's own team. Any other team's record is "not found".
 */
trait BelongsToTeam
{
    public function resolveRouteBinding($value, $field = null)
    {
        $team = auth()->user()?->team_id;
        abort_if($team === null, 404);

        return $this->where('team_id', $team)->where($field ?? $this->getRouteKeyName(), $value)->firstOrFail();
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The person who made it and the team leader may remove it. */
    public function removableBy(User $user): bool
    {
        return $this->user_id === $user->id || $user->leads();
    }
}
