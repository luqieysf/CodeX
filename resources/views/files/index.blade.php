<x-layout title="Files">
    <div class="flex flex-wrap items-center justify-between gap-3"><h1>Files</h1><button type="button" class="btn btn-main" data-open="new-file"><x-icon name="upload" size="18" />Share a file</button></div>
    <form method="GET" class="flex gap-2"><input class="input" type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="Find a file" aria-label="Find a file"><button class="btn">Find</button>@if($q !== '')<a class="btn btn-quiet" href="{{ route('files') }}">Clear</a>@endif</form>
    <div id="files" data-live="files" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($files as $file)
            @php $latest = $file->latestVersion; @endphp
            <a href="{{ route('files.show', $file) }}" class="panel accent-green group flex flex-col gap-3">
                <span class="grid h-36 place-items-center overflow-hidden rounded border border-line bg-void/60 text-green">
                    @if ($latest?->preview() === 'image')<img src="{{ route('files.preview', [$file, $latest->number]) }}" alt="" loading="lazy" class="h-full w-full object-cover">
                    @else <span class="grid justify-items-center gap-1"><x-icon :name="$latest?->preview() === 'audio' ? 'music' : 'file-text'" size="38" /><strong>{{ $latest?->ending() }}</strong></span> @endif
                </span>
                <span class="min-w-0"><strong class="block truncate text-lg group-hover:text-cyan">{{ $file->name }}</strong><span class="line-clamp-2 text-muted">{{ $file->description }}</span></span>
                <span class="mt-auto flex flex-wrap items-center gap-x-3 text-muted"><x-avatar :user="$latest?->user" small /><span>{{ $latest?->readableSize() }}</span><span>Version {{ $latest?->number }}</span>@if($file->comments_count)<span class="flex items-center gap-1"><x-icon name="message-square" size="15" />{{ $file->comments_count }}</span>@endif</span>
            </a>
        @empty <p class="empty sm:col-span-2 lg:col-span-3">{{ $q !== '' ? 'No file matches that.' : 'No files yet. Share the first one.' }}</p> @endforelse
    </div>
    <x-window id="new-file" title="Share a file">
        <form method="POST" action="{{ route('files') }}" enctype="multipart/form-data" class="grid gap-4">@csrf
            <input type="hidden" name="_window" value="new-file">
            <x-field label="File" name="file" type="file" hint="Up to 20 MB. Only your team can open it." required />
            <x-field label="Name (optional)" name="name" maxlength="120" hint="Leave empty to use the file’s own name." />
            <x-field label="What is it? (optional)" name="description" maxlength="255" />
            <button class="btn btn-main">Share with the team</button>
        </form>
    </x-window>
</x-layout>
