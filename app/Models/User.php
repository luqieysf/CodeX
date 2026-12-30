<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = ['name', 'handle', 'password', 'specialty'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'joined_at' => 'datetime'];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function joinRequest(): HasOne
    {
        return $this->hasOne(JoinRequest::class);
    }

    public function leads(): bool
    {
        return $this->team !== null && $this->team->leader_id === $this->id;
    }

    public function initials(): string
    {
        return mb_strtoupper(collect(preg_split('/\s+/', trim($this->name)))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode(''));
    }

    public function enter(Team $team): void
    {
        $this->forceFill(['team_id' => $team->id, 'joined_at' => now()])->save();
        $this->joinRequest()->delete();
        $this->setRelation('team', $team);
    }
}
