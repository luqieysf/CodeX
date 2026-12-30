<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SharedFile extends Model
{
    use BelongsToTeam;

    protected $fillable = ['user_id', 'name', 'description'];

    public function versions(): HasMany
    {
        return $this->hasMany(FileVersion::class)->orderByDesc('number');
    }

    public function latestVersion(): HasOne
    {
        return $this->hasOne(FileVersion::class)->ofMany('number', 'max');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->oldest('id');
    }

    /**
     * Uploads are saved outside the public folder under a random name with no
     * ending, so the web server can never run them.
     */
    public function addVersion(UploadedFile $upload, User $user): FileVersion
    {
        $path = 'files/'.$this->team_id.'/'.bin2hex(random_bytes(20));
        Storage::disk('local')->putFileAs(dirname($path), $upload, basename($path));

        try {
            return DB::transaction(function () use ($upload, $user, $path) {
                self::whereKey($this->id)->lockForUpdate()->first();
                $this->touch();

                return $this->versions()->create([
                    'user_id' => $user->id,
                    'number' => ($this->versions()->max('number') ?? 0) + 1,
                    'original_name' => mb_substr(basename(str_replace('\\', '/', $upload->getClientOriginalName())), -200),
                    'path' => $path,
                    'mime' => $upload->getMimeType() ?? 'application/octet-stream',
                    'size' => $upload->getSize(),
                ]);
            });
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }
    }

    public function remove(): void
    {
        $paths = $this->versions()->pluck('path')->all();
        $this->delete();
        Storage::disk('local')->delete($paths);
    }
}
