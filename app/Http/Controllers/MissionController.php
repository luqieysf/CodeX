<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Support\Live;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MissionController extends Controller
{
    public function index(Request $request)
    {
        $team = $this->me()->team;
        $filters = [
            'q' => trim((string) $request->string('q')),
            'person' => (string) $request->string('person'),
            'priority' => (string) $request->string('priority'),
            'late' => $request->boolean('late'),
        ];
        $missions = $team->missions()->with(['assignee', 'steps'])->withCount('comments')
            ->when($filters['q'] !== '', fn ($query) => $this->containing($query, ['title', 'details'], $filters['q']))
            ->when($filters['person'] === 'nobody', fn ($query) => $query->whereNull('assignee_id'))
            ->when(ctype_digit($filters['person']), fn ($query) => $query->where('assignee_id', $filters['person']))
            ->when(isset(Mission::PRIORITIES[$filters['priority']]), fn ($query) => $query->where('priority', $filters['priority']))
            ->when($filters['late'], fn ($query) => $query->overdue())
            ->inOrder()->get()->groupBy('status');

        return view('missions.index', ['missions' => $missions, 'members' => $team->members, 'filters' => $filters,
            'filtering' => $filters['q'] !== '' || $filters['person'] !== '' || $filters['priority'] !== '' || $filters['late']]);
    }

    public function store(Request $request)
    {
        $mission = $this->me()->team->missions()->create($this->checked($request) + ['user_id' => $this->me()->id]);
        Live::changed($this->me(), 'missions', "added the mission “{$mission->title}”");

        return redirect()->route('missions')->with('success', 'Mission added.');
    }

    public function show(Mission $mission)
    {
        return view('missions.show', [
            'mission' => $mission->load(['steps', 'comments.user', 'assignee', 'user']),
            'members' => $this->me()->team->members,
        ]);
    }

    public function update(Request $request, Mission $mission)
    {
        $mission->update($this->checked($request));
        Live::changed($this->me(), 'missions', $mission->wasChanged() ? "updated “{$mission->title}”" : null);

        return back()->with('success', 'Saved.');
    }

    public function move(Request $request, Mission $mission)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Mission::STATUSES))]]);
        $mission->update($data);
        if ($mission->wasChanged('status')) {
            Live::changed($this->me(), 'missions', "moved “{$mission->title}” to ".Mission::STATUSES[$mission->status]);
        }

        return $request->expectsJson() ? ['status' => $mission->status] : back();
    }

    public function destroy(Mission $mission)
    {
        abort_unless($mission->removableBy($this->me()), 403, 'Only the person who added it or the leader can delete this.');
        $mission->delete();
        Live::changed($this->me(), 'missions', "deleted “{$mission->title}”");

        return redirect()->route('missions')->with('success', 'Mission deleted.');
    }

    public function addStep(Request $request, Mission $mission)
    {
        $data = $request->validate(['text' => 'required|string|max:140']);
        abort_if($mission->steps()->count() >= 50, 422, 'A mission can have up to 50 steps.');
        $mission->steps()->create($data);
        Live::changed($this->me(), 'missions');

        return back();
    }

    public function tick(Mission $mission, string $step)
    {
        $step = $mission->steps()->findOrFail($step);
        $step->update(['done' => request()->boolean('done')]);
        Live::changed($this->me(), 'missions');

        return back();
    }

    public function removeStep(Mission $mission, string $step)
    {
        $mission->steps()->findOrFail($step)->delete();
        Live::changed($this->me(), 'missions');

        return back();
    }

    private function checked(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:100',
            'details' => 'nullable|string|max:5000',
            'status' => ['required', Rule::in(array_keys(Mission::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(Mission::PRIORITIES))],
            'assignee_id' => ['nullable', $this->teammate()],
            'due_at' => 'nullable|date|after:2000-01-01|before:2100-01-01',
        ]);
    }
}
