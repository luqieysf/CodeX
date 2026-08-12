<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameScore extends Model
{
    protected $fillable = ['game', 'cyber_user_id', 'score', 'meta', 'played_at'];

    protected $casts = [
        'meta' => 'array',
        'played_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(CyberUser::class, 'cyber_user_id');
    }
}
