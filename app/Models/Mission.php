<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model
{
    use BelongsToTeam, HasFactory;

    public const STATUSES = ['todo' => 'To do', 'doing' => 'In progress', 'done' => 'Done', 'cancelled' => 'Cancelled'];

    public const PRIORITIES = ['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'];

    protected $fillable = ['user_id', 'assignee_id', 'title', 'details', 'status', 'priority', 'due_at'];

    protected $attributes = ['status' => 'todo', 'priority' => 'medium'];

    protected $casts = ['due_at' => 'datetime', 'completed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::saving(function (Mission $mission) {
            if ($mission->isDirty('status')) {
                $mission->completed_at = $mission->status === 'done' ? now() : null;
            }
        });
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(MissionStep::class)->orderBy('id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->oldest('id');
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['todo', 'doing']);
    }

    public function scopeOverdue($query)
    {
        return $query->open()->where('due_at', '<', now());
    }

    /** Soonest first, then the most important. Missions without a date come last. */
    public function scopeInOrder($query)
    {
        return $query->orderByRaw('due_at is null')->orderBy('due_at')
            ->orderByRaw("case priority when 'high' then 0 when 'medium' then 1 else 2 end")->orderBy('id');
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['todo', 'doing'], true);
    }

    public function isOverdue(): bool
    {
        return $this->isOpen() && $this->due_at?->isPast();
    }

    public function dueLabel(): ?string
    {
        if (! $this->due_at) {
            return null;
        }
        if ($this->isOverdue()) {
            return 'Late by '.$this->due_at->diffForHumans(['parts' => 1, 'syntax' => true]);
        }

        return match (true) {
            $this->due_at->isToday() => 'Today, '.$this->due_at->format('g:i a'),
            $this->due_at->isTomorrow() => 'Tomorrow, '.$this->due_at->format('g:i a'),
            default => $this->due_at->format('D j M'),
        };
    }
}
