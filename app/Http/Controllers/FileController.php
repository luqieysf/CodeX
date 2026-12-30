<?php

namespace App\Http\Controllers;

use App\Models\FileVersion;
use App\Models\SharedFile;
use App\Support\Live;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index(Request $request)
    {
        $words = trim((string) $request->string('q'));

        return view('files.index', [
            'q' => $words,
            'files' => $this->me()->team->files()->with(['latestVersion.user'])->withCount(['comments', 'versions'])
                ->when($words !== '', fn ($query) => $this->containing($query, ['name', 'description'], $words))->latest('updated_at')->latest('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['file' => $this->fileRule(), 'name' => 'nullable|string|max:120', 'description' => 'nullable|string|max:255'], $this->messages());
        $upload = $request->file('file');
        $file = $this->me()->team->files()->create([
            'user_id' => $this->me()->id,
            'name' => ($data['name'] ?? null) ?: mb_substr(pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME), 0, 120) ?: 'File',
            'description' => $data['description'] ?? null,
        ]);
        try {
            $file->addVersion($upload, $this->me());
        } catch (\Throwable $error) {
            $file->delete();
            throw $error;
        }
        Live::changed($this->me(), 'files', "shared the file “{$file->name}”");

        return redirect()->route('files.show', $file)->with('success', 'File shared with your team.');
    }

    public function show(SharedFile $file)
    {
        return view('files.show', ['file' => $file->load(['versions.user', 'comments.user', 'user'])]);
    }

    public function addVersion(Request $request, SharedFile $file)
    {
        $request->validate(['file' => $this->fileRule()], $this->messages());
        $version = $file->addVersion($request->file('file'), $this->me());
        Live::changed($this->me(), 'files', "added version {$version->number} of “{$file->name}”");

        return back()->with('success', "Version {$version->number} is now the latest. Older ones are still here.");
    }

    public function download(SharedFile $file, int $number)
    {
        $version = $this->version($file, $number);

        return Storage::disk('local')->download($version->path, $version->original_name, ['Content-Type' => 'application/octet-stream']);
    }

    public function preview(SharedFile $file, int $number)
    {
        $version = $this->version($file, $number);
        abort_unless($version->preview(), 404);

        return Storage::disk('local')->response($version->path, 'preview', [
            'Content-Type' => $version->mime,
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function destroy(SharedFile $file)
    {
        abort_unless($file->removableBy($this->me()), 403, 'Only the person who shared it or the leader can delete this.');
        $file->remove();
        Live::changed($this->me(), 'files', "deleted the file “{$file->name}”");

        return redirect()->route('files')->with('success', 'File deleted.');
    }

    private function version(SharedFile $file, int $number): FileVersion
    {
        return $file->versions()->where('number', $number)->firstOrFail();
    }

    private function fileRule(): string
    {
        return 'required|file|max:20480';
    }

    private function messages(): array
    {
        return ['file.max' => 'Files can be up to 20 MB.', 'file.uploaded' => 'That file did not arrive. Files can be up to 20 MB.', 'file.required' => 'Choose a file first.'];
    }
}
