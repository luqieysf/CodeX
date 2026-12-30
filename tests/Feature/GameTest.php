<?php

namespace Tests\Feature;

use App\Models\DrawGame;
use App\Models\User;
use Tests\TestCase;

class GameTest extends TestCase
{
    public function test_scores_are_saved_for_both_players_and_ranked_by_best(): void
    {
        [$team, $leader, $member] = $this->team();
        $this->actingAs($leader);
        $save = fn ($mine, $theirs) => $this->postJson('/games/score', ['game' => 'code', 'scores' => [['player' => $leader->id, 'score' => $mine], ['player' => $member->id, 'score' => $theirs]]]);
        $save(3, 9)->assertOk();
        $save(10, 2)->assertOk();
        $this->assertSame([[$leader->id, 10], [$member->id, 9]], $team->leaderboard('code')->map(fn ($row) => [$row->user_id, (int) $row->best])->all());
    }

    public function test_impossible_scores_are_refused(): void
    {
        [, $leader, $member] = $this->team();
        [, $rival] = $this->team();
        $this->actingAs($leader);
        $try = fn ($game, $player, $score) => $this->postJson('/games/score', ['game' => $game, 'scores' => [['player' => $player, 'score' => $score]]])->assertUnprocessable();
        $try('memory', $leader->id, 101);
        $try('code', $leader->id, 11);
        $try('draw', $leader->id, 5);
        $try('memory', $rival->id, 5);
        $try('memory', $member->id, 5);
        $this->assertDatabaseCount('game_scores', 0);
    }

    /** @return array{DrawGame, User, User} the game, who draws and who guesses */
    private function started(): array
    {
        [$team, $leader, $member] = $this->team();
        $this->actingAs($leader)->post('/games/draw');
        $game = $team->drawGames()->sole();
        $this->get("/games/draw/{$game->id}")->assertOk();
        $this->postJson("/games/draw/{$game->id}/start")->assertUnprocessable();
        $this->actingAs($member)->post('/games/draw')->assertRedirect("/games/draw/{$game->id}");
        $this->get("/games/draw/{$game->id}");
        $this->postJson("/games/draw/{$game->id}/start")->assertOk();
        $drawer = $game->fresh()->drawerId();

        return [$game, $drawer === $leader->id ? $leader : $member, $drawer === $leader->id ? $member : $leader];
    }

    public function test_only_the_drawer_gets_the_word(): void
    {
        [$game, $drawer, $guesser] = $this->started();
        $word = $game->fresh()->word;
        $this->actingAs($drawer)->getJson("/games/draw/{$game->id}/state")->assertJson(['word' => $word, 'knows' => true]);
        $hidden = $this->actingAs($guesser)->getJson("/games/draw/{$game->id}/state")->assertJson(['knows' => false]);
        $this->assertStringNotContainsString($word, $hidden->getContent());
        $this->assertStringNotContainsString($word, $this->get("/games/draw/{$game->id}")->getContent());
    }

    public function test_a_full_drawing_game(): void
    {
        $this->freezeTime();
        [$game, $drawer, $guesser] = $this->started();
        $url = "/games/draw/{$game->id}";
        $word = $game->fresh()->word;
        $this->actingAs($drawer)->postJson("$url/guess", ['guess' => $word])->assertJson(['result' => 'ignored']);
        $this->actingAs($guesser)->postJson("$url/guess", ['guess' => 'zzz'])->assertJson(['result' => 'wrong']);
        $this->postJson("$url/guess", ['guess' => ' '.strtoupper($word).'! '])->assertJson(['result' => 'right']);
        $this->assertSame([100, 25], [$game->fresh()->scores[$guesser->id], $game->fresh()->scores[$drawer->id]]);
        $this->assertSame('reveal', $game->fresh()->status);
        $this->postJson("$url/guess", ['guess' => $word])->assertJson(['result' => 'ignored']);

        // Both players' pages ask at the same moment, but the game moves on once.
        $this->travel(DrawGame::PAUSE + 1)->seconds();
        $this->getJson("$url/state")->assertJson(['status' => 'drawing', 'turn' => 1, 'drawer' => $guesser->id]);
        $this->actingAs($drawer)->getJson("$url/state")->assertJson(['turn' => 1]);
        $this->assertNotSame($word, $game->fresh()->word);

        foreach (range(1, 3) as $turn) {
            $this->travel(DrawGame::SECONDS + 1)->seconds();
            $this->getJson("$url/state")->assertJson(['status' => 'reveal', 'turn' => $turn]);
            $this->travel(DrawGame::PAUSE + 1)->seconds();
            $this->getJson("$url/state");
        }
        $this->assertSame('finished', $game->fresh()->status);
        $this->assertDatabaseHas('game_scores', ['game' => 'draw', 'user_id' => $guesser->id, 'score' => 100]);
        $this->assertDatabaseCount('game_scores', 2);
        $this->getJson("$url/state")->assertJson(['status' => 'finished', 'word' => null]);
    }

    public function test_people_who_come_late_can_only_watch(): void
    {
        [$game] = $this->started();
        $late = User::factory()->in($game->team)->create();
        $this->actingAs($late)->get("/games/draw/{$game->id}")->assertOk();
        $this->getJson("/games/draw/{$game->id}/state")->assertJson(['playing' => false, 'knows' => false]);
        $this->postJson("/games/draw/{$game->id}/guess", ['guess' => $game->fresh()->word])->assertJson(['result' => 'ignored']);
    }
}
