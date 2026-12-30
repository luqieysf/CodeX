<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Someone from another team tries to reach everything. */
class PrivacyTest extends TestCase
{
    public function test_another_team_cannot_see_or_change_anything(): void
    {
        Storage::fake('local');
        [$team, $leader] = $this->team();
        [, $rival] = $this->team();

        $mission = $this->mission($team, ['title' => 'Private mission', 'user_id' => $leader->id]);
        $step = $mission->steps()->create(['text' => 'Step']);
        $idea = $team->currentRound()->ideas()->create(['team_id' => $team->id, 'user_id' => $leader->id, 'title' => 'Private idea', 'description' => 'x']);
        $file = $team->files()->create(['user_id' => $leader->id, 'name' => 'Private file']);
        $file->addVersion(UploadedFile::fake()->createWithContent('a.png', file_get_contents(database_path('seeders/poster-1.png'))), $leader);
        $comment = $mission->comments()->create(['team_id' => $team->id, 'user_id' => $leader->id, 'body' => 'hi']);
        $game = $team->drawGames()->create(['scores' => [], 'used_words' => [], 'guessed' => []]);
        $round = $team->currentRound();

        $this->actingAs($rival);
        foreach (['/', '/missions', '/ideas', '/files', '/team', '/games'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('Private');
        }
        $this->getJson('/search?q=Private')->assertExactJson([]);

        foreach ([
            ['get', "/missions/{$mission->id}"], ['put', "/missions/{$mission->id}"], ['patch', "/missions/{$mission->id}/status"], ['delete', "/missions/{$mission->id}"],
            ['post', "/missions/{$mission->id}/steps"], ['patch', "/missions/{$mission->id}/steps/{$step->id}"], ['delete', "/missions/{$mission->id}/steps/{$step->id}"],
            ['post', "/missions/{$mission->id}/comments"], ['delete', "/comments/{$comment->id}"],
            ['put', "/ideas/{$idea->id}"], ['delete', "/ideas/{$idea->id}"], ['post', "/ideas/{$idea->id}/vote"], ['post', "/ideas/{$idea->id}/mission"],
            ['get', "/ideas?round={$round->id}"], ['patch', "/rounds/{$round->id}"],
            ['get', "/files/{$file->id}"], ['get', "/files/{$file->id}/versions/1"], ['get', "/files/{$file->id}/versions/1/preview"], ['post', "/files/{$file->id}/versions"],
            ['post', "/files/{$file->id}/comments"], ['delete', "/files/{$file->id}"],
            ['get', "/games/draw/{$game->id}"], ['get', "/games/draw/{$game->id}/state"], ['post', "/games/draw/{$game->id}/start"], ['post', "/games/draw/{$game->id}/guess"],
            ['delete', "/team/members/{$leader->id}"],
        ] as [$method, $url]) {
            $this->json($method, $url, ['status' => 'done', 'title' => 'Taken over'])->assertNotFound();
        }
        $this->assertSame('Private mission', $mission->fresh()->title);
        $this->assertDatabaseCount('idea_votes', 0);
    }

    public function test_a_step_must_belong_to_the_mission_in_the_address(): void
    {
        [$team, $leader] = $this->team();
        [$other] = $this->team();
        $theirs = $this->mission($other)->steps()->create(['text' => 'Theirs']);
        $this->actingAs($leader)->delete("/missions/{$this->mission($team)->id}/steps/{$theirs->id}")->assertNotFound();
        $this->assertModelExists($theirs);
    }

    public function test_a_mission_cannot_be_given_to_someone_outside_the_team(): void
    {
        [, $leader] = $this->team();
        [, $rival] = $this->team();
        $this->actingAs($leader)->post('/missions', $this->missionForm(['assignee_id' => $rival->id]))->assertSessionHasErrors('assignee_id');
    }

    public function test_only_members_can_listen_to_live_updates(): void
    {
        config(['broadcasting.default' => 'reverb', 'broadcasting.connections.reverb.key' => 'k', 'broadcasting.connections.reverb.secret' => 's', 'broadcasting.connections.reverb.app_id' => 'a']);
        require base_path('routes/channels.php');
        [$team, $leader] = $this->team();
        [, $rival] = $this->team();
        $ask = ['channel_name' => 'presence-team.'.$team->id, 'socket_id' => '1.1'];
        $this->actingAs($leader)->postJson('/broadcasting/auth', $ask)->assertOk();
        $this->actingAs($rival)->postJson('/broadcasting/auth', $ask)->assertForbidden();
        $this->actingAs(User::factory()->create())->postJson('/broadcasting/auth', $ask)->assertForbidden();
    }

    public function test_pages_only_allow_their_own_scripts(): void
    {
        [, $leader] = $this->team();
        $rules = $this->actingAs($leader)->get('/')->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $rules);
        $this->assertStringNotContainsString('unsafe', $rules);
    }
}
