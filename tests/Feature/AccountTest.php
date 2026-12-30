<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Tests\TestCase;

class AccountTest extends TestCase
{
    private array $form = ['name' => 'Siti', 'handle' => 's', 'specialty' => 'designer', 'password' => 'long enough', 'password_confirmation' => 'long enough'];

    public function test_someone_can_make_an_account_with_a_one_letter_username(): void
    {
        $this->post('/register', $this->form)->assertRedirect('/join');
        $this->assertAuthenticated();
        $this->assertNotSame('long enough', User::first()->password);
    }

    public function test_a_username_can_only_be_used_once(): void
    {
        User::factory()->create(['handle' => 's']);
        $this->post('/register', $this->form)->assertSessionHasErrors('handle');
        $this->assertGuest();
    }

    public function test_someone_can_log_in_and_out(): void
    {
        User::factory()->create(['handle' => 'siti']);
        $this->post('/login', ['handle' => 'siti', 'password' => 'wrong'])->assertSessionHasErrors('handle');
        $this->assertGuest();
        $this->post('/login', ['handle' => 'siti', 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/logout');
        $this->assertGuest();
    }

    public function test_guessing_passwords_is_stopped_after_five_tries(): void
    {
        User::factory()->create(['handle' => 'siti']);
        foreach (range(1, 5) as $try) {
            $this->post('/login', ['handle' => 'siti', 'password' => 'wrong'.$try]);
        }
        $this->post('/login', ['handle' => 'siti', 'password' => 'password'])->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_changing_a_password_needs_the_old_one(): void
    {
        $user = User::factory()->create();
        $new = ['password' => 'brand new one', 'password_confirmation' => 'brand new one'];
        $this->actingAs($user)->put('/account/password', $new + ['current_password' => 'nope'])->assertSessionHasErrors('current_password');
        $this->put('/account/password', $new + ['current_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertTrue(password_verify('brand new one', $user->fresh()->password));
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        foreach (['/', '/missions', '/ideas', '/files', '/games', '/team', '/account', '/join', '/search?q=plan'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }
    }

    public function test_the_demo_way_in_only_exists_when_it_is_turned_on(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->post('/demo/aina')->assertNotFound();
        config(['codex.demo' => true]);
        $this->post('/demo/zara')->assertNotFound();
        $this->post('/demo/aina')->assertRedirect('/');
        $this->assertSame('aina', auth()->user()->handle);
    }

    public function test_every_page_opens_with_the_demo_team(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);
        $aina = User::where('handle', 'aina')->sole();
        $this->actingAs($aina);
        $mission = $aina->team->missions()->first();
        $file = $aina->team->files()->first();
        foreach (['/', '/missions', "/missions/{$mission->id}", '/ideas', '/ideas?round='.$aina->team->rounds()->first()->id, '/files', "/files/{$file->id}", '/games', '/games/memory', '/games/code', '/team', '/account'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('Secret robot plan');
        }
    }
}
