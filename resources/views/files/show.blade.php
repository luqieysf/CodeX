<x-layout :title="$file->name">
    @php $latest = $file->versions->first(); @endphp
    <div class="flex flex-wrap items-center gap-3">
        <a class="icon-btn" href="{{ route('files') }}" aria-label="Back to files"><x-icon name="arrow-left" /></a>
        <div class="min-w-0 flex-1 basis-64"><h1 class="wrap-anywhere">{{ $file->name }}</h1><p class="text-muted wrap-anywhere">{{ $file->description }}</p></div>
        @if ($file->removableBy(auth()->user()))
            <form method="POST" action="{{ route('files.show', $file) }}" data-confirm="Delete this file and all its versions? This cannot be undone.">@csrf @method('DELETE')<button class="btn btn-danger"><x-icon name="trash-2" size="18" />Delete</button></form>
        @endif
    </div>
    <div class="grid items-start gap-5 lg:grid-cols-2">
        <section class="panel accent-green">
            <div id="versions" data-live="files" class="grid gap-3">
                @if ($latest?->preview() === 'image')<img src="{{ route('files.preview', [$file, $latest->number]) }}" alt="Preview of {{ $file->name }}" class="mx-auto max-h-96 rounded">
                @elseif ($latest?->preview() === 'audio')<audio controls class="w-full" src="{{ route('files.preview', [$file, $latest->number]) }}"></audio>@endif
                <h2>Versions</h2>
                @foreach ($file->versions as $version)
                    <div class="row"><span class="badge {{ $loop->first ? 'accent-green' : '' }}">{{ $version->number }}</span>
                        <span class="min-w-0 flex-1"><strong class="block truncate">{{ $version->original_name }}</strong><span class="text-muted">{{ $version->user?->name ?? 'Former member' }}, {{ $version->created_at->format('j M, g:i a') }}, {{ $version->readableSize() }}</span></span>
                        <a class="btn btn-small" href="{{ route('files.download', [$file, $version->number]) }}" aria-label="Download version {{ $version->number }}"><x-icon name="download" size="17" /><span class="max-sm:sr-only">Download</span></a></div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('files.version', $file) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 border-t border-line pt-4">@csrf
                <x-field label="Add a newer version" name="file" type="file" hint="Older versions stay here, so nothing gets lost." required /><button class="btn justify-self-start"><x-icon name="upload" size="18" />Upload new version</button></form>
        </section>
        <x-comments :comments="$file->comments" :action="route('files.comment', $file)" part="files" />
    </div>
</x-layout>
