<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Workspace;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class IdeaForgeController extends Controller
{
    /**
     * Get default workspace (no auth needed)
     */
    private function getWorkspace(): Workspace
    {
        // Get or create default workspace with hardcoded owner ID
        return Workspace::first() ?? Workspace::create([
            'name' => 'Neo-Tokyo Operations',
            'slug' => 'neo-tokyo-ops',
            'description' => 'Main operations workspace',
            'owner_id' => 1, // Hardcoded since no auth
            'voting_active' => true,
        ]);
    }

    /**
     * Display Idea Forge page
     */
    public function index()
    {
        $workspace = $this->getWorkspace();

        $ideas = $workspace->ideas()
            ->orderBy('votes', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $winner = $workspace->ideas()->where('is_winner', true)->first();
        $tiedIdeas = $workspace->ideas()->where('is_tied', true)->get();

        return view('idea-forge', compact('workspace', 'ideas', 'winner', 'tiedIdeas'));
    }

    /**
     * Submit a new idea
     */
    public function submitIdea(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:3|max:100',
            'description' => 'required|string|min:10|max:500',
            'user_name' => 'required|string|min:2|max:50',
        ]);

        $workspace = $this->getWorkspace();

        Idea::create([
            'user_id' => 0,
            'user_name' => $request->user_name,
            'workspace_id' => $workspace->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'active',
            'votes' => 0,
        ]);

        Activity::record('idea.created', 'proposed “'.$request->title.'”');

        return redirect()->back()->with('success', 'Idea submitted successfully!');
    }

    /**
     * Vote / unvote an idea
     */
    public function vote($id)
    {
        $idea = Idea::with('workspace')->findOrFail($id);
        $workspace = $idea->workspace;

        if (!$workspace->voting_active) {
            return response()->json(['error' => 'Voting has ended'], 403);
        }

        // Since no auth, we'll use session to track votes
        $sessionKey = 'voted_idea_' . $id;
        $hasVoted = session($sessionKey, false);

        if ($hasVoted) {
            // Unvote
            $idea->votes = max(0, $idea->votes - 1);
            session([$sessionKey => false]);
            $hasVoted = false;
        } else {
            // Vote
            $idea->votes++;
            session([$sessionKey => true]);
            $hasVoted = true;
        }

        $idea->save();

        if ($hasVoted) {
            Activity::record('idea.voted', 'voted for “'.$idea->title.'”');
        }

        return response()->json([
            'votes' => $idea->votes,
            'hasVoted' => $hasVoted,
        ]);
    }

    /**
     * Edit an idea
     */
    public function editIdea(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|min:3|max:100',
            'description' => 'required|string|min:10|max:500',
            'user_name' => 'required|string|min:2|max:50',
        ]);

        $idea = Idea::findOrFail($id);

        // Check if voting is active (prevent editing after voting ends if needed)
        if (!$idea->workspace->voting_active) {
            return response()->json(['error' => 'Cannot edit after voting has ended'], 403);
        }

        $idea->update([
            'title' => $request->title,
            'description' => $request->description,
            'user_name' => $request->user_name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Idea updated successfully!',            'idea' => $idea
        ]);
    }

    /**
     * Delete an idea
     */
    public function deleteIdea($id)
    {
        $idea = Idea::findOrFail($id);

        // Check if voting is active (prevent deletion after voting ends if needed)
        if (!$idea->workspace->voting_active) {
            return response()->json(['error' => 'Cannot delete after voting has ended'], 403);
        }

        // Clear any voting sessions for this idea
        session()->forget('voted_idea_' . $id);

        $idea->delete();

        return response()->json([
            'success' => true,
            'message' => 'Idea deleted successfully!'
        ]);
    }

    /**
     * Get idea data for editing
     */
    public function getIdea($id)
    {
        $idea = Idea::findOrFail($id);

        return response()->json([
            'success' => true,
            'idea' => $idea
        ]);
    }

    /**
     * End voting and select winner(s)
     */
    public function endVoting()
    {
        $workspace = $this->getWorkspace();
        $workspace->update(['voting_active' => false]);

        // Clear all winner flags first
        $workspace->ideas()->update(['is_winner' => false]);

        // Find the maximum vote count
        $maxVotes = $workspace->ideas()->max('votes');

        if ($maxVotes > 0) {
            // Find all ideas with max votes
            $topIdeas = $workspace->ideas()
                ->where('votes', $maxVotes)
                ->orderBy('created_at', 'asc')
                ->get();

            // If only one idea has max votes, it's the winner
            if ($topIdeas->count() === 1) {
                $topIdeas->first()->update(['is_winner' => true]);
                $message = 'Voting ended! Winner selected.';
            } else {
                // Multiple ideas tied for top - mark all as tied
                foreach ($topIdeas as $idea) {
                    $idea->update(['is_tied' => true]);
                }
                $message = 'Voting ended! Ideas are tied. No clear winner.';
            }
        } else {
            $message = 'Voting ended! No votes were cast.';
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Reopen voting without deleting ideas (clears winner/tie flags).
     */
    public function reopenVoting()
    {
        $workspace = $this->getWorkspace();
        $workspace->update(['voting_active' => true]);
        $workspace->ideas()->update(['is_winner' => false, 'is_tied' => false]);

        Activity::record('idea.reopened', 'reopened the voting session');

        return redirect()->back()->with('success', 'Voting reopened — cast your signals.');
    }

    /**
     * Reset voting session (delete all ideas and start fresh)
     */
    public function resetVoting()
    {
        $workspace = $this->getWorkspace();

        // Count ideas before deletion for message
        $ideaCount = $workspace->ideas()->count();

        // Delete ALL ideas in this workspace
        $workspace->ideas()->delete();

        // Reset workspace voting status
        $workspace->update(['voting_active' => true]);

        // Clear only voting-related session data
        $sessionData = session()->all();
        foreach ($sessionData as $key => $value) {
            if (str_starts_with($key, 'voted_idea_')) {
                session()->forget($key);
            }
        }

        // Clear CSRF token and re-generate (optional, but good practice)
        session()->forget('_token');

        // Set success message
        $message = $ideaCount > 0
            ? "Voting reset! {$ideaCount} ideas(s) cleared. New session started."
            : "Voting reset! New session started.";

        return redirect()->back()->with('success', $message);
    }

    /**
     * Show reset confirmation
     */
    public function resetConfirm()
    {
        $workspace = $this->getWorkspace();
        $ideaCount = $workspace->ideas()->count();

        return response()->json([
            'success' => true,
            'message' => 'Are you sure you want to reset the voting session? This will delete ALL ' . $ideaCount . ' ideas and cannot be undone.',
            'count' => $ideaCount
        ]);
    }
}
