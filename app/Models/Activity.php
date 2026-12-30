<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use BelongsToTeam;

    protected $fillable = ['team_id', 'user_id', 'message'];
}
