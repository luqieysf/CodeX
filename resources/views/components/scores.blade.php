@props(['rows'])
<ol class="grid gap-1">
    @forelse ($rows as $row)
        <li class="flex items-center gap-2"><span class="w-5 text-muted">{{ $loop->iteration }}</span><x-avatar :user="$row->user" small /><span class="min-w-0 flex-1 truncate">{{ $row->user->name }}</span><strong class="font-display text-cyan">{{ $row->best }}</strong></li>
    @empty
        <li class="text-muted">No scores yet. Be the first.</li>
    @endforelse
</ol>
