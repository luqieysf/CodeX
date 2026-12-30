<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Always reached through its file, which belongs to a team. */
class FileVersion extends Model
{
    /** Kinds that are safe to show inside a page. Everything else is download only. */
    private const SHOWN = [
        'image/png' => 'image', 'image/jpeg' => 'image', 'image/gif' => 'image', 'image/webp' => 'image',
        'audio/mpeg' => 'audio', 'audio/ogg' => 'audio', 'audio/x-wav' => 'audio', 'audio/wav' => 'audio',
    ];

    protected $fillable = ['user_id', 'number', 'original_name', 'path', 'mime', 'size'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function preview(): ?string
    {
        return self::SHOWN[$this->mime] ?? null;
    }

    public function readableSize(): string
    {
        return $this->size < 1024 * 1024 ? max(1, (int) round($this->size / 1024)).' KB' : round($this->size / 1024 / 1024, 1).' MB';
    }

    public function ending(): string
    {
        return mb_strtoupper(mb_substr(pathinfo($this->original_name, PATHINFO_EXTENSION), 0, 5)) ?: 'FILE';
    }
}
