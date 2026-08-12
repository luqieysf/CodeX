<?php
// app/Models/Team.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = ['name', 'tag', 'motto', 'status', 'leader_id'];
    
    public function members(): HasMany
    {
        return $this->hasMany(CrewMember::class);
    }
    
    public function leader()
    {
        return $this->belongsTo(CyberUser::class, 'leader_id');
    }
}