<?php
// app/Models/CrewMember.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrewMember extends Model
{
    protected $fillable = ['user_id', 'team_id', 'role', 'status', 'skills', 'joined_at', 'last_seen_at'];
    protected $casts = [
        'skills' => 'array',
        'joined_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    /** Considered "online" if seen within the last 5 minutes. */
    public function isOnline(): bool
    {
        return $this->last_seen_at && $this->last_seen_at->gt(now()->subMinutes(5));
    }
    
    public function user()
    {
        return $this->belongsTo(CyberUser::class);
    }
    
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}