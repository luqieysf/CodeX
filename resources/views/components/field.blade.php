@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default'])
@php $id = $name.'-'.\Illuminate\Support\Str::random(5); @endphp
<div>
    <label class="label" for="{{ $id }}">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" {{ $attributes->class('input')->merge(['rows' => 4]) }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->class('input') }}>{{ $slot }}</select>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if(! in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endif {{ $attributes->class('input') }}>
    @endif
    @if ($hint)<p class="mt-1 text-muted text-base">{{ $hint }}</p>@endif
    @error($name)<p class="problem">{{ $message }}</p>@enderror
</div>
