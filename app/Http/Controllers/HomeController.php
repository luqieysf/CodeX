<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\SharedFile;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $team = $this->me()->team;
        $counts = $team->missions()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $round = $team->currentRound();

        return view('home', [
            'team' => $team,
            'mine' => $team->missions()->open()->where('assignee_id', $this->me()->id)->with('steps')->inOrder()->limit(6)->get(),
            'open' => ($counts['todo'] ?? 0) + ($counts['doing'] ?? 0),
            'done' => $counts['done'] ?? 0,
            'overdue' => $team->missions()->overdue()->count(),
            'thisWeek' => $team->missions()->open()->whereBetween('due_at', [now(), now()->addWeek()])->count(),
            'round' => $round,
            'ideas' => $round->ranked()->take(3),
            'winners' => $round->winners(),
            'files' => $team->files()->with('latestVersion')->latest('updated_at')->limit(4)->get(),
            'members' => $team->members,
            'activities' => $team->activities()->with('user')->latest('id')->limit(8)->get(),
        ]);
    }

    /** Results for the "Search" box, from my own team only. */
    public function search(Request $request)
    {
        $words = trim((string) $request->string('q'));
        if (mb_strlen($words) < 2) {
            return [];
        }
        $team = $this->me()->team;

        return collect()
            ->concat($this->containing($team->missions(), ['title'], $words)->limit(5)->get()
                ->map(fn ($m) => ['label' => $m->title, 'kind' => 'Mission', 'url' => route('missions.show', $m, false)]))
            ->concat($this->containing($team->files(), ['name'], $words)->limit(5)->get()
                ->map(fn (SharedFile $f) => ['label' => $f->name, 'kind' => 'File', 'url' => route('files.show', $f, false)]))
            ->concat($this->containing(Idea::where('team_id', $team->id), ['title'], $words)->limit(5)->get()
                ->map(fn ($i) => ['label' => $i->title, 'kind' => 'Idea', 'url' => route('ideas', ['round' => $i->round_id], false)]));
    }
}
