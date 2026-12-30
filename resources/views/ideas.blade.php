@php $leads = auth()->user()->leads(); @endphp
<x-layout title="Ideas">
    <div id="question" data-live="ideas" class="flex flex-wrap items-center gap-3">
        <div class="min-w-0 flex-1 basis-72"><h1 class="wrap-anywhere">{{ $round->question }}</h1>
            <p class="text-muted">{{ $round->isOpen() ? 'Vote for as many ideas as you like, once each.' : 'Voting ended '.$round->closed_at->diffForHumans().'.' }}</p></div>
        <span class="badge {{ $round->isOpen() ? 'accent-green' : '' }}">{{ $round->isOpen() ? 'Voting is open' : 'Voting has ended' }}</span>
        @if ($leads && $isCurrent)
            <form method="POST" action="{{ route('rounds.toggle', $round) }}" @if($round->isOpen()) data-confirm="End voting and show the winner?" @endif>@csrf @method('PATCH')
                <input type="hidden" name="close" value="{{ $round->isOpen() ? 1 : 0 }}"><button class="btn">{{ $round->isOpen() ? 'End voting' : 'Open voting again' }}</button></form>
        @endif
        @unless ($isCurrent)<a class="btn" href="{{ route('ideas') }}">Go to the current vote</a>@endunless
    </div>

    <div class="grid items-start gap-5 lg:grid-cols-3">
        <div id="ideas" data-live="ideas" class="grid gap-3 lg:col-span-2">
            @if ($winners->count() > 1)<p class="panel accent-amber"><strong class="text-amber">It is a tie</strong> between {{ $winners->pluck('title')->join(', ', ' and ') }}.</p>@endif
            @php $most = max(1, $ideas->max('voters_count') ?? 1); @endphp
            @forelse ($ideas as $idea)
                @php
                    $voted = $idea->voters->contains(auth()->id());
                    $wins = $winners->contains($idea);
                    $mine = $idea->user_id === auth()->id();
                    $frozen = $idea->voters->where('id', '!=', auth()->id())->isNotEmpty();
                @endphp
                <article @class(['panel flex gap-4', 'accent-amber' => $wins])>
                    <form method="POST" action="{{ route('ideas.vote', $idea) }}" data-quick>@csrf
                        <input type="hidden" name="vote" value="{{ $voted ? 0 : 1 }}">
                        <button class="vote" aria-pressed="{{ $voted ? 'true' : 'false' }}" aria-label="{{ $voted ? 'Take back my vote for' : 'Vote for' }} {{ $idea->title }}, {{ $idea->voters_count }} votes" @disabled(! $round->isOpen())><x-icon name="arrow-right" class="-rotate-90" size="20" />{{ $idea->voters_count }}</button>
                    </form>
                    <div class="min-w-0 flex-1">
                        <h2 class="flex flex-wrap items-center gap-2 wrap-anywhere">{{ $idea->title }} @if($wins)<span class="badge accent-amber"><x-icon name="trophy" size="15" />{{ $winners->count() > 1 ? 'Tied' : 'Winner' }}</span>@endif</h2>
                        <p class="wrap-anywhere">{{ $idea->description }}</p>
                        <progress class="meter my-2.5" max="{{ $most }}" value="{{ $idea->voters_count }}" aria-hidden="true"></progress>
                        <div class="flex flex-wrap items-center gap-2 text-muted">
                            <x-avatar :user="$idea->user" small /><span class="flex-1">{{ $idea->user?->name ?? 'Former member' }}</span>
                            @if ($wins && $idea->mission_id)<a class="btn btn-small" href="{{ route('missions.show', $idea->mission_id) }}">Open the mission</a>
                            @elseif ($wins && $leads)<form method="POST" action="{{ route('ideas.mission', $idea) }}">@csrf<button class="btn btn-small btn-main">Make it a mission</button></form>@endif
                            @if ($round->isOpen())
                                @if ($mine && ! $frozen)
                                    <details class="contents"><summary class="btn btn-small btn-quiet list-none">Edit</summary>
                                        <form method="POST" action="{{ route('ideas.update', $idea) }}" class="mt-3 grid w-full basis-full gap-3">@csrf @method('PUT')
                                            <input class="input" name="title" value="{{ $idea->title }}" maxlength="100" required aria-label="Idea"><textarea class="input" name="description" rows="3" maxlength="500" required aria-label="Why">{{ $idea->description }}</textarea><button class="btn justify-self-start">Save</button></form></details>
                                @endif
                                @if ($mine || $leads)<form method="POST" action="{{ route('ideas.update', $idea) }}" data-quick data-confirm="Remove this idea and its votes?">@csrf @method('DELETE')<button class="icon-btn icon-btn-small" aria-label="Remove idea"><x-icon name="trash-2" size="16" /></button></form>@endif
                            @endif
                        </div>
                    </div>
                </article>
            @empty <p class="empty">No ideas yet. Add the first one.</p> @endforelse
        </div>
        <div class="grid gap-5">
            @if ($isCurrent && $round->isOpen())
                <form method="POST" action="{{ route('ideas') }}" class="panel accent-magenta grid gap-4">@csrf
                    <h2>Add an idea</h2>
                    <x-field label="Idea" name="title" maxlength="100" required />
                    <x-field label="Why is it good?" name="description" type="textarea" maxlength="500" required />
                    <button class="btn btn-main">Add idea</button>
                </form>
            @endif
            @if ($leads && $isCurrent)
                <form method="POST" action="{{ route('rounds.store') }}" class="panel accent-amber grid gap-4" data-confirm="Start a new vote? This one ends and is kept under past votes.">@csrf
                    <h2>Ask something new</h2>
                    <x-field label="Question" name="question" maxlength="120" required />
                    <button class="btn justify-self-start">Start a new vote</button>
                </form>
            @endif
            @if ($past->isNotEmpty())
                <section class="panel accent-violet"><h2>Past votes</h2><div class="grid gap-2">
                    @foreach ($past as $old)<a class="row" href="{{ route('ideas', ['round' => $old->id]) }}"><span class="min-w-0 flex-1"><strong class="block">{{ $old->question }}</strong><span class="text-muted">{{ $old->ideas_count }} {{ Str::plural('idea', $old->ideas_count) }}, {{ $old->created_at->format('j M Y') }}</span></span><x-icon name="arrow-right" size="18" /></a>@endforeach
                </div></section>
            @endif
        </div>
    </div>
</x-layout>
