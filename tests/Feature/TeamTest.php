<?php

namespace Tests\Feature;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamTest extends TestCase
{
    public function test_someone_can_start_a_team_and_leads_it(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/missions')->assertRedirect('/join');
        $this->post('/teams', ['name' => 'Night Shift', 'tag' => 'nite'])->assertRedirect('/team');
        $this->assertTrue($user->fresh()->leads());
        $this->assertSame('NITE', Team::sole()->tag);
    }

    public function test_an_invite_code_lets_someone_in_and_a_wrong_one_does_not(): void
    {
        [$team] = $this->team();
        $user = User::factory()->create();
        $this->actingAs($user)->post('/join/code', ['code' => 'WRONG'])->assertSessionHasErrors('code');
        $this->post('/join/code', ['code' => strtolower($team->invite_code)])->assertRedirect('/');
        $this->assertSame($team->id, $user->fresh()->team_id);
    }

    public function test_invite_codes_cannot_be_guessed_quickly(): void
    {
        [$team] = $this->team();
        $user = User::factory()->create();
        $this->actingAs($user);
        foreach (range(1, 5) as $try) {
            $this->post('/join/code', ['code' => 'WRONG'.$try]);
        }
        $this->post('/join/code', ['code' => $team->invite_code]);
        $this->assertNull($user->fresh()->team_id);
    }

    public function test_asking_to_join_needs_a_yes_from_the_leader(): void
    {
        [$team, $leader, $member] = $this->team();
        $user = User::factory()->create();
        $this->actingAs($user)->post("/join/{$team->id}");
        $this->assertNull($user->fresh()->team_id);
        $request = $team->joinRequests()->sole();

        $this->actingAs($member)->post("/team/requests/{$request->id}", ['accept' => 1])->assertSessionHas('error');
        $this->assertNull($user->fresh()->team_id);
        $this->actingAs($leader)->post("/team/requests/{$request->id}", ['accept' => 1]);
        $this->assertSame($team->id, $user->fresh()->team_id);
    }

    public function test_the_leader_can_say_no(): void
    {
        [$team, $leader] = $this->team();
        $user = User::factory()->create();
        $request = $team->joinRequests()->create(['user_id' => $user->id]);
        $this->actingAs($leader)->post("/team/requests/{$request->id}", ['accept' => 0]);
        $this->assertNull($user->fresh()->team_id);
        $this->assertModelMissing($request);
    }

    public function test_members_cannot_use_the_leaders_tools(): void
    {
        [$team, $leader, $member] = $this->team();
        $code = $team->invite_code;
        $this->actingAs($member);
        $this->putJson('/team', ['name' => 'Mine now'])->assertForbidden();
        $this->postJson('/team/code')->assertForbidden();
        $this->postJson('/team/leader', ['member' => $member->id])->assertForbidden();
        $this->deleteJson("/team/members/{$leader->id}")->assertForbidden();
        $this->postJson('/rounds', ['question' => 'Mine?'])->assertForbidden();
        $this->patchJson('/rounds/'.$team->currentRound()->id, ['close' => 1])->assertForbidden();
        $this->assertSame([$leader->id, $code], [$team->fresh()->leader_id, $team->fresh()->invite_code]);
    }

    public function test_a_removed_member_loses_access_at_once_and_their_missions_stay(): void
    {
        [$team, $leader, $member] = $this->team();
        $mission = $this->mission($team, ['assignee_id' => $member->id]);
        $this->actingAs($leader)->delete("/team/members/{$member->id}");
        $this->assertNull($mission->fresh()->assignee_id);
        $this->actingAs($member)->get('/missions')->assertRedirect('/join');
    }

    public function test_a_leader_hands_over_before_leaving(): void
    {
        [$team, $leader, $member] = $this->team();
        $this->actingAs($leader)->post('/team/leave')->assertSessionHas('error');
        $this->post('/team/leader', ['member' => $member->id]);
        $this->actingAs($leader)->post('/team/leave')->assertRedirect('/join');
        $this->assertTrue($member->fresh()->leads());
        $this->assertNull($leader->fresh()->team_id);
    }

    public function test_the_last_person_out_closes_the_team_and_its_files(): void
    {
        Storage::fake('local');
        [$team, $leader, $member] = $this->team();
        $this->actingAs($member)->post('/team/leave');
        $file = $team->files()->create(['user_id' => $leader->id, 'name' => 'Old']);
        $path = $file->addVersion(UploadedFile::fake()->create('a.txt', 1), $leader)->path;
        $this->mission($team);
        $this->actingAs($leader)->post('/team/leave');
        $this->assertDatabaseCount('teams', 0);
        $this->assertDatabaseCount('missions', 0);
        Storage::disk('local')->assertMissing($path);
    }
}
