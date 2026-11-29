@extends('layouts.app')

@section('title', 'Profil Saya — iStore')

@section('content')
@php
    $profileUser = $user ?? auth()->user();
    $recentOrders = $profileUser->orders()->with(['items', 'payment'])->latest()->take(5)->get();
    $ordersCount = $profileUser->orders()->count();
    $cartCount = $profileUser->cart?->items()->sum('quantity') ?? 0;
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10 space-y-8" style="animation: fadeIn 0.45s ease-out;">
    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col gap-4 border-b border-white/10 pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div class="space-y-1.5">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-white/50">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <span class="text-white/25">/</span>
                <span class="text-white">Profil</span>
            </nav>

            <h1 class="text-2xl font-medium tracking-tight text-white sm:text-3xl">
                Profil &amp; Ringkasan Akun
            </h1>
            <p class="text-sm text-white/55">
                Dashboard Pembeli — kelola informasi pribadi, alamat pengiriman, dan pantau pesanan Anda.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <x-ui.button href="{{ route('buyer.orders.index') }}" variant="primary" class="h-9 px-4 text-xs">
                <x-ui.icon name="receipt" class="h-3.5 w-3.5" />
                <span>Pesanan Saya ({{ $ordersCount }})</span>
            </x-ui.button>
            <x-ui.button href="{{ route('buyer.cart.index') }}" variant="secondary" class="h-9 px-4 text-xs">
                <x-ui.icon name="shopping-cart" class="h-3.5 w-3.5" />
                <span>Keranjang ({{ $cartCount }})</span>
            </x-ui.button>
        </div>
    </div>

    {{-- Account Overview KPI Strip (Merged from Dashboard) --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <a href="{{ route('buyer.orders.index') }}" class="glass-card rounded-xl p-5 space-y-1.5 block">
            <div class="flex items-center justify-between">
                <span class="text-xs text-white/50">Total Pesanan</span>
                <x-ui.icon name="receipt" class="h-4 w-4 text-white/45" />
            </div>
            <div class="text-2xl font-semibold text-white">{{ $ordersCount }}</div>
            <span class="block text-[11px] text-white/60">Lihat semua pesanan &rarr;</span>
        </a>

        <a href="{{ route('buyer.cart.index') }}" class="glass-card rounded-xl p-5 space-y-1.5 block">
            <div class="flex items-center justify-between">
                <span class="text-xs text-white/50">Item di Keranjang</span>
                <x-ui.icon name="shopping-cart" class="h-4 w-4 text-white/45" />
            </div>
            <div class="text-2xl font-semibold text-white">{{ $cartCount }}</div>
            <span class="block text-[11px] text-white/60">Buka keranjang &rarr;</span>
        </a>

        <div class="rounded-xl border border-white/10 bg-[#0a0a0a] p-5 space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-xs text-white/50">Nomor Telepon</span>
                <x-ui.icon name="phone" class="h-4 w-4 text-white/45" />
            </div>
            <div class="truncate text-base font-medium text-white">{{ $profileUser->phone ?: 'Belum diisi' }}</div>
            <span class="block text-[11px] text-white/45">Bergabung {{ $profileUser->created_at->format('d M Y') }}</span>
        </div>

        <a href="{{ route('catalog.index', ['condition' => 'used']) }}" class="glass-card rounded-xl p-5 space-y-1.5 block">
            <div class="flex items-center justify-between">
                <span class="text-xs text-white/50">Unit Second Terinspeksi</span>
                <x-ui.icon name="shield-check" class="h-4 w-4 text-white/45" />
            </div>
            <div class="text-base font-medium text-white">Grade A / B / C</div>
            <span class="block text-[11px] text-white/60">Lihat katalog second &rarr;</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-500/30 bg-rose-950/40 px-4 py-3 text-xs text-rose-300">
            <p class="font-medium">Mohon periksa kembali data yang dimasukkan:</p>
            <ul class="mt-1.5 list-disc space-y-1 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
        {{-- Left Column: Profile Information Form --}}
        <div class="lg:col-span-7 overflow-hidden rounded-xl border border-white/10 bg-[#0a0a0a]">
            {{-- Account Identity Banner --}}
            <div class="flex items-center gap-4 border-b border-white/10 p-6">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-white text-lg font-semibold text-black">
                    {{ strtoupper(substr($profileUser->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="truncate text-base font-medium text-white">{{ $profileUser->name }}</h2>
                    <p class="truncate text-xs text-white/55">{{ $profileUser->email }}</p>
                </div>
                <span class="ml-auto shrink-0 rounded-full border border-white/15 bg-black px-2.5 py-0.5 text-[11px] font-medium text-white/75">
                    {{ ucfirst($profileUser->role->value ?? $profileUser->role) }}
                </span>
            </div>

            {{-- Form (FR-PROF-01: Email & Role immutable) --}}
            <div class="p-6">
                <h3 class="mb-5 text-sm font-medium text-white">Informasi Pribadi &amp; Alamat</h3>

                <form method="POST" action="{{ route('buyer.profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1.5 block text-xs font-medium text-white/75">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $profileUser->name) }}"
                                required
                                class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white outline-none transition-colors focus:border-white/50"
                            >
                            @error('name')
                                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-medium text-white/50">
                                Email (Tidak dapat diubah)
                            </label>
                            <input
                                type="email"
                                id="email"
                                value="{{ $profileUser->email }}"
                                disabled
                                class="w-full cursor-not-allowed rounded-md border border-white/10 bg-black/60 px-3.5 py-2.5 text-sm text-white/40"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label for="phone" class="mb-1.5 block text-xs font-medium text-white/75">
                                Nomor Telepon
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $profileUser->phone) }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                            >
                            @error('phone')
                                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="default_shipping_address" class="mb-1.5 block text-xs font-medium text-white/75">
                                Alamat Pengiriman Utama
                            </label>
                            <textarea
                                id="default_shipping_address"
                                name="default_shipping_address"
                                rows="3"
                                placeholder="Masukkan alamat pengiriman lengkap"
                                class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                            >{{ old('default_shipping_address', $profileUser->default_shipping_address) }}</textarea>
                            @error('default_shipping_address')
                                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 border-t border-white/10 pt-5">
                        <button
                            type="submit"
                            class="inline-flex h-10 cursor-pointer items-center justify-center gap-2 rounded-md bg-white px-6 text-sm font-medium text-black transition-all hover:bg-neutral-200 active:scale-[0.98]"
                        >
                            <x-ui.icon name="save" class="h-4 w-4" />
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Column: Recent Orders (Merged from Dashboard) --}}
        <div class="lg:col-span-5 overflow-hidden rounded-xl border border-white/10 bg-[#0a0a0a]">
            <div class="flex items-center justify-between border-b border-white/10 px-6 py-4">
                <h2 class="text-sm font-medium text-white">Pesanan Terbaru</h2>
                <a href="{{ route('buyer.orders.index') }}" class="text-xs font-medium text-white/60 hover:text-white transition-colors">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="px-6 py-12 text-center space-y-3">
                    <p class="text-sm font-medium text-white">Belum ada pesanan</p>
                    <p class="text-xs text-white/55">Riwayat transaksi Anda akan tampil di sini setelah melakukan checkout.</p>
                    <div class="pt-2">
                        <x-ui.button href="{{ route('catalog.index') }}" variant="primary" class="h-9 px-4 text-xs">
                            Mulai Belanja
                        </x-ui.button>
                    </div>
                </div>
            @else
                <div class="divide-y divide-white/10">
                    @foreach ($recentOrders as $order)
                        @php
                            $statusVal = $order->status instanceof \BackedEnum ? $order->status->value : (string) $order->status;
                        @endphp
                        <div class="flex items-center justify-between gap-3 px-6 py-4 hover:bg-white/[0.03] transition-colors">
                            <div class="min-w-0 space-y-0.5">
                                <div class="truncate font-mono text-xs font-semibold text-white">{{ $order->order_code }}</div>
                                <div class="text-[11px] text-white/50">
                                    {{ $order->created_at->format('d M Y') }} • {{ $order->items->count() }} item
                                </div>
                                <div class="text-[10px] uppercase tracking-wider text-white/45">
                                    {{ str_replace('_', ' ', $statusVal) }}
                                </div>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1.5">
                                <div class="text-xs font-semibold text-white">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </div>
                                <a href="{{ route('buyer.orders.show', $order) }}" class="rounded border border-white/15 bg-black px-2.5 py-1 text-[11px] font-medium text-white/80 hover:bg-white hover:text-black transition-colors">
                                    Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
