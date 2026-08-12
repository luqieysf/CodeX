<?php

namespace Tests\Feature\Auth;

use App\Models\CyberUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProtectedRoutesTest extends TestCase
{
    use RefreshDatabase;

    /** Operative-only routes that must be gated by cyber.auth. */
    private function operativeUrls(): array
    {
        return ['/team-assign', '/dashboard', '/idea-forge', '/ops-board', '/datavault', '/mini-game'];
    }

    public function test_guest_is_redirected_from_operative_routes(): void
    {
        foreach ($this->operativeUrls() as $url) {
            $this->get($url)->assertRedirect(route('home'));
        }
    }

    public function test_authenticated_operative_is_not_gated(): void
    {
        $user = CyberUser::create([
            'real_name' => 'Operative',
            'cyber_nickname' => 'op_'.uniqid(),
            'password' => bcrypt('secret'),
        ]);

        foreach ($this->operativeUrls() as $url) {
            $resp = $this->withSession(['cyber_user_id' => $user->id])->get($url);
            // Passing the gate means NOT being bounced to the auth screen.
            $this->assertNotSame(route('home'), $resp->headers->get('Location'), "unexpectedly gated at {$url}");
        }
    }

    public function test_public_routes_stay_open(): void
    {
        $this->get('/')->assertOk();
        $this->get('/styleguide')->assertOk();
    }
}
