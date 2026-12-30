<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Always reached through its mission, which belongs to a team. */
class MissionStep extends Model
{
    protected $fillable = ['text', 'done'];

    protected $casts = ['done' => 'boolean'];
}
