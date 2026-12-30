<?php

namespace App\Support;

use App\Events\TeamChanged;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Str;

class Live
{
    /** Updates everyone's open pages, and adds a line to the team's activity when there is one. */
    public static function changed(User $by, string $part, ?string $message = null, ?int $teamId = null): void
    {
        $teamId ??= $by->team_id;
        if ($message !== null) {
            Activity::create(['team_id' => $teamId, 'user_id' => $by->id, 'message' => Str::limit($message, 190)]);
        }
        self::send(new TeamChanged($teamId, $part));
    }

    /** The work is already saved, so a live server that is down is only written to the log. */
    public static function send(object $event): void
    {
        rescue(fn () => event($event));
    }
}
