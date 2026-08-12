<?php

namespace Tests\Feature\Auth;

use App\Models\CyberUser;
use App\Models\CrewMember;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_hashes_passkey_and_authenticates(): void
    {
        $resp = $this->post('/register', [
            'real_name' => 'Neo',
            'cyber_nickname' => 'neo',
            'password' => 'matrix99',
            'password_confirmation' => 'matrix99',
        ]);

        $resp->assertRedirect(route('team.assign'));

        $user = CyberUser::where('cyber_nickname', 'neo')->first();
        $this->assertNotNull($user);
        $this->assertNotSame('matrix99', $user->password, 'passkey must be hashed');
        $this->assertTrue(Hash::check('matrix99', $user->password));
        $resp->assertSessionHas('cyber_user_id', $user->id);
    }

    public function test_register_rejects_duplicate_handle(): void
    {
        CyberUser::create(['real_name' => 'X', 'cyber_nickname' => 'dup', 'password' => bcrypt('a')]);

        $resp = $this->from(route('home'))->post('/register', [
            'real_name' => 'Y',
            'cyber_nickname' => 'dup',
            'password' => 'abcdef',
            'password_confirmation' => 'abcdef',
        ]);

        $resp->assertRedirect(route('home'));
        $resp->assertSessionHasErrors(['cyber_nickname'], null, 'register');
    }

    public function test_register_requires_confirmed_min_length_passkey(): void
    {
        $short = $this->from(route('home'))->post('/register', [
            'real_name' => 'A', 'cyber_nickname' => 'shorty',
            'password' => '123', 'password_confirmation' => '123',
        ]);
        $short->assertSessionHasErrors(['password'], null, 'register');

        $mismatch = $this->from(route('home'))->post('/register', [
            'real_name' => 'B', 'cyber_nickname' => 'mismatch',
            'password' => 'abcdef', 'password_confirmation' => 'zzzzzz',
        ]);
        $mismatch->assertSessionHasErrors(['password'], null, 'register');
    }

    public function test_login_succeeds_with_correct_passkey(): void
    {
        $user = CyberUser::create([
            'real_name' => 'Trinity', 'cyber_nickname' => 'trinity',
            'password' => Hash::make('redpill1'),
        ]);

        $resp = $this->post('/login', ['cyber_nickname' => 'trinity', 'password' => 'redpill1']);

        $resp->assertRedirect(route('team.assign')); // no crew yet
        $resp->assertSessionHas('cyber_user_id', $user->id);
    }

    public function test_login_with_crew_redirects_to_dashboard(): void
    {
        $user = CyberUser::create(['real_name' => 'Cap', 'cyber_nickname' => 'cap', 'password' => Hash::make('anchor42')]);
        $team = Team::create(['name' => 'Runners', 'tag' => 'RUN', 'leader_id' => $user->id]);
        CrewMember::create(['user_id' => $user->id, 'team_id' => $team->id, 'role' => 'leader', 'joined_at' => now(), 'skills' => ['Command']]);

        $resp = $this->post('/login', ['cyber_nickname' => 'cap', 'password' => 'anchor42']);

        $resp->assertRedirect(route('dashboard'));
        $resp->assertSessionHas('cyber_user_id', $user->id);
    }

    public function test_login_fails_with_wrong_passkey(): void
    {
        CyberUser::create(['real_name' => 'Trinity', 'cyber_nickname' => 'trinity', 'password' => Hash::make('redpill1')]);

        $resp = $this->from(route('home'))->post('/login', ['cyber_nickname' => 'trinity', 'password' => 'wrong']);

        $resp->assertRedirect(route('home'));
        $resp->assertSessionHasErrors(['cyber_nickname'], null, 'login');
        $this->assertNull(session('cyber_user_id'));
    }

    public function test_login_fails_with_unknown_handle(): void
    {
        $resp = $this->from(route('home'))->post('/login', ['cyber_nickname' => 'ghost', 'password' => 'whatever']);

        $resp->assertRedirect(route('home'));
        $resp->assertSessionHasErrors(['cyber_nickname'], null, 'login');
    }

    public function test_legacy_user_can_login_with_nickname_as_passkey(): void
    {
        // Simulates the migration backfill: password = Hash::make(cyber_nickname)
        $user = CyberUser::create([
            'real_name' => 'Old Timer', 'cyber_nickname' => 'oldtimer',
            'password' => Hash::make('oldtimer'),
        ]);

        $resp = $this->post('/login', ['cyber_nickname' => 'oldtimer', 'password' => 'oldtimer']);

        $resp->assertRedirect(route('team.assign'));
        $resp->assertSessionHas('cyber_user_id', $user->id);
    }
}
