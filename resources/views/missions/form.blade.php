<x-field label="Mission" name="title" :value="$mission?->title" maxlength="100" required />
<x-field label="Details (optional)" name="details" type="textarea" :value="$mission?->details" maxlength="5000" />
<div class="grid gap-4 sm:grid-cols-2">
    <x-field label="Who" name="assignee_id" type="select">
        <option value="">Nobody yet</option>
        @foreach ($members as $member)<option value="{{ $member->id }}" @selected((string) old('assignee_id', $mission?->assignee_id) === (string) $member->id)>{{ $member->name }}</option>@endforeach
    </x-field>
    <x-field label="Due" name="due_at" type="datetime-local" :value="$mission?->due_at?->format('Y-m-d\TH:i')" />
    <x-field label="Priority" name="priority" type="select">
        @foreach (\App\Models\Mission::PRIORITIES as $key => $label)<option value="{{ $key }}" @selected(old('priority', $mission?->priority ?? 'medium') === $key)>{{ $label }}</option>@endforeach
    </x-field>
    <x-field label="Status" name="status" type="select">
        @foreach (\App\Models\Mission::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $mission?->status ?? 'todo') === $key)>{{ $label }}</option>@endforeach
    </x-field>
</div>
