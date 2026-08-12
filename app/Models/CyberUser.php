<?php
// app/Models/CyberUser.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CyberUser extends Model
{
    protected $table = 'cyber_users';
    protected $fillable = ['real_name', 'cyber_nickname'];
    
    public function crewMember(): HasOne
    {
        return $this->hasOne(CrewMember::class, 'user_id');
    }

    public function neuralImprint()
    {
        return $this->belongsTo(NeuralImprint::class);
    }

    // app/Models/NeuralImprint.php
    public function cyberUser()
    {
        return $this->hasOne(CyberUser::class);
    }
}