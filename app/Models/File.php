<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'path', 'type', 'version', 'user_id', 'user_name', 'role', 'description'
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}