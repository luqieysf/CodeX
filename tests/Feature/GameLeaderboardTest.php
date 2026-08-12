<?php

namespace Tests\Feature;

use App\Models\CyberUser;
use App\Models\GameScore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameLeaderboardTest extends TestCase
{
    use RefreshDatabase;

    protected array $session;
    protected string $handle;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handle = 'gamer_'.uniqid();
        $user = CyberUser::create(['real_name' => 'Player', 'cyber_nickname' => $this->handle, 'password' => bcrypt('x')]);
        $this->session = ['cyber_user_id' => $user->id];
    }

    public function test_hub_renders(): void
    {
        $this->withSession($this->session)->get(route('game.center'))
            ->assertOk()->assertSee('GAME CENTER', false);
    }

    public function test_store_score_returns_leaderboard(): void
    {
        $this->withSession($this->session)
            ->postJson(route('games.score'), ['game' => 'memory', 'score' => 7, 'meta' => ['p1' => 7, 'p2' => 3]])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonFragment(['handle' => $this->handle, 'score' => 7]);

        $this->assertDatabaseHas('game_scores', ['game' => 'memory', 'score' => 7]);
    }

    public function test_leaderboard_is_ranked_desc_on_the_hub(): void
    {
        GameScore::create(['game' => 'memory', 'cyber_user_id' => null, 'score' => 4, 'played_at' => now()]);
        GameScore::create(['game' => 'memory', 'cyber_user_id' => null, 'score' => 9, 'played_at' => now()]);

        $html = $this->withSession($this->session)->get(route('game.center'))->getContent();

        // top score (9) must appear before the lower score (4)
        $this->assertLessThan(strpos($html, '>4<'), strpos($html, '>9<'));
    }

    public function test_invalid_game_key_is_rejected(): void
    {
        $this->withSession($this->session)
            ->postJson(route('games.score'), ['game' => 'roulette', 'score' => 5])
            ->assertStatus(422);
    }
}
