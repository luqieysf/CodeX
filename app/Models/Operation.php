<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    use HasFactory;

    // Fields we can mass assign
    protected $fillable = [
        'name',
        'objective',
        'roles',
        'deadline',
        'threat',
        'status',
        'notes',
    ];

    // Cast roles as array and deadline as Carbon date
    protected $casts = [
        'roles' => 'array', // stored as JSON in DB
        'deadline' => 'datetime',
    ];
}
