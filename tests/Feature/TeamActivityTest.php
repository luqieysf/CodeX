<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\CyberUser;
use App\Models\CrewMember;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamActivityTest extends TestCase
{
    use RefreshDatabase;

    private function operativeOnTeam(string $role = 'hacker'): array
    {
        $user = CyberUser::create(['real_name' => 'Op', 'cyber_nickname' => 'op_'.uniqid(), 'password' => bcrypt('x')]);
        $team = Team::create(['name' => 'Neon Runners', 'tag' => 'RUN'.uniqid(), 'leader_id' => $user->id, 'motto' => 'Ghost in.']);
        $crew = CrewMember::create(['user_id' => $user->id, 'team_id' => $team->id, 'role' => $role, 'joined_at' => now(), 'skills' => ['Coding']]);

        return [$user, $team, $crew];
    }

    public function test_action_records_activity_for_the_team(): void
    {
        [$user, $team] = $this->operativeOnTeam();

        $this->withSession(['cyber_user_id' => $user->id])
            ->from(route('idea-forge.index'))
            ->post(route('idea-forge.submit'), [
                'title' => 'Signal Boost', 'description' => 'amplify the mesh network', 'user_name' => $user->cyber_nickname,
            ]);

        $this->assertDatabaseHas('activities', [
            'cyber_user_id' => $user->id,
            'team_id' => $team->id,
            'type' => 'idea.created',
        ]);
    }

    public function test_team_page_renders_roster_and_feed(): void
    {
        [$user, $team] = $this->operativeOnTeam('leader');
        Activity::create(['cyber_user_id' => $user->id, 'team_id' => $team->id, 'type' => 'ops.created', 'message' => 'deployed operation “Blackout”']);

        $this->withSession(['cyber_user_id' => $user->id])->get(route('team.index'))
            ->assertOk()
            ->assertSee($team->name, false)
            ->assertSee('OPERATIVES', false)
            ->assertSee('deployed operation', false);
    }

    public function test_team_page_redirects_without_crew(): void
    {
        $user = CyberUser::create(['real_name' => 'New', 'cyber_nickname' => 'new_'.uniqid(), 'password' => bcrypt('x')]);

        $this->withSession(['cyber_user_id' => $user->id])->get(route('team.index'))
            ->assertRedirect(route('team.assign'));
    }

    public function test_middleware_touches_presence(): void
    {
        [$user, , $crew] = $this->operativeOnTeam();
        $this->assertNull($crew->last_seen_at);

        $this->withSession(['cyber_user_id' => $user->id])->get(route('team.index'));

        $this->assertNotNull($crew->fresh()->last_seen_at);
    }
}
