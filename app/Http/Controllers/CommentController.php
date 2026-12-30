<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Mission;
use App\Models\SharedFile;
use App\Support\Live;

class CommentController extends Controller
{
    public function onMission(Mission $mission)
    {
        $mission->comments()->create($this->written());
        Live::changed($this->me(), 'missions', "commented on “{$mission->title}”");

        return back();
    }

    public function onFile(SharedFile $file)
    {
        $file->comments()->create($this->written());
        Live::changed($this->me(), 'files', "commented on “{$file->name}”");

        return back();
    }

    public function destroy(Comment $comment)
    {
        abort_unless($comment->removableBy($this->me()), 403);
        $comment->delete();
        Live::changed($this->me(), $comment->mission_id ? 'missions' : 'files');

        return back();
    }

    private function written(): array
    {
        return request()->validate(['body' => 'required|string|max:1000']) + ['team_id' => $this->me()->team_id, 'user_id' => $this->me()->id];
    }
}
