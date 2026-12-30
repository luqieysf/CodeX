<x-layout :title="$mission->title">
    <div class="flex flex-wrap items-center gap-3">
        <a class="icon-btn" href="{{ route('missions') }}" aria-label="Back to missions"><x-icon name="arrow-left" /></a>
        <div id="heading" data-live="missions" class="min-w-0 flex-1 basis-64">
            <h1 class="wrap-anywhere">{{ $mission->title }}</h1>
            <p class="flex flex-wrap items-center gap-2 text-muted">
                <span class="badge accent-cyan">{{ \App\Models\Mission::STATUSES[$mission->status] }}</span>
                <span class="badge badge-{{ $mission->priority }}">{{ ucfirst($mission->priority) }} priority</span>
                @if ($mission->isOpen() && $mission->due_at)<span @class(['late' => $mission->isOverdue()])>{{ $mission->dueLabel() }}</span>@endif
                <span>{{ $mission->assignee ? 'With '.$mission->assignee->name : 'Nobody has this yet' }}</span>
            </p>
        </div>
        @if ($mission->removableBy(auth()->user()))
            <form method="POST" action="{{ route('missions.show', $mission) }}" data-confirm="Delete this mission, its steps and its comments?">@csrf @method('DELETE')<button class="btn btn-danger"><x-icon name="trash-2" size="18" />Delete</button></form>
        @endif
    </div>
    <div class="grid items-start gap-5 lg:grid-cols-2">
        <form method="POST" action="{{ route('missions.show', $mission) }}" class="panel grid gap-4">@csrf @method('PUT')
            <h2>Details</h2>
            @include('missions.form')
            <div class="flex flex-wrap items-center justify-between gap-3"><button class="btn btn-main">Save changes</button><span class="text-muted">Added by {{ $mission->user?->name ?? 'a former member' }} on {{ $mission->created_at->format('j M') }}</span></div>
        </form>
        <div class="grid gap-5">
            <section class="panel accent-green">
                <h2>Steps</h2>
                <div id="steps" data-live="missions" class="grid gap-2">
                    @if ($mission->steps->isNotEmpty())
                        <progress class="meter" max="{{ $mission->steps->count() }}" value="{{ $mission->steps->where('done', true)->count() }}" aria-label="Steps done"></progress>
                    @endif
                    @forelse ($mission->steps as $step)
                        <div class="row">
                            <form method="POST" action="{{ route('steps.tick', [$mission, $step->id]) }}" data-quick class="flex min-w-0 flex-1">@csrf @method('PATCH')
                                <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-3"><input type="checkbox" class="check" name="done" value="1" @checked($step->done) data-send><span @class(['wrap-anywhere', 'text-muted line-through' => $step->done])>{{ $step->text }}</span></label>
                            </form>
                            <form method="POST" action="{{ route('steps.remove', [$mission, $step->id]) }}" data-quick>@csrf @method('DELETE')<button class="icon-btn icon-btn-small" aria-label="Remove step"><x-icon name="x" size="16" /></button></form>
                        </div>
                    @empty <p class="empty">Break the mission into small steps.</p> @endforelse
                </div>
                <form method="POST" action="{{ route('steps.store', $mission) }}" data-quick data-clear class="mt-3 flex gap-2">@csrf
                    <input class="input" name="text" maxlength="140" required placeholder="Add a step" aria-label="Add a step"><button class="btn" aria-label="Add step"><x-icon name="plus" size="18" /></button></form>
            </section>
            <x-comments :comments="$mission->comments" :action="route('missions.comment', $mission)" part="missions" />
        </div>
    </div>
</x-layout>
