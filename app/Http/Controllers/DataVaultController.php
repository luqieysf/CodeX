<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DataVaultController extends Controller
{
    public function index()
    {
        $files = File::with('comments')->orderBy('created_at','desc')->get();
        return view('datavault.index', compact('files'));
    }

    public function create()
    {
        $recentFiles = File::orderBy('created_at','desc')->take(4)->get();
        return view('datavault.create', compact('recentFiles'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
            'description' => 'nullable|string|max:255'
        ]);

        $uploadedFile = $request->file('file');
        $filename = time().'_'.$uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('uploads'), $filename);

        $file = new File();
        $file->name = $uploadedFile->getClientOriginalName();
        $file->path = 'uploads/'.$filename;
        $file->type = $uploadedFile->getClientOriginalExtension();
        $file->version = 1;
        $file->description = $request->description ?? null;

        // Mock user
        $mockUsers = [
            1 => ['name'=>'Leader','role'=>'leader'],
            2 => ['name'=>'Strategist','role'=>'strategist'],
            3 => ['name'=>'Scout','role'=>'scout'],
            4 => ['name'=>'Hacker','role'=>'hacker'],
            5 => ['name'=>'Enforcer','role'=>'enforcer']
        ];
        $randId = rand(1,5);
        $file->user_id = $randId;
        $file->user_name = $mockUsers[$randId]['name'];
        $file->role = $mockUsers[$randId]['role'];

        $file->save();

        return redirect()->route('datavault.index')->with('success','File uploaded!');
    }

    // Live comment
    public function addComment(Request $request, $fileId)
    {
        $request->validate([
            'user_name' => 'required|string|max:50',
            'comment' => 'required|string|max:255'
        ]);

        $comment = Comment::create([
            'file_id' => $fileId,
            'user_name' => $request->user_name,
            'comment' => $request->comment,
        ]);

        return response()->json($comment);
    }

    public function destroy($id)
    {
        $file = File::findOrFail($id);

        if(file_exists(public_path($file->path))){
            unlink(public_path($file->path));
        }

        $file->delete();

        return redirect()->route('datavault.index')->with('success','File deleted!');
    }
}