@props([
    'title',
    'subtitle' => null,
])

<div class="relative mb-6 w-full overflow-hidden rounded-xl border border-white/10 bg-[#0a0a0a] p-5 sm:p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-20"
        style="background-image: radial-gradient(rgba(255, 255, 255, 0.16) 1px, transparent 1px); background-size: 24px 24px; mask-image: radial-gradient(ellipse 80% 90% at 100% 0%, #000 20%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 80% 90% at 100% 0%, #000 20%, transparent 100%);"
    ></div>

    <div class="relative z-10 min-w-0 space-y-1">
        <span class="text-[11px] font-medium uppercase tracking-widest text-white/45">
            Konsol Penjual iStore
        </span>
        <h1 class="text-xl sm:text-2xl font-medium tracking-tight text-white truncate">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="text-xs sm:text-sm text-white/55">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @isset($actions)
        <div class="relative z-10 flex flex-wrap items-center gap-2 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
