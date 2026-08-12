<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Idea extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name', // Add this
        'workspace_id',
        'title',
        'description',
        'votes',
        'is_winner',
        'is_tied', // Add this
        'status',
    ];

    protected $casts = [
        'is_winner' => 'boolean',
        'is_tied' => 'boolean',
        'votes' => 'integer',
    ];

    // Remove user relationship since no auth
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }
}
