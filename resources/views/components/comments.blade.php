@props(['comments', 'action', 'part'])
<section class="panel accent-violet">
    <h2>Comments</h2>
    <div id="comments" data-live="{{ $part }}" class="grid gap-3">
        @forelse ($comments as $comment)
            <article class="flex gap-3">
                <x-avatar :user="$comment->user" small dot />
                <div class="min-w-0 flex-1">
                    <p class="text-muted"><strong class="text-ink">{{ $comment->user?->name ?? 'Former member' }}</strong> {{ $comment->created_at->diffForHumans() }}</p>
                    <p class="whitespace-pre-line wrap-anywhere">{{ $comment->body }}</p>
                </div>
                @if ($comment->removableBy(auth()->user()))
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" data-quick data-confirm="Delete this comment?">@csrf @method('DELETE')
                        <button class="icon-btn icon-btn-small" aria-label="Delete comment"><x-icon name="trash-2" size="16" /></button></form>
                @endif
            </article>
        @empty
            <p class="empty">No comments yet.</p>
        @endforelse
    </div>
    <form method="POST" action="{{ $action }}" data-quick data-clear class="mt-4 flex gap-2">@csrf
        <input class="input" name="body" maxlength="1000" required placeholder="Write a comment" aria-label="Write a comment">
        <button class="btn" aria-label="Send comment"><x-icon name="send" size="18" /></button>
    </form>
</section>
