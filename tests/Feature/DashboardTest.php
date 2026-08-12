<?php

namespace Tests\Feature;

use App\Models\CyberUser;
use App\Models\CrewMember;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function operativeWithCrew(): CyberUser
    {
        $user = CyberUser::create(['real_name' => 'Case', 'cyber_nickname' => 'case_'.uniqid(), 'password' => bcrypt('x')]);
        $team = Team::create(['name' => 'Neon Runners', 'tag' => 'RUN'.uniqid(), 'leader_id' => $user->id, 'motto' => 'Ghost in.']);
        CrewMember::create(['user_id' => $user->id, 'team_id' => $team->id, 'role' => 'hacker', 'joined_at' => now(), 'skills' => ['Coding', 'Encryption']]);

        return $user;
    }

    public function test_dashboard_renders_hud_for_operative(): void
    {
        $user = $this->operativeWithCrew();

        $resp = $this->withSession(['cyber_user_id' => $user->id])->get('/dashboard');

        $resp->assertOk();
        $resp->assertSee('CORE MODULES', false);
        $resp->assertSee('SQUAD PROFILE', false);
        $resp->assertSee('BETA', false);           // hacker access level
        $resp->assertSee('Encryption', false);      // skill chip
    }

    public function test_dashboard_shows_live_global_nav(): void
    {
        $user = $this->operativeWithCrew();

        $resp = $this->withSession(['cyber_user_id' => $user->id])->get('/dashboard');

        // Authenticated → full nav with module links + user chip
        $resp->assertSee('cx-nav__link', false);
        $resp->assertSee('IDEA FORGE', false);
        $resp->assertSee('cx-chip', false);
    }

    public function test_operative_without_crew_is_sent_to_team_assign(): void
    {
        $user = CyberUser::create(['real_name' => 'New', 'cyber_nickname' => 'new_'.uniqid(), 'password' => bcrypt('x')]);

        $this->withSession(['cyber_user_id' => $user->id])
            ->get('/dashboard')
            ->assertRedirect(route('team.assign'));
    }
}
