<x-layout title="Home">
    <section class="panel">
        <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
            <div class="min-w-0 flex-1 basis-72">
                <h1>Welcome back, <span class="text-cyan">{{ Str::before(auth()->user()->name, ' ') }}</span></h1>
                <p class="text-muted">{{ $team->name }}@if($team->motto). {{ $team->motto }}@endif</p>
            </div>
            <div class="basis-72 max-sm:flex-1" id="progress" data-live="missions">
                @php $all = $open + $done; @endphp
                <p class="mb-1 flex justify-between"><span>Missions finished</span><strong class="text-green">{{ $done }} of {{ $all }}</strong></p>
                <progress class="meter" max="{{ max(1, $all) }}" value="{{ $done }}" aria-label="Missions finished"></progress>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4" id="numbers" data-live="missions">
        <a class="stat accent-cyan" href="{{ route('missions') }}"><b>{{ $open }}</b><span>Open missions</span></a>
        <a class="stat accent-amber" href="{{ route('missions') }}"><b>{{ $thisWeek }}</b><span>Due in 7 days</span></a>
        <a class="stat accent-red" href="{{ route('missions', ['late' => 1]) }}"><b>{{ $overdue }}</b><span>Late</span></a>
        <a class="stat accent-green" href="{{ route('missions') }}"><b>{{ $done }}</b><span>Done</span></a>
    </div>

    <div class="grid items-start gap-5 lg:grid-cols-3">
        <div class="grid gap-5 lg:col-span-2">
            <section class="panel">
                <h2>My missions</h2>
                <div id="mine" data-live="missions" class="grid gap-2">
                    @forelse ($mine as $mission)
                        <a href="{{ route('missions.show', $mission) }}" class="row">
                            <span class="min-w-0 flex-1"><strong class="block truncate">{{ $mission->title }}</strong>
                                <span @class(['text-muted' => ! $mission->isOverdue(), 'late' => $mission->isOverdue()])>{{ $mission->dueLabel() ?? 'No due date' }}@if($mission->steps->isNotEmpty()), {{ $mission->steps->where('done', true)->count() }} of {{ $mission->steps->count() }} steps @endif</span></span>
                            <span class="badge badge-{{ $mission->priority }}">{{ ucfirst($mission->priority) }}</span>
                        </a>
                    @empty <p class="empty">Nothing is assigned to you. <a class="text-cyan underline" href="{{ route('missions', ['person' => 'nobody']) }}">See what is free</a></p> @endforelse
                </div>
            </section>
            <section class="panel accent-amber">
                <div id="vote" data-live="ideas">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h2>{{ $round->question }}</h2>
                        <span class="badge {{ $round->isOpen() ? 'accent-green' : '' }}">{{ $round->isOpen() ? 'Voting is open' : 'Voting has ended' }}</span>
                    </div>
                    @php $most = max(1, $ideas->max('voters_count') ?? 1); @endphp
                    <div class="grid gap-3">
                        @forelse ($ideas as $idea)
                            <div><p class="flex justify-between gap-3"><span class="truncate">{{ $idea->title }} @if($winners->contains($idea))<strong class="text-amber">Winner</strong>@endif</span><strong>{{ $idea->voters_count }}</strong></p>
                                <progress class="meter" max="{{ $most }}" value="{{ $idea->voters_count }}" aria-label="Votes for {{ $idea->title }}"></progress></div>
                        @empty <p class="empty">No ideas yet.</p> @endforelse
                    </div>
                </div>
                <a class="btn mt-4" href="{{ route('ideas') }}">Go to ideas</a>
            </section>
            <section class="panel accent-green">
                <h2>Newest files</h2>
                <div id="newest" data-live="files" class="grid gap-2 sm:grid-cols-2">
                    @forelse ($files as $file)
                        <a class="row" href="{{ route('files.show', $file) }}"><span class="badge accent-green">{{ $file->latestVersion?->ending() }}</span><strong class="truncate">{{ $file->name }}</strong></a>
                    @empty <p class="empty sm:col-span-2">No files yet.</p> @endforelse
                </div>
            </section>
        </div>
        <div class="grid gap-5">
            <section class="panel accent-violet">
                <h2>Team</h2>
                <div id="people" data-live="team" class="grid gap-2">
                    @foreach ($members as $member)
                        <div class="flex items-center gap-3"><x-avatar :user="$member" dot /><span class="min-w-0 flex-1 truncate">{{ $member->name }}</span>@if($team->leader_id === $member->id)<span class="badge accent-amber">Leader</span>@endif</div>
                    @endforeach
                </div>
            </section>
            <section class="panel accent-magenta"><h2>Latest activity</h2><div id="activity" data-live="*"><x-activity :activities="$activities" /></div></section>
        </div>
    </div>
</x-layout>
