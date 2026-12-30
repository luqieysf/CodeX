@props(['activities'])
<ul class="grid gap-3">
    @forelse ($activities as $activity)
        <li class="flex gap-3">
            <x-avatar :user="$activity->user" small />
            <p class="min-w-0 wrap-anywhere"><strong>{{ $activity->user?->name ?? 'Former member' }}</strong> {{ $activity->message }} <span class="block text-muted text-base">{{ $activity->created_at->diffForHumans() }}</span></p>
        </li>
    @empty
        <li class="empty">Nothing has happened yet.</li>
    @endforelse
</ul>
