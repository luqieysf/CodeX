<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Only members can listen to their own team. It also shows who is online.
Broadcast::channel('team.{id}', fn (User $user, int $id) => $user->team_id === $id ? ['id' => $user->id, 'name' => $user->name] : false);

Broadcast::channel('draw.{id}', fn (User $user, int $id) => $user->team_id && $user->team->drawGames()->whereKey($id)->exists()
    ? ['id' => $user->id, 'name' => $user->name] : false);
