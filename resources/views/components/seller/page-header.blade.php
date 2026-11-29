@props([
    'title',
    'subtitle' => null,
])

<div class="w-full rounded-xl border border-white/10 bg-[#0a0a0a] p-5 sm:p-7 mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0 space-y-1">
        <span class="text-[11px] font-medium uppercase tracking-widest text-white/50">
            Konsol Penjual iStore
        </span>
        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white truncate">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="text-xs sm:text-sm text-white/60">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
