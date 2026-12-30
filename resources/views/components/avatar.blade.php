@props(['user' => null, 'small' => false, 'dot' => false])
@php $tone = ['cyan', 'magenta', 'green', 'amber', 'violet', 'red'][($user?->id ?? 0) % 6]; @endphp
<span {{ $attributes->class(['avatar', 'avatar-small' => $small, "accent-$tone"]) }} title="{{ $user?->name ?? 'Former member' }}" @if($dot && $user) data-person="{{ $user->id }}" @endif>{{ $user?->initials() ?? '?' }}</span>
