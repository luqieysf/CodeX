<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\CyberUser;
use App\Models\GameScore;
use App\Models\Idea;
use App\Models\Operation;
use App\Models\Team;
use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Fills every module with a living demo world so the UI never looks empty.
 * Safe to re-run: it clears the demo content tables and reseeds fresh.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $team = Team::where('tag', 'RUN')->first();
        $ids = CyberUser::whereIn('cyber_nickname', ['v', 'trinity', 'morpheus', 'dozer'])
            ->pluck('id', 'cyber_nickname');
        $teamId = $team?->id;

        // ---- Idea Forge: active voting with real ideas ----------------------
        $workspace = Workspace::first() ?? Workspace::create([
            'name' => 'Neo-Tokyo Operations', 'slug' => 'neo-tokyo-ops', 'owner_id' => 1, 'voting_active' => true,
        ]);
        $workspace->update(['voting_active' => true]);
        Idea::where('workspace_id', $workspace->id)->delete();

        $ideas = [
            ['Ghost Relay Mesh', 'Self-healing comms mesh that survives node takedowns.', 'trinity', 14],
            ['Chrome Requiem', 'A dead-man switch that wipes the vault if the leader flatlines.', 'v', 11],
            ['Neon Decoy Swarm', 'Spin up fake signatures to blind corp trackers.', 'morpheus', 9],
            ['Static Bloom', 'Ambient noise generator to mask our uplink.', 'dozer', 6],
            ['Zero-Day Bazaar', 'Internal exchange for rating exploits before deployment.', 'trinity', 4],
            ['Pulse Curfew', 'Auto-throttle ops during heavy surveillance windows.', 'morpheus', 2],
        ];
        foreach ($ideas as [$title, $desc, $handle, $votes]) {
            Idea::create([
                'user_id' => 0, 'user_name' => $handle, 'workspace_id' => $workspace->id,
                'title' => $title, 'description' => $desc, 'status' => 'active', 'votes' => $votes,
            ]);
        }

        // ---- Ops Board: missions spread across all columns ------------------
        Operation::truncate();
        $ops = [
            ['Silent Extraction', 'Pull the informant from Sector 7 before dawn.', ['scout', 'hacker'], 'Critical', 'In Progress', 1],
            ['Blackwall Breach', 'Punch through the corp ICE and mirror their ledger.', ['hacker'], 'Critical', 'To Do', 2],
            ['Neon Requisition', 'Acquire clean cred-chips from the night market.', ['fixer'], 'Medium', 'To Do', 4],
            ['Ghost Protocol', 'Scrub our traces from the transit grid.', ['scout'], 'Low', 'In Progress', 3],
            ['Data Harvest', 'Siphon research logs from the Arasaka relay.', ['hacker', 'strategist'], 'Critical', 'To Do', -1],
            ['Safehouse Sweep', 'Verify the Watson safehouse is not compromised.', ['enforcer'], 'Medium', 'Done', -3],
            ['Signal Jam', 'Deploy jammers ahead of the convoy route.', ['enforcer', 'fixer'], 'Low', 'Done', -5],
            ['Chrome Deal', 'Broker the cyberware shipment with the ripperdoc.', ['fixer'], 'Medium', 'Failed', -2],
            ['Uplink Recon', 'Map the antenna array on the megabuilding roof.', ['scout'], 'Low', 'In Progress', 6],
        ];
        foreach ($ops as [$name, $objective, $roles, $threat, $status, $dueInDays]) {
            Operation::create([
                'name' => $name, 'objective' => $objective, 'roles' => $roles,
                'threat' => $threat, 'status' => $status,
                'deadline' => now()->addDays($dueInDays)->setTime(rand(8, 22), [0, 15, 30, 45][rand(0, 3)]),
            ]);
        }

        // ---- Game leaderboard ------------------------------------------------
        GameScore::where('game', 'memory')->delete();
        foreach (['trinity' => 8, 'v' => 7, 'morpheus' => 6, 'dozer' => 5, 'v2' => 4] as $handle => $score) {
            GameScore::create([
                'game' => 'memory',
                'cyber_user_id' => $ids[$handle] ?? $ids['v'] ?? null,
                'score' => $score, 'played_at' => now()->subHours($score),
            ]);
        }

        // ---- Activity feed ---------------------------------------------------
        DB::table('activities')->where('team_id', $teamId)->delete();
        $feed = [
            ['trinity', 'idea.created', 'proposed “Ghost Relay Mesh”', 2],
            ['v', 'ops.created', 'deployed operation “Silent Extraction”', 3],
            ['morpheus', 'ops.moved', 'moved “Ghost Protocol” to In Progress', 5],
            ['dozer', 'file.uploaded', 'uploaded recon-photos.zip', 8],
            ['v', 'idea.voted', 'voted for “Chrome Requiem”', 11],
            ['trinity', 'member.joined', 'enlisted as hacker', 60],
        ];
        foreach ($feed as [$handle, $type, $message, $minsAgo]) {
            Activity::create([
                'cyber_user_id' => $ids[$handle] ?? null, 'team_id' => $teamId,
                'type' => $type, 'message' => $message,
                'created_at' => now()->subMinutes($minsAgo), 'updated_at' => now()->subMinutes($minsAgo),
            ]);
        }
    }
}
