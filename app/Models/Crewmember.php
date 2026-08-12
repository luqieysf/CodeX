<?php
// app/Models/CrewMember.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrewMember extends Model
{
    protected $fillable = ['user_id', 'team_id', 'role', 'status', 'skills'];
    protected $casts = ['skills' => 'array'];
    
    public function user()
    {
        return $this->belongsTo(CyberUser::class);
    }
    
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}