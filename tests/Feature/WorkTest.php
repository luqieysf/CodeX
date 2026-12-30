<?php

namespace Tests\Feature;

use App\Events\TeamChanged;
use App\Models\Activity;
use App\Models\Mission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkTest extends TestCase
{
    public function test_a_member_can_add_and_change_a_mission(): void
    {
        [$team, $leader, $member] = $this->team();
        $this->actingAs($member)->post('/missions', $this->missionForm(['assignee_id' => $leader->id, 'due_at' => '2030-05-01T17:00']))->assertRedirect('/missions');
        $mission = $team->missions()->sole();
        $this->assertSame([$member->id, $leader->id, '2030-05-01 17:00'], [$mission->user_id, $mission->assignee_id, $mission->due_at->format('Y-m-d H:i')]);
        $this->put("/missions/{$mission->id}", $this->missionForm(['title' => 'Write a better plan']));
        $this->assertSame('Write a better plan', $mission->fresh()->title);
    }

    public function test_moving_a_mission_tells_the_team_and_refuses_made_up_columns(): void
    {
        [$team, $leader] = $this->team();
        $mission = $this->mission($team, ['title' => 'Plan']);
        Event::fake([TeamChanged::class]);
        $this->actingAs($leader)->patchJson("/missions/{$mission->id}/status", ['status' => 'banana'])->assertUnprocessable();
        $this->patchJson("/missions/{$mission->id}/status", ['status' => 'done'])->assertOk();
        $this->assertNotNull($mission->fresh()->completed_at);
        Event::assertDispatchedTimes(TeamChanged::class, 1);
        Event::assertDispatched(fn (TeamChanged $event) => $event->teamId === $team->id && $event->part === 'missions');
        $this->assertSame('moved “Plan” to Done', Activity::sole()->message);
        $this->patchJson("/missions/{$mission->id}/status", ['status' => 'todo']);
        $this->assertNull($mission->fresh()->completed_at);
    }

    public function test_work_is_saved_even_when_the_live_server_is_down(): void
    {
        config(['broadcasting.default' => 'reverb', 'broadcasting.connections.reverb.key' => 'k', 'broadcasting.connections.reverb.secret' => 's', 'broadcasting.connections.reverb.app_id' => 'a',
            'broadcasting.connections.reverb.options' => ['host' => '127.0.0.1', 'port' => 1, 'scheme' => 'http', 'useTLS' => false]]);
        [$team, $leader] = $this->team();
        $this->actingAs($leader)->post('/missions', $this->missionForm())->assertRedirect('/missions');
        $this->assertSame(1, $team->missions()->count());
    }

    public function test_only_the_maker_or_the_leader_can_delete_a_mission(): void
    {
        [$team, $leader, $member] = $this->team();
        $mission = $this->mission($team, ['user_id' => $leader->id]);
        $this->actingAs($member)->deleteJson("/missions/{$mission->id}")->assertForbidden();
        $this->actingAs($leader)->delete("/missions/{$mission->id}")->assertRedirect('/missions');
        $this->assertModelMissing($mission);
    }

    public function test_filters_find_the_right_missions(): void
    {
        [$team, $leader, $member] = $this->team();
        $this->mission($team, ['title' => 'Alpha', 'assignee_id' => $member->id, 'priority' => 'high']);
        $this->mission($team, ['title' => 'Beta', 'details' => '100% cotton', 'due_at' => now()->subDay()]);
        $this->mission($team, ['title' => 'Gamma', 'status' => 'done', 'due_at' => now()->subDay()]);
        $this->actingAs($leader);
        $sees = function (string $query, array $titles) {
            $page = $this->get('/missions?'.$query)->assertOk();
            foreach (['Alpha', 'Beta', 'Gamma'] as $title) {
                in_array($title, $titles, true) ? $page->assertSee($title) : $page->assertDontSee($title);
            }
        };
        $sees('', ['Alpha', 'Beta', 'Gamma']);
        $sees('q=alp', ['Alpha']);
        $sees('q=100%25', ['Beta']);
        $sees('q=100_', []);
        $this->assertSame(['Beta'], array_column($this->getJson('/search?q=eta')->json(), 'label'));
        $sees('person='.$member->id, ['Alpha']);
        $sees('person=nobody&late=1', ['Beta']);
        $sees('priority=high', ['Alpha']);
    }

    public function test_steps_and_comments(): void
    {
        [$team, $leader, $member] = $this->team();
        $mission = $this->mission($team);
        $this->actingAs($member)->post("/missions/{$mission->id}/steps", ['text' => 'First']);
        $step = $mission->steps()->sole();
        $this->patch("/missions/{$mission->id}/steps/{$step->id}", ['done' => 1]);
        $this->assertTrue($step->fresh()->done);
        $this->patch("/missions/{$mission->id}/steps/{$step->id}");
        $this->assertFalse($step->fresh()->done);
        $this->post("/missions/{$mission->id}/comments", ['body' => '<script>alert(1)</script>']);
        $this->get("/missions/{$mission->id}")->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)', false);

        $comment = $mission->comments()->create(['team_id' => $team->id, 'user_id' => $leader->id, 'body' => 'x']);
        $this->deleteJson("/comments/{$comment->id}")->assertForbidden();
    }

    public function test_one_person_has_one_vote_on_every_device(): void
    {
        [$team, , $member] = $this->team();
        $this->actingAs($member)->post('/ideas', ['title' => 'Pizza', 'description' => 'Everyone likes it']);
        $idea = $team->currentRound()->ideas()->sole();
        $this->postJson("/ideas/{$idea->id}/vote", ['vote' => 1])->assertExactJson(['votes' => 1, 'voted' => true]);
        $this->actingAs($member)->postJson("/ideas/{$idea->id}/vote", ['vote' => 1])->assertExactJson(['votes' => 1, 'voted' => true]);
        $this->postJson("/ideas/{$idea->id}/vote", ['vote' => 0])->assertExactJson(['votes' => 0, 'voted' => false]);
    }

    public function test_ending_a_vote_finds_the_winner_and_makes_it_a_mission(): void
    {
        [$team, $leader, $member] = $this->team();
        $round = $team->currentRound();
        [$a, $b] = collect(['Pizza', 'Satay'])->map(fn ($title) => $round->ideas()->create(['team_id' => $team->id, 'user_id' => $member->id, 'title' => $title, 'description' => 'Good']))->all();
        $a->voters()->attach([$leader->id, $member->id]);
        $b->voters()->attach($member->id);

        $this->actingAs($leader)->postJson("/ideas/{$a->id}/mission")->assertUnprocessable();
        $this->patch("/rounds/{$round->id}", ['close' => 1]);
        $this->assertSame(['Pizza'], $round->fresh()->winners()->pluck('title')->all());
        $this->postJson("/ideas/{$b->id}/vote", ['vote' => 1])->assertUnprocessable();
        $this->postJson("/ideas/{$b->id}/mission")->assertUnprocessable();
        $this->post("/ideas/{$a->id}/mission");
        $this->post("/ideas/{$a->id}/mission");
        $this->assertSame(['Pizza'], $team->missions()->pluck('title')->all());

        $this->patch("/rounds/{$round->id}", ['close' => 0]);
        $a->voters()->detach($member->id);
        $this->patch("/rounds/{$round->id}", ['close' => 1]);
        $this->assertCount(2, $round->fresh()->winners());

        $this->post('/rounds', ['question' => 'When?']);
        $this->get('/ideas')->assertSee('When?')->assertSee('Past votes');
        $this->get("/ideas?round={$round->id}")->assertSee('Pizza');
    }

    public function test_an_idea_cannot_change_after_others_voted(): void
    {
        [$team, $leader, $member] = $this->team();
        $idea = $team->currentRound()->ideas()->create(['team_id' => $team->id, 'user_id' => $member->id, 'title' => 'Pizza', 'description' => 'Good']);
        $new = ['title' => 'Homework', 'description' => 'Ha'];
        $this->actingAs($leader)->putJson("/ideas/{$idea->id}", $new)->assertForbidden();
        $idea->voters()->attach($leader->id);
        $this->actingAs($member)->putJson("/ideas/{$idea->id}", $new)->assertUnprocessable();
        $this->assertSame('Pizza', $idea->fresh()->title);
    }

    public function test_files_keep_every_version(): void
    {
        Storage::fake('local');
        [$team, $leader, $member] = $this->team();
        $this->actingAs($leader)->post('/files', ['file' => UploadedFile::fake()->createWithContent('plan.txt', 'one')]);
        $file = $team->files()->sole();
        $this->assertSame('plan', $file->name);
        $this->actingAs($member)->post("/files/{$file->id}/versions", ['file' => UploadedFile::fake()->createWithContent('plan2.txt', 'two')]);
        $this->assertSame('one', $this->get("/files/{$file->id}/versions/1")->assertOk()->streamedContent());
        $this->assertSame('two', $this->get("/files/{$file->id}/versions/2")->assertDownload('plan2.txt')->streamedContent());
        $this->get("/files/{$file->id}/versions/3")->assertNotFound();

        $this->deleteJson("/files/{$file->id}")->assertForbidden();
        $this->actingAs($leader)->delete("/files/{$file->id}");
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_an_uploaded_program_is_never_run_or_shown(): void
    {
        Storage::fake('local');
        [$team, $leader] = $this->team();
        $this->actingAs($leader);
        foreach (['evil.php' => '<?php echo 6*7;', 'page.html' => '<script>alert(1)</script>', 'picture.svg' => '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'] as $name => $content) {
            $this->post('/files', ['file' => UploadedFile::fake()->createWithContent($name, $content)]);
            $file = $team->files()->latest('id')->first();
            $this->assertMatchesRegularExpression('#^files/\d+/[0-9a-f]{40}$#', $file->latestVersion->path);
            $this->get("/files/{$file->id}/versions/1/preview")->assertNotFound();
            $download = $this->get("/files/{$file->id}/versions/1")->assertDownload($name);
            $this->assertSame('application/octet-stream', $download->headers->get('Content-Type'));
            $this->assertSame($content, $download->streamedContent());
        }
    }

    public function test_a_file_that_is_too_big_is_refused(): void
    {
        Storage::fake('local');
        [$team, $leader] = $this->team();
        $this->actingAs($leader)->post('/files', ['file' => UploadedFile::fake()->create('film.mp4', 20481)])->assertSessionHasErrors('file');
        $this->assertSame(0, $team->files()->count());
    }

    public function test_due_dates_read_naturally(): void
    {
        $this->travelTo('2030-05-01 09:00');
        $label = fn ($due, $status = 'todo') => (new Mission(['due_at' => $due, 'status' => $status]))->dueLabel();
        $this->assertSame('Today, 5:00 pm', $label('2030-05-01 17:00'));
        $this->assertSame('Tomorrow, 5:00 pm', $label('2030-05-02 17:00'));
        $this->assertSame('Late by 2 days', $label('2030-04-29 09:00'));
        $this->assertSame('Mon 29 Apr', $label('2030-04-29 09:00', 'done'));
        $this->assertNull($label(null));
    }
}
