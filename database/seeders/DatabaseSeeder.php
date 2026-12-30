<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\JoinRequest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** A made-up team planning a school tech night. Runs only once, so a restart keeps what visitors did. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('handle', 'aina')->exists()) {
            return;
        }

        [$aina, $daniel, $mei, $haziq, $priya] = collect([
            ['Aina Sofea', 'aina', 'planner'], ['Daniel Wong', 'daniel', 'developer'], ['Mei Ling', 'mei', 'designer'],
            ['Haziq Rahman', 'haziq', 'organiser'], ['Priya Nair', 'priya', 'tester'],
        ])->map(fn ($person) => $this->person(...$person))->all();

        $team = Team::create(['name' => 'Neon Runners', 'tag' => 'RUN', 'motto' => 'Planning Campus Tech Night']);
        $team->forceFill(['leader_id' => $aina->id])->save();
        collect([$aina, $daniel, $mei, $haziq, $priya])->each->enter($team);

        // Another team, to show that its work stays its own.
        $zara = $this->person('Zara Idris', 'zara', 'planner');
        $other = Team::create(['name' => 'Byte Club', 'tag' => 'BYTE', 'motto' => 'Robots on a small budget']);
        $other->forceFill(['leader_id' => $zara->id])->save();
        $zara->enter($other);
        $other->missions()->create(['user_id' => $zara->id, 'title' => 'Secret robot plan']);
        JoinRequest::create(['user_id' => $this->person('Iman Yusri', 'iman', 'researcher')->id, 'team_id' => $team->id]);

        $missions = [
            ['Book the main hall', 'Ask for Friday evening, 5 to 11 pm. We need the stage and 200 chairs.', $haziq, 'high', 'done', -6, ['Call the office' => 1, 'Pay the deposit' => 1]],
            ['Build the sign-up page', 'Name, class and food choice. It must work on a phone.', $daniel, 'high', 'doing', 1, ['Make the form' => 1, 'Save sign-ups' => 1, 'Send a confirmation' => 0, 'Test on a phone' => 0]],
            ['Design the poster', 'Dark background with neon colours, like our app.', $mei, 'medium', 'doing', 2, ['Two sketches' => 1, 'Pick one together' => 1, 'Final version' => 0]],
            ['Find three speakers', 'One of them should be a former student.', $aina, 'high', 'todo', 4, ['Write the invitation' => 1, 'Send ten emails' => 0]],
            ['Order the food', 'Count vegetarian meals from the sign-up page.', null, 'medium', 'todo', 7, []],
            ['Test the sound system', null, $priya, 'low', 'todo', 9, []],
            ['Get the budget approved', 'Mr Lim needs the final list of costs.', $aina, 'high', 'todo', -1, ['List all costs' => 1, 'Meet Mr Lim' => 0]],
            ['Choose the date', null, $aina, 'medium', 'done', -14, []],
            ['Rent a smoke machine', 'The hall does not allow it.', $haziq, 'low', 'cancelled', -3, []],
        ];
        foreach ($missions as [$title, $details, $who, $priority, $status, $days, $steps]) {
            $mission = $team->missions()->create([
                'user_id' => $aina->id, 'assignee_id' => $who?->id, 'title' => $title, 'details' => $details,
                'priority' => $priority, 'status' => $status, 'due_at' => now()->addDays($days)->setTime(17, 0),
            ]);
            foreach ($steps as $text => $done) {
                $mission->steps()->create(['text' => $text, 'done' => (bool) $done]);
            }
            if ($title === 'Build the sign-up page') {
                foreach ([[$mei, 'Can the button be pink like on the poster?'], [$daniel, 'Yes! It is in the newest version.']] as [$by, $body]) {
                    $mission->comments()->create(['team_id' => $team->id, 'user_id' => $by->id, 'body' => $body]);
                }
            }
        }

        $past = $team->rounds()->first();
        $past->update(['question' => 'Which evening suits everyone?', 'closed_at' => now()->subDays(12)]);
        $past->forceFill(['created_at' => now()->subDays(14)])->save();
        $this->ideas($team, $past, [['Friday evening', 'No classes the next day.', $aina, [$aina, $daniel, $mei, $haziq]], ['Saturday afternoon', 'More time to prepare.', $priya, [$priya]]]);
        $round = $team->rounds()->create(['question' => 'What should the main activity be?']);
        $this->ideas($team, $round, [
            ['Retro arcade corner', 'Five old games on big screens, with a score board.', $daniel, [$daniel, $mei, $priya]],
            ['Build a robot in an hour', 'Small groups get the same box of parts.', $haziq, [$haziq, $aina]],
            ['Neon photo wall', 'Glow tape, black light and a phone stand.', $mei, [$mei]],
        ]);

        $this->file($team, $mei, 'Poster draft', 'Which one do you like more?', ['poster-1.png' => file_get_contents(__DIR__.'/poster-1.png'), 'poster-2.png' => file_get_contents(__DIR__.'/poster-2.png')], [[$haziq, 'The second one! Easier to read from far away.']]);
        $this->file($team, $aina, 'Budget', 'All costs in ringgit.', ['budget.csv' => "Item,Cost\nHall,400\nFood,900\nPrinting,120\n", 'budget-new.csv' => "Item,Cost\nHall,400\nFood,850\nPrinting,90\n"], []);
        $this->file($team, $haziq, 'Plan for the evening', null, ['plan.txt' => "17:00 Doors open\n18:00 Welcome\n18:30 Speakers\n20:00 Food\n21:00 Main activity\n"], []);

        foreach ([['draw', $mei, 245], ['draw', $daniel, 210], ['draw', $aina, 165], ['memory', $priya, 84], ['memory', $daniel, 72], ['memory', $haziq, 60], ['code', $aina, 10], ['code', $haziq, 9]] as [$game, $who, $score]) {
            $team->scores()->create(['game' => $game, 'user_id' => $who->id, 'score' => $score]);
        }
        foreach ([[$haziq, 'moved “Book the main hall” to Done', 300], [$mei, 'added version 2 of “Poster draft”', 95], [$haziq, 'commented on “Poster draft”', 60], [$daniel, 'suggested “Retro arcade corner”', 42], [$daniel, 'moved “Build the sign-up page” to In progress', 25], [$aina, 'added the mission “Order the food”', 8]] as [$who, $message, $ago]) {
            $line = new Activity(['team_id' => $team->id, 'user_id' => $who->id, 'message' => $message]);
            $line->forceFill(['created_at' => now()->subMinutes($ago)])->save();
        }
    }

    /** Demo people have random passwords. Visitors use the demo buttons instead. */
    private function person(string $name, string $handle, string $specialty): User
    {
        return User::create(['name' => $name, 'handle' => $handle, 'specialty' => $specialty, 'password' => Str::random(40)]);
    }

    private function ideas(Team $team, $round, array $ideas): void
    {
        foreach ($ideas as [$title, $description, $by, $voters]) {
            $idea = $round->ideas()->create(['team_id' => $team->id, 'user_id' => $by->id, 'title' => $title, 'description' => $description]);
            foreach ($voters as $voter) {
                DB::table('idea_votes')->insert(['idea_id' => $idea->id, 'user_id' => $voter->id]);
            }
        }
    }

    private function file(Team $team, User $by, string $name, ?string $description, array $versions, array $comments): void
    {
        $file = $team->files()->create(['user_id' => $by->id, 'name' => $name, 'description' => $description]);
        foreach ($versions as $original => $content) {
            $path = tempnam(sys_get_temp_dir(), 'demo');
            file_put_contents($path, $content);
            $file->addVersion(new UploadedFile($path, $original, null, null, true), $by);
            @unlink($path);
        }
        foreach ($comments as [$who, $body]) {
            $file->comments()->create(['team_id' => $team->id, 'user_id' => $who->id, 'body' => $body]);
        }
    }
}
