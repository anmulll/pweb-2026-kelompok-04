@props([
    'size' => 'md', // sm, md, lg
    'showText' => true,
    'badge' => null,
])

@php
    $boxClass = match ($size) {
        'sm' => 'h-7 w-7 rounded-lg',
        'lg' => 'h-12 w-12 rounded-2xl',
        default => 'h-8 w-8 rounded-lg',
    };

    $textClass = match ($size) {
        'sm' => 'text-base',
        'lg' => 'text-2xl',
        default => 'text-lg',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <span class="inline-flex {{ $boxClass }} shrink-0 items-center justify-center border border-white/20 bg-white text-black shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="none" class="h-[68%] w-[68%]" aria-hidden="true">
            <rect x="13" y="13.5" width="6" height="13" rx="3" fill="currentColor"/>
            <circle cx="16" cy="8" r="3" fill="currentColor"/>
        </svg>
    </span>

    @if ($showText)
        <span class="{{ $textClass }} font-semibold tracking-tight text-white leading-none">
            iStore
        </span>
    @endif

    @if ($badge)
        <span class="hidden sm:inline-flex items-center rounded-full border border-white/15 bg-white/10 px-2.5 py-0.5 text-[11px] font-medium text-white/80">
            {{ $badge }}
        </span>
    @endif
</span>
