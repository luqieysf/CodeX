<?php

namespace Tests\Feature;

use App\Models\CyberUser;
use App\Models\CrewMember;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurrentUserComposerTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_user_is_shared_with_views_when_logged_in(): void
    {
        $user = CyberUser::create([
            'real_name' => 'Neo',
            'cyber_nickname' => 'trinity_'.uniqid(),
        ]);

        session(['cyber_user_id' => $user->id]);

        $html = view('partials.user-chip')->render();

        $this->assertStringContainsString($user->cyber_nickname, $html);
    }

    public function test_access_level_is_computed_from_role(): void
    {
        $user = CyberUser::create(['real_name' => 'Ada', 'cyber_nickname' => 'hax_'.uniqid()]);
        $team = Team::create(['name' => 'Runners', 'tag' => 'RUN'.uniqid(), 'leader_id' => $user->id]);
        CrewMember::create([
            'user_id' => $user->id,
            'team_id' => $team->id,
            'role' => 'hacker',
            'joined_at' => now(),
            'skills' => ['Coding'],
        ]);

        session(['cyber_user_id' => $user->id]);

        $html = view('partials.user-chip')->render();

        // hacker => BETA clearance, role badge rendered
        $this->assertStringContainsString('BETA', $html);
        $this->assertStringContainsString('cx-badge--hacker', $html);
    }

    public function test_current_user_is_null_when_logged_out(): void
    {
        $html = view('partials.user-chip')->render();

        $this->assertStringContainsString('AUTHENTICATE', $html);
    }
}
