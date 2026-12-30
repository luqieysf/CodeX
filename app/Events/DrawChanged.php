<?php

namespace App\Events;

use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/** Asks the players' pages to load the game again, and may show a wrong guess to everyone. */
class DrawChanged implements ShouldBroadcastNow
{
    public function __construct(public int $gameId, public ?string $name = null, public ?string $guess = null) {}

    public function broadcastOn(): PresenceChannel
    {
        return new PresenceChannel('draw.'.$this->gameId);
    }

    public function broadcastAs(): string
    {
        return 'changed';
    }

    public function broadcastWith(): array
    {
        return ['name' => $this->name, 'guess' => $this->guess];
    }
}
