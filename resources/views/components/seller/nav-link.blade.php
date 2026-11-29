@props([
    'href' => '#',
    'active' => false,
    'icon' => null,
])

@php
    $classes = $active
        ? 'flex items-center gap-3 rounded-md px-3.5 py-2.5 text-sm font-medium text-black bg-white transition-colors'
        : 'flex items-center gap-3 rounded-md px-3.5 py-2.5 text-sm font-normal text-white/60 hover:text-white hover:bg-white/[0.06] transition-colors';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes, 'aria-current' => $active ? 'page' : null]) }}>
    @if ($icon)
        <x-ui.icon :name="$icon" class="h-4 w-4 shrink-0 {{ $active ? 'text-black' : 'text-white/50' }}" />
    @else
        <span class="h-1.5 w-1.5 rounded-full {{ $active ? 'bg-black' : 'bg-white/30' }}"></span>
    @endif
    <span>{{ $slot }}</span>
</a>
