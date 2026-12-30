<?php

namespace Tests;

use App\Models\Mission;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    /** Each person starts with a session of their own, as on their own device. */
    public function actingAs($user, $guard = null)
    {
        $this->flushSession();

        return parent::actingAs($user->fresh(), $guard);
    }

    /** @return array{Team, User, User} a team with its leader and one member */
    protected function team(): array
    {
        $team = Team::factory()->create();
        $leader = User::factory()->in($team)->create();
        $team->forceFill(['leader_id' => $leader->id])->save();

        return [$team, $leader, User::factory()->in($team)->create()];
    }

    protected function mission(Team $team, array $data = []): Mission
    {
        return Mission::factory()->create(['team_id' => $team->id] + $data)->fresh();
    }

    protected function missionForm(array $data = []): array
    {
        return $data + ['title' => 'Write the plan', 'status' => 'todo', 'priority' => 'high'];
    }
}
