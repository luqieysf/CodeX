<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'owner_id',
        'voting_active',
    ];

    protected $casts = [
        'voting_active' => 'boolean',
    ];

    public function ideas()
    {
        return $this->hasMany(Idea::class);
    }

    // Remove users relationship since no auth
    public function getWinner()
    {
        return $this->ideas()->where('is_winner', true)->first();
    }
}
