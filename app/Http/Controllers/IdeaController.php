<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Round;
use App\Support\Live;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IdeaController extends Controller
{
    public function index(Request $request)
    {
        $team = $this->me()->team;
        $current = $team->currentRound();
        $round = $request->filled('round') ? $team->rounds()->findOrFail($request->input('round')) : $current;

        return view('ideas', [
            'round' => $round,
            'isCurrent' => $round->is($current),
            'ideas' => $round->ranked(),
            'winners' => $round->winners(),
            'past' => $team->rounds()->whereKeyNot($current->id)->withCount('ideas')->latest('id')->limit(10)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->checked($request);
        $round = $this->me()->team->currentRound();
        $this->mustBeOpen($round);
        $round->ideas()->create($data + ['team_id' => $round->team_id, 'user_id' => $this->me()->id]);
        Live::changed($this->me(), 'ideas', "suggested “{$data['title']}”");

        return back()->with('success', 'Idea added.');
    }

    public function update(Request $request, Idea $idea)
    {
        abort_unless($idea->user_id === $this->me()->id, 403, 'You can only change your own ideas.');
        $this->mustBeOpen($idea->round);
        // People voted for the words they read, so those words stay.
        abort_if($idea->voters()->where('users.id', '!=', $this->me()->id)->exists(), 422, 'Someone already voted for this, so it can no longer change.');
        $idea->update($this->checked($request));
        Live::changed($this->me(), 'ideas');

        return back()->with('success', 'Saved.');
    }

    public function destroy(Idea $idea)
    {
        abort_unless($idea->removableBy($this->me()), 403);
        $this->mustBeOpen($idea->round);
        $idea->delete();
        Live::changed($this->me(), 'ideas', "removed the idea “{$idea->title}”");

        return back()->with('success', 'Idea removed.');
    }

    public function vote(Request $request, Idea $idea)
    {
        $want = $request->boolean('vote');
        // The lock stops a vote from slipping in while the leader ends the round.
        DB::transaction(function () use ($idea, $want) {
            $this->mustBeOpen(Round::whereKey($idea->round_id)->lockForUpdate()->firstOrFail());
            $row = ['idea_id' => $idea->id, 'user_id' => $this->me()->id];
            $want ? DB::table('idea_votes')->insertOrIgnore($row) : DB::table('idea_votes')->where($row)->delete();
        });
        Live::changed($this->me(), 'ideas');

        return $request->expectsJson() ? ['votes' => $idea->voters()->count(), 'voted' => $want] : back();
    }

    public function toggle(Request $request, Round $round)
    {
        $this->leaderOnly();
        abort_unless($round->is($this->me()->team->currentRound()), 422, 'This round is in the past.');
        $close = $request->boolean('close');
        $round->update(['closed_at' => $close ? now() : null]);
        $winners = $round->winners();
        Live::changed($this->me(), 'ideas', ! $close ? 'opened voting again' : match ($winners->count()) {
            0 => 'ended voting without a winner',
            1 => "ended voting. “{$winners[0]->title}” won",
            default => 'ended voting with a tie',
        });

        return back();
    }

    public function newRound(Request $request)
    {
        $this->leaderOnly();
        $data = $request->validate(['question' => 'required|string|max:120']);
        DB::transaction(function () use ($data) {
            $this->me()->team->rounds()->whereNull('closed_at')->update(['closed_at' => now()]);
            $this->me()->team->rounds()->create($data);
        });
        Live::changed($this->me(), 'ideas', "asked “{$data['question']}”");

        return redirect()->route('ideas')->with('success', 'A new vote is open. The last one is kept under past votes.');
    }

    /** Turns a winning idea into work. */
    public function toMission(Idea $idea)
    {
        $this->leaderOnly();
        abort_unless($idea->round->winners()->contains($idea), 422, 'Only a winning idea can become a mission.');
        $mission = $idea->mission ?? DB::transaction(function () use ($idea) {
            $mission = $this->me()->team->missions()->create(['user_id' => $this->me()->id, 'title' => $idea->title, 'details' => $idea->description]);
            $idea->mission()->associate($mission)->save();

            return $mission;
        });
        Live::changed($this->me(), 'missions', "turned “{$idea->title}” into a mission");

        return redirect()->route('missions.show', $mission);
    }

    private function checked(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:100', 'description' => 'required|string|max:500']);
    }

    private function mustBeOpen(Round $round): void
    {
        abort_unless($round->isOpen(), 422, 'Voting has ended.');
    }
}
