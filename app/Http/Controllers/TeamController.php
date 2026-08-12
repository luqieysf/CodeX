<?php

namespace App\Http\Controllers;

use App\Models\CyberUser;
use App\Models\Activity;
use Illuminate\Routing\Controller;

class TeamController extends Controller
{
    public function index()
    {
        $user = CyberUser::with('crewMember.team')->find(session('cyber_user_id'));
        $team = $user?->crewMember?->team;

        if (! $team) {
            return redirect()->route('team.assign')->with('info', 'Join a crew to access the roster.');
        }

        $members = $team->members()->with('user')
            ->orderByRaw("CASE WHEN role = 'leader' THEN 0 ELSE 1 END")
            ->get();
        $activities = Activity::with('user')->where('team_id', $team->id)->latest()->limit(40)->get();

        return view('team', compact('team', 'members', 'activities', 'user'));
    }
}
