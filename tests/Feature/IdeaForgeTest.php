<?php

namespace Tests\Feature;

use App\Models\CyberUser;
use App\Models\Idea;
use App\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdeaForgeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $user = CyberUser::create(['real_name' => 'Op', 'cyber_nickname' => 'op_'.uniqid(), 'password' => bcrypt('x')]);
        $this->actingSession = ['cyber_user_id' => $user->id];
    }

    /** @var array */
    protected $actingSession;

    public function test_page_renders_for_operative(): void
    {
        $this->withSession($this->actingSession)->get(route('idea-forge.index'))
            ->assertOk()
            ->assertSee('IDEA FORGE', false);
    }

    public function test_submit_creates_idea(): void
    {
        $this->withSession($this->actingSession)
            ->from(route('idea-forge.index'))
            ->post(route('idea-forge.submit'), [
                'title' => 'Neon Uplink',
                'description' => 'A resilient mesh relay for the crew.',
                'user_name' => 'op',
            ])
            ->assertRedirect(route('idea-forge.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('ideas', ['title' => 'Neon Uplink', 'votes' => 0]);
    }

    public function test_vote_toggles_and_persists(): void
    {
        $ws = Workspace::create(['name' => 'W', 'slug' => 'w', 'voting_active' => true]);
        $idea = Idea::create(['workspace_id' => $ws->id, 'user_name' => 'x', 'title' => 'Idea', 'description' => 'desc here', 'votes' => 0]);

        $first = $this->withSession($this->actingSession)->post(route('idea-forge.vote', $idea->id));
        $first->assertOk()->assertJson(['votes' => 1, 'hasVoted' => true]);

        // second click withdraws the vote (session-tracked)
        $second = $this->post(route('idea-forge.vote', $idea->id));
        $second->assertOk()->assertJson(['votes' => 0, 'hasVoted' => false]);
    }

    public function test_end_voting_marks_single_winner(): void
    {
        $ws = Workspace::create(['name' => 'W', 'slug' => 'w', 'voting_active' => true]);
        $win = Idea::create(['workspace_id' => $ws->id, 'user_name' => 'a', 'title' => 'Top', 'description' => 'best idea ever', 'votes' => 5]);
        Idea::create(['workspace_id' => $ws->id, 'user_name' => 'b', 'title' => 'Second', 'description' => 'runner up idea', 'votes' => 2]);

        $this->withSession($this->actingSession)
            ->from(route('idea-forge.index'))
            ->post(route('idea-forge.end-voting'))
            ->assertRedirect(route('idea-forge.index'));

        $this->assertDatabaseHas('ideas', ['id' => $win->id, 'is_winner' => true]);
        $this->assertDatabaseHas('workspaces', ['id' => $ws->id, 'voting_active' => false]);
    }
}
