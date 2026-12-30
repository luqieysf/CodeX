<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Idea extends Model
{
    use BelongsToTeam;

    protected $fillable = ['team_id', 'round_id', 'user_id', 'title', 'description'];

    public function round(): BelongsTo
    {
        return $this->belongsTo(Round::class);
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function voters(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'idea_votes');
    }
}
