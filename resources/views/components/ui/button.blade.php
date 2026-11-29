@props([
    'variant' => 'primary', // primary, white, secondary, danger, success, muted
    'type' => 'button',
    'href' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md font-medium text-sm px-4 py-2 transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/40 focus-visible:ring-offset-2 focus-visible:ring-offset-black disabled:opacity-50 disabled:pointer-events-none active:scale-[0.98] cursor-pointer';
    $variants = [
        'primary' => 'bg-white text-black hover:bg-neutral-200 shadow-sm',
        'white' => 'btn-primary-gradient text-black hover:scale-[1.02] shadow-lg',
        'secondary' => 'border border-white/15 bg-white/[0.04] text-white hover:bg-white/10 hover:border-white/25',
        'danger' => 'border border-rose-500/30 bg-rose-600 text-white hover:bg-rose-500',
        'success' => 'border border-emerald-500/30 bg-emerald-600 text-white hover:bg-emerald-500',
        'muted' => 'bg-transparent text-white/60 hover:bg-white/10 hover:text-white',
    ];
    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
