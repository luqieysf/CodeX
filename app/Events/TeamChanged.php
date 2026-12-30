<?php

namespace App\Events;

use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

/**
 * Tells the team's open pages which part changed. It carries no content:
 * each page then loads that part again, with its own permission checks.
 */
class TeamChanged implements ShouldBroadcastNow
{
    public function __construct(public int $teamId, public string $part) {}

    public function broadcastOn(): PresenceChannel
    {
        return new PresenceChannel('team.'.$this->teamId);
    }

    public function broadcastAs(): string
    {
        return 'changed';
    }

    public function broadcastWith(): array
    {
        return ['part' => $this->part];
    }
}
