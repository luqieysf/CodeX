@use('App\Models\Mission')
<x-layout title="Missions">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1>Missions</h1>
        <button type="button" class="btn btn-main" data-open="new-mission"><x-icon name="plus" size="18" />Add mission</button>
    </div>

    <form method="GET" class="flex flex-wrap items-center gap-2" data-filters>
        <input class="input flex-1 basis-52" type="search" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="Find a mission" aria-label="Find a mission">
        <select class="input w-auto max-sm:flex-1" name="person" aria-label="Who">
            <option value="">Everyone</option><option value="nobody" @selected($filters['person'] === 'nobody')>Nobody yet</option>
            @foreach ($members as $member)<option value="{{ $member->id }}" @selected($filters['person'] === (string) $member->id)>{{ $member->name }}</option>@endforeach
        </select>
        <select class="input w-auto max-sm:flex-1" name="priority" aria-label="Priority">
            <option value="">Any priority</option>
            @foreach (Mission::PRIORITIES as $key => $label)<option value="{{ $key }}" @selected($filters['priority'] === $key)>{{ $label }}</option>@endforeach
        </select>
        <label class="flex items-center gap-2 px-1"><input type="checkbox" class="check" name="late" value="1" @checked($filters['late'])> Late only</label>
        <button class="btn">Show</button>
        @if ($filtering)<a class="btn btn-quiet" href="{{ route('missions') }}">Clear</a>@endif
    </form>

    <div id="board" class="board" data-live="missions" data-board>
        @foreach (Mission::STATUSES as $status => $label)
            @php $cards = $missions->get($status, collect()); $tone = ['todo' => 'cyan', 'doing' => 'amber', 'done' => 'green', 'cancelled' => 'violet'][$status]; @endphp
            <section class="column accent-{{ $tone }}" data-status="{{ $status }}" aria-label="{{ $label }}">
                <h2 class="mb-3 flex justify-between text-(--accent)"><span>{{ $label }}</span><span>{{ $cards->count() }}</span></h2>
                @forelse ($cards as $mission)
                    @php $steps = $mission->steps; @endphp
                    <article class="card accent-{{ ['high' => 'red', 'medium' => 'amber', 'low' => 'green'][$mission->priority] }}" data-card="{{ route('missions.move', $mission) }}">
                        <a href="{{ route('missions.show', $mission) }}" class="block text-lg leading-tight font-bold wrap-anywhere hover:text-cyan" draggable="false">{{ $mission->title }}</a>
                        <p class="mt-1 flex flex-wrap items-center gap-x-3 text-muted">
                            @if ($status === 'done')<span>Done {{ $mission->completed_at?->format('j M') }}</span>
                            @elseif ($mission->due_at)<span @class(['flex items-center gap-1', 'late' => $mission->isOverdue()])><x-icon name="clock" size="15" />{{ $mission->dueLabel() }}</span>@endif
                            @if ($steps->isNotEmpty())<span class="flex items-center gap-1"><x-icon name="list-checks" size="15" />{{ $steps->where('done', true)->count() }}/{{ $steps->count() }}</span>@endif
                            @if ($mission->comments_count)<span class="flex items-center gap-1"><x-icon name="message-square" size="15" />{{ $mission->comments_count }}</span>@endif
                        </p>
                        <div class="mt-2.5 flex items-center gap-2">
                            @if ($mission->assignee)<x-avatar :user="$mission->assignee" small dot />@endif
                            <span class="badge">{{ Mission::PRIORITIES[$mission->priority] }}</span>
                            <select class="move ml-auto" aria-label="Move {{ $mission->title }}" data-move>
                                @foreach (Mission::STATUSES as $key => $name)<option value="{{ $key }}" @selected($key === $status)>{{ $name }}</option>@endforeach
                            </select>
                        </div>
                    </article>
                @empty <p class="empty">{{ $filtering ? 'No matches' : 'Empty' }}</p> @endforelse
            </section>
        @endforeach
    </div>

    <x-window id="new-mission" title="Add a mission">
        <form method="POST" action="{{ route('missions') }}" class="grid gap-4">@csrf
            <input type="hidden" name="_window" value="new-mission">
            @include('missions.form', ['mission' => null])
            <button class="btn btn-main">Add mission</button>
        </form>
    </x-window>
</x-layout>
