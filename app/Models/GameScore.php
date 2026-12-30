<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameScore extends Model
{
    use BelongsToTeam;

    protected $fillable = ['team_id', 'user_id', 'game', 'score'];
}
