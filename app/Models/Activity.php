<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = ['cyber_user_id', 'team_id', 'type', 'message', 'meta'];

    protected $casts = ['meta' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(CyberUser::class, 'cyber_user_id');
    }

    /**
     * Record an activity for the current operative + their team.
     * Silently no-ops if there is no authenticated operative.
     */
    public static function record(string $type, string $message, array $meta = []): void
    {
        $userId = session('cyber_user_id');
        if (! $userId) {
            return;
        }

        $teamId = CrewMember::where('user_id', $userId)->value('team_id');

        static::create([
            'cyber_user_id' => $userId,
            'team_id' => $teamId,
            'type' => $type,
            'message' => $message,
            'meta' => $meta ?: null,
        ]);
    }
}
