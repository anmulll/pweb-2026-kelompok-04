@props([
    'status',
    'label' => null,
])

@php
    $key = strtolower(trim((string) ($status instanceof \BackedEnum ? $status->value : $status)));

    $tone = match ($key) {
        'paid', 'completed', 'active', 'aktif', 'lunas', 'dibayar', 'selesai', 'success' => 'success',
        'processing', 'diproses', 'shipped', 'dikirim' => 'info',
        'pending', 'pending_payment', 'menunggu_pembayaran', 'low_stock', 'upcoming', 'used', 'second' => 'warning',
        'cancelled', 'dibatalkan', 'failed', 'gagal', 'expired', 'kedaluwarsa', 'out_of_stock' => 'danger',
        default => 'neutral',
    };

    $classes = match ($tone) {
        'success' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
        'info' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
        'warning' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
        'danger' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
        default => 'bg-white/[0.06] text-white/60 border-white/15',
    };

    $dotClass = match ($tone) {
        'success' => 'bg-emerald-400',
        'info' => 'bg-sky-400',
        'warning' => 'bg-amber-400',
        'danger' => 'bg-rose-400',
        default => 'bg-white/40',
    };

    $defaultLabel = match ($key) {
        'paid' => 'Dibayar',
        'completed' => 'Selesai',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'pending_payment' => 'Menunggu Pembayaran',
        'pending' => 'Pending',
        'cancelled' => 'Dibatalkan',
        'failed' => 'Gagal',
        'expired' => 'Kedaluwarsa',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        default => ucfirst(str_replace('_', ' ', $key)),
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
    <span>{{ $label ?? $defaultLabel }}</span>
</span>
