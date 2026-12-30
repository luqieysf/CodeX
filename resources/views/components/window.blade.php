@props(['id', 'title'])
<dialog id="{{ $id }}" class="window" aria-label="{{ $title }}" @if(old('_window') === $id) data-reopen @endif>
    <div class="mb-4 flex items-center justify-between gap-4">
        <h2 class="text-cyan">{{ $title }}</h2>
        <button type="button" class="icon-btn icon-btn-small" data-close aria-label="Close"><x-icon name="x" size="18" /></button>
    </div>
    {{ $slot }}
</dialog>
