<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NeuralImprint extends Model
{
    use HasFactory;

    protected $fillable = [
        'real_name',
        'cyber_nickname',
        'access_code',
        'registered_at'
    ];

    protected $casts = [
        'registered_at' => 'datetime'
    ];
}