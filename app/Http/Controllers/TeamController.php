<?php

namespace App\Http\Controllers;

use App\Models\JoinRequest;
use App\Models\Team;
use App\Models\User;
use App\Support\Live;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function join()
    {
        if ($this->me()->team_id) {
            return redirect()->route('home');
        }

        return view('join', [
            'teams' => Team::withCount('members')->orderBy('name')->limit(50)->get(),
            'waiting' => $this->me()->joinRequest()->with('team')->first(),
        ]);
    }

    public function store(Request $request)
    {
        $this->withoutTeam();
        $request->merge(['tag' => mb_strtoupper((string) $request->input('tag'))]);
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'tag' => ['required', 'regex:/^[A-Z0-9]{2,5}$/', 'unique:teams'],
            'motto' => 'nullable|string|max:120',
        ], ['tag.regex' => 'The short name needs 2 to 5 letters or numbers.', 'tag.unique' => 'Another team already uses that short name.']);

        DB::transaction(function () use ($data) {
            $team = Team::create($data);
            $team->forceFill(['leader_id' => $this->me()->id])->save();
            $this->me()->enter($team);
        });
        Live::changed($this->me(), 'team', 'started the team');

        return redirect()->route('team')->with('success', 'Your team is ready. Share the invite code to bring people in.');
    }

    public function useCode(Request $request)
    {
        $this->withoutTeam();
        $code = mb_strtoupper(preg_replace('/\s+/', '', (string) $request->input('code')));
        $team = $code === '' ? null : Team::where('invite_code', $code)->first();
        if (! $team) {
            return back()->withErrors(['code' => 'No team uses that code.']);
        }
        $this->me()->enter($team);
        Live::changed($this->me(), 'team', 'joined the team');

        return redirect()->route('home')->with('success', "Welcome to {$team->name}.");
    }

    public function ask(Team $team)
    {
        $this->withoutTeam();
        JoinRequest::updateOrCreate(['user_id' => $this->me()->id], ['team_id' => $team->id]);
        Live::changed($this->me(), 'team', null, $team->id);

        return back()->with('success', "The leader of {$team->name} can now let you in.");
    }

    public function cancel()
    {
        $this->me()->joinRequest()->delete();

        return back();
    }

    public function show()
    {
        $team = $this->me()->team;

        return view('team', [
            'team' => $team,
            'members' => $team->members,
            'busy' => $team->missions()->open()->whereNotNull('assignee_id')->selectRaw('assignee_id, count(*) as total')->groupBy('assignee_id')->pluck('total', 'assignee_id'),
            'requests' => $this->me()->leads() ? $team->joinRequests()->with('user')->get() : collect(),
            'activities' => $team->activities()->with('user')->latest('id')->limit(30)->get(),
        ]);
    }

    public function update(Request $request)
    {
        $this->leaderOnly();
        $this->me()->team->update($request->validate(['name' => 'required|string|max:60', 'motto' => 'nullable|string|max:120']));
        Live::changed($this->me(), 'team', 'updated the team details');

        return back()->with('success', 'Saved.');
    }

    public function newCode()
    {
        $this->leaderOnly();
        $this->me()->team->forceFill(['invite_code' => Team::newCode()])->save();

        return back()->with('success', 'There is a new invite code. The old one no longer works.');
    }

    public function answer(Request $request, JoinRequest $joinRequest)
    {
        $this->leaderOnly();
        $person = $joinRequest->user;
        if ($request->boolean('accept')) {
            // They may have found another team while waiting.
            if ($person->team_id === null) {
                $person->enter($this->me()->team);
                Live::changed($person, 'team', 'joined the team');
            }
        }
        $joinRequest->delete();

        return back();
    }

    public function handOver(Request $request)
    {
        $this->leaderOnly();
        $data = $request->validate(['member' => ['required', $this->teammate()]]);
        $member = User::findOrFail($data['member']);
        $this->me()->team->forceFill(['leader_id' => $member->id])->save();
        Live::changed($this->me(), 'team', "made {$member->name} the leader");

        return back()->with('success', "{$member->name} now leads the team.");
    }

    public function remove(string $member)
    {
        $this->leaderOnly();
        $person = $this->me()->team->members()->findOrFail($member);
        abort_if($person->id === $this->me()->id, 422, 'Use "Leave team" for yourself.');
        $this->letGo($person);
        Live::changed($this->me(), 'team', "removed {$person->name} from the team");

        return back()->with('success', "{$person->name} is no longer in the team.");
    }

    public function leave()
    {
        $me = $this->me();
        $team = $me->team;
        if ($team->members()->count() === 1) {
            // Nobody is left to use the team, so its work and files go too.
            $team->files->each->remove();
            $this->letGo($me);
            $team->delete();

            return redirect()->route('join')->with('success', "{$team->name} is closed.");
        }
        if ($me->leads()) {
            return back()->with('error', 'Choose a new leader first, then you can leave.');
        }
        Live::changed($me, 'team', 'left the team');
        $this->letGo($me);

        return redirect()->route('join')->with('success', "You left {$team->name}.");
    }

    private function letGo(User $person): void
    {
        $person->team->missions()->where('assignee_id', $person->id)->update(['assignee_id' => null]);
        $person->forceFill(['team_id' => null, 'joined_at' => null])->save();
    }

    private function withoutTeam(): void
    {
        abort_if($this->me()->team_id !== null, 409, 'You are already in a team.');
    }
}
