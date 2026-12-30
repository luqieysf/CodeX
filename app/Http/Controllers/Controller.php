<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\Rule;

abstract class Controller
{
    protected function me(): User
    {
        return request()->user();
    }

    protected function leaderOnly(): void
    {
        abort_unless($this->me()->leads(), 403, 'Only the team leader can do this.');
    }

    /** Keeps the records where one of the columns contains these words, taken literally. */
    protected function containing($query, array $columns, string $words)
    {
        $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_substr($words, 0, 100)).'%';

        return $query->where(function ($query) use ($columns, $like) {
            foreach ($columns as $column) {
                $query->orWhereRaw("{$column} like ? escape '!'", [$like]);
            }
        });
    }

    /** Someone in my own team. */
    protected function teammate()
    {
        return Rule::exists('users', 'id')->where('team_id', $this->me()->team_id);
    }
}
