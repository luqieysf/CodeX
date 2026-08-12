<?php

namespace Tests\Feature\Auth;

use App\Models\CyberUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EnsureCyberAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Route::middleware(['web', 'cyber.auth'])->get('/__protected', fn () => 'ok');
    }

    public function test_guest_is_redirected_to_home(): void
    {
        $this->get('/__protected')->assertRedirect(route('home'));
    }

    public function test_stale_session_id_is_redirected(): void
    {
        $this->withSession(['cyber_user_id' => 999999])
            ->get('/__protected')
            ->assertRedirect(route('home'));
    }

    public function test_authenticated_operative_passes(): void
    {
        $user = CyberUser::create([
            'real_name' => 'Ada',
            'cyber_nickname' => 'ada_'.uniqid(),
            'password' => bcrypt('secret'),
        ]);

        $this->withSession(['cyber_user_id' => $user->id])
            ->get('/__protected')
            ->assertOk()
            ->assertSee('ok');
    }
}
