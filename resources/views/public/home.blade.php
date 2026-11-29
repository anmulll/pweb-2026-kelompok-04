<x-layouts.app title="iStore — Retailer Independen Perangkat Apple Baru & Second Terinspeksi">
    @php
        $promoList = $promotions ?? collect();
        $categoryList = $categories ?? collect();
        $productList = $featuredProducts ?? collect();

        $showcaseItems = $productList->take(4)->values()->map(function ($p) {
            $grade = $p->condition_grade
                ? (is_object($p->condition_grade) ? $p->condition_grade->value : $p->condition_grade)
                : null;

            return [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category->name ?? 'Apple',
                'model' => $p->model,
                'storage' => $p->storage,
                'color' => $p->color,
                'price_formatted' => 'Rp ' . number_format($p->price, 0, ',', '.'),
                'is_used' => method_exists($p, 'isUsed') ? $p->isUsed() : false,
                'grade' => $grade,
                'battery_health' => $p->battery_health,
                'stock' => $p->stock,
                'image' => $p->imageUrl() ?? asset('storage/products/iphone-15-pro-max.jpg'),
                'url' => route('products.show', $p->id),
            ];
        });

        $media = app(\App\Services\MediaStorageService::class);
        $categoryThumbnails = [
            'iphone' => $media->url('products/iphone-15-pro-max.jpg') ?? asset('storage/products/iphone-15-pro-max.jpg'),
            'macbook' => $media->url('products/macbook-pro-14.jpg') ?? asset('storage/products/macbook-pro-14.jpg'),
            'ipad' => $media->url('products/ipad-air-m2.jpg') ?? asset('storage/products/ipad-air-m2.jpg'),
            'apple-watch' => $media->url('products/apple-watch-s9.jpg') ?? asset('storage/products/apple-watch-s9.jpg'),
            'airpods' => $media->url('products/airpods-pro-2.jpg') ?? asset('storage/products/airpods-pro-2.jpg'),
        ];
    @endphp

    <div class="bg-black text-white">
        {{-- 1. FULL-VIEWPORT INTERACTIVE HERO SECTION (1 Halaman Penuh, Tidak Terpotong) --}}
        <section
            id="hero-stage"
            class="relative flex min-h-[calc(100vh-4rem)] flex-col items-center justify-center overflow-hidden px-4 py-12 sm:px-6"
            style="animation: fadeIn 0.6s ease-out;"
        >
            {{-- Subtle Architectural Monochrome Dot Grid + Cursor Glow --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 opacity-35"
                style="background-image: radial-gradient(rgba(255, 255, 255, 0.16) 1px, transparent 1px); background-size: 28px 28px; mask-image: radial-gradient(ellipse 70% 60% at 50% 45%, #000 35%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 45%, #000 35%, transparent 100%);"
            ></div>
            <div
                id="hero-cursor-glow"
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-500"
                style="background: radial-gradient(460px circle at var(--hx, 50%) var(--hy, 45%), rgba(255, 255, 255, 0.07), transparent 65%);"
            ></div>

            <div class="relative z-10 mx-auto flex w-full max-w-4xl flex-col items-center text-center">
                {{-- Interactive Mode Switcher Pill (Unit Baru vs Second Terinspeksi) --}}
                <div class="mb-7 inline-flex items-center rounded-full border border-white/15 bg-[#0a0a0a]/90 p-1 backdrop-blur-md" role="tablist" aria-label="Pilih fokus perangkat">
                    <button
                        type="button"
                        data-hero-mode="all"
                        class="hero-mode-btn cursor-pointer rounded-full bg-white px-3.5 py-1.5 text-xs font-medium text-black transition-all"
                        aria-selected="true"
                    >
                        Semua Unit
                    </button>
                    <button
                        type="button"
                        data-hero-mode="new"
                        class="hero-mode-btn cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium text-white/60 transition-all hover:text-white"
                        aria-selected="false"
                    >
                        Perangkat Baru
                    </button>
                    <button
                        type="button"
                        data-hero-mode="used"
                        class="hero-mode-btn cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium text-white/60 transition-all hover:text-white"
                        aria-selected="false"
                    >
                        Second Terinspeksi
                    </button>
                </div>

                {{-- Architectural Monochrome Headline --}}
                <h1 id="hero-title" class="hero-headline mb-5 max-w-3xl text-4xl font-medium leading-[1.1] sm:text-6xl lg:text-[4.25rem]">
                    Perangkat Apple Baru &amp; Second,<br class="hidden sm:inline">
                    Jujur Soal Kondisi
                </h1>

                {{-- Dynamic Subtitle --}}
                <p id="hero-subtitle" class="mb-8 max-w-2xl text-sm leading-relaxed text-white/60 sm:text-base md:text-lg">
                    Toko independen untuk iPhone, MacBook, iPad, Apple Watch, dan AirPods. Pilih unit baru bergaransi atau unit second dengan laporan kondisi fisik dan kesehatan baterai yang jelas.
                </p>

                {{-- Interactive Quick Search Input right in Hero --}}
                <form action="{{ route('catalog.index') }}" method="GET" class="mb-7 w-full max-w-xl">
                    <div class="flex items-center gap-2 rounded-xl border border-white/15 bg-[#0a0a0a]/90 p-1.5 shadow-xl backdrop-blur-md transition-colors focus-within:border-white/40">
                        <span class="pl-3 text-white/45">
                            <x-ui.icon name="search" class="h-4 w-4" />
                        </span>
                        <input
                            type="text"
                            name="search"
                            placeholder="Cari iPhone 15 Pro, MacBook Air M1, iPad..."
                            class="w-full bg-transparent py-2 text-sm text-white placeholder-white/40 outline-none"
                        >
                        <button
                            type="submit"
                            class="btn-primary-gradient inline-flex h-9 shrink-0 cursor-pointer items-center justify-center rounded-lg px-4 text-xs font-medium text-black transition-all hover:scale-[1.02] active:scale-[0.98] sm:px-5 sm:text-sm"
                        >
                            Cari
                        </button>
                    </div>
                </form>

                {{-- Primary & Secondary Actions --}}
                <div class="flex w-full flex-col items-stretch justify-center gap-2.5 sm:w-auto sm:flex-row sm:items-center sm:gap-3.5">
                    <a
                        id="hero-primary-cta"
                        href="{{ route('catalog.index') }}"
                        class="btn-primary-gradient inline-flex h-11 sm:h-12 items-center justify-center gap-2 rounded-lg px-7 sm:px-8 text-sm font-medium text-black shadow-lg transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] sm:text-base"
                    >
                        <span id="hero-primary-cta-label">Jelajahi Katalog</span>
                        <x-ui.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a
                        href="{{ route('catalog.index', ['condition' => 'used']) }}"
                        class="inline-flex h-11 sm:h-12 items-center justify-center gap-2 rounded-lg border border-white/15 bg-white/[0.04] px-6 text-sm font-medium text-white transition-all duration-200 hover:bg-white/10 hover:border-white/25 active:scale-[0.98] sm:text-base"
                    >
                        Unit Second Terinspeksi
                    </a>
                </div>

                {{-- Dynamic Live Key Proof Points --}}
                <div id="hero-highlights" class="mt-10 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs text-white/50">
                    <span class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="shield-check" class="h-3.5 w-3.5 text-white/75" />
                        <span id="hero-point-1">Dicek 32 Titik</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="credit-card" class="h-3.5 w-3.5 text-white/75" />
                        <span id="hero-point-2">Pembayaran DOKU Otomatis</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="lock" class="h-3.5 w-3.5 text-white/75" />
                        <span id="hero-point-3">Garansi Toko 1 Bulan</span>
                    </span>
                </div>
            </div>

            {{-- Smooth Scroll Cue to Showcase Below --}}
            @if ($showcaseItems->isNotEmpty())
                <a
                    href="#pratinjau-produk"
                    class="relative z-10 mt-10 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.03] px-4 py-1.5 text-xs text-white/55 transition-colors hover:border-white/25 hover:text-white"
                >
                    <span>Lihat Pratinjau Produk</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-bounce" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                </a>
            @endif
        </section>

        {{-- 1B. INTERACTIVE FLAGSHIP DEVICE STAGE (Terpisah Penuh di Bawah Hero) --}}
        @if ($showcaseItems->isNotEmpty())
            @php $firstItem = $showcaseItems->first(); @endphp
            <section id="pratinjau-produk" class="border-t border-white/10 bg-[#050505] py-16 sm:py-20">
                <div class="mx-auto max-w-5xl px-4 sm:px-6">
                    <div class="mb-8 text-center space-y-1.5">
                        <h2 class="text-2xl font-medium tracking-tight text-white sm:text-3xl">Pratinjau Perangkat Unggulan</h2>
                        <p class="text-sm text-white/55">Pilih perangkat di bawah untuk melihat spesifikasi dan harga secara instan</p>
                    </div>

                    <div class="relative w-full">
                        {{-- Subtle Neutral Top Reflection Line --}}
                        <div class="pointer-events-none absolute -top-px left-1/2 h-px w-2/3 -translate-x-1/2 bg-gradient-to-r from-transparent via-white/35 to-transparent"></div>

                        <div class="overflow-hidden rounded-xl border border-white/10 bg-[#0a0a0a] shadow-2xl">
                            <div class="grid items-stretch lg:grid-cols-12">
                                {{-- Left: Active Device Studio Photo --}}
                                <div class="relative aspect-[16/11] overflow-hidden bg-black lg:col-span-7 lg:aspect-auto lg:min-h-[380px] border-b border-white/10 lg:border-b-0 lg:border-r">
                                    <img
                                        id="stage-image"
                                        src="{{ $firstItem['image'] }}"
                                        alt="{{ $firstItem['name'] }}"
                                        class="h-full w-full object-cover transition-opacity duration-300"
                                    >
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent"></div>
                                    <div class="absolute left-4 top-4 flex flex-wrap items-center gap-2">
                                        <span id="stage-condition" class="rounded-full border border-white/20 bg-black/75 px-3 py-1 text-[11px] font-medium text-white backdrop-blur-sm">
                                            {{ $firstItem['is_used'] ? 'Second Terinspeksi' . ($firstItem['grade'] ? ' • Grade ' . $firstItem['grade'] : '') : 'Perangkat Baru' }}
                                        </span>
                                        <span id="stage-bh" class="{{ $firstItem['is_used'] && $firstItem['battery_health'] ? '' : 'hidden' }} rounded-full border border-emerald-500/30 bg-black/75 px-3 py-1 text-[11px] font-medium text-emerald-300 backdrop-blur-sm">
                                            {{ $firstItem['battery_health'] ? 'Battery Health ' . $firstItem['battery_health'] . '%' : '' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Right: Live Specs & Interactive Device Switcher --}}
                                <div class="flex flex-col justify-between p-5 sm:p-8 lg:col-span-5">
                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between text-xs text-white/50">
                                            <span id="stage-category" class="uppercase tracking-widest">{{ $firstItem['category'] }}</span>
                                            <span id="stage-stock">Stok: {{ $firstItem['stock'] }} unit</span>
                                        </div>

                                        <h3 id="stage-name" class="text-xl font-semibold tracking-tight text-white sm:text-2xl">
                                            {{ $firstItem['name'] }}
                                        </h3>

                                        <p id="stage-specs" class="text-sm text-white/60">
                                            {{ collect([$firstItem['model'], $firstItem['storage'], $firstItem['color']])->filter()->implode(' • ') }}
                                        </p>

                                        <div class="border-t border-white/10 pt-4">
                                            <span class="block text-xs text-white/45">Harga</span>
                                            <span id="stage-price" class="text-2xl font-semibold tracking-tight text-white">
                                                {{ $firstItem['price_formatted'] }}
                                            </span>
                                        </div>

                                        <div class="pt-1">
                                            <a
                                                id="stage-link"
                                                href="{{ $firstItem['url'] }}"
                                                class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-md bg-white px-5 text-sm font-medium text-black transition-all hover:bg-neutral-200 active:scale-[0.98]"
                                            >
                                                Lihat Detail Perangkat
                                                <x-ui.icon name="arrow-right" class="h-3.5 w-3.5" />
                                            </a>
                                        </div>
                                    </div>

                                    {{-- Switcher Controls --}}
                                    @if ($showcaseItems->count() > 1)
                                        <div class="mt-6 border-t border-white/10 pt-4">
                                            <span class="mb-2.5 block text-[11px] uppercase tracking-wider text-white/45">
                                                Pilih Pratinjau Cepat
                                            </span>
                                            <div class="grid grid-cols-2 gap-2">
                                                @foreach ($showcaseItems as $idx => $item)
                                                    <button
                                                        type="button"
                                                        class="stage-tab cursor-pointer truncate rounded-md border px-3 py-2 text-left text-xs transition-all {{ $idx === 0 ? 'border-white bg-white text-black font-medium' : 'border-white/10 bg-black text-white/60 hover:border-white/25 hover:text-white' }}"
                                                        data-stage-index="{{ $idx }}"
                                                        aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}"
                                                    >
                                                        {{ $item['model'] ?: $item['name'] }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- 2. STORE STANDARDS (Clean Hairline Spec Bar) --}}
        <section class="border-y border-white/10 bg-[#050505]">
            <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-white/10 px-4 sm:px-6 md:grid-cols-3 md:divide-x md:divide-y-0">
                <div class="py-8 md:pr-8">
                    <div class="flex items-center gap-2.5 text-white">
                        <x-ui.icon name="shield-check" class="h-4 w-4 text-white/75" />
                        <h3 class="text-sm font-medium">Dicek 32 Titik Sebelum Dijual</h3>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-white/55">
                        Setiap unit second dicatat kondisi fisiknya satu per satu—mulai dari grade bodi, kesehatan baterai asli, hingga kelengkapan paket.
                    </p>
                </div>
                <div class="py-8 md:px-8">
                    <div class="flex items-center gap-2.5 text-white">
                        <x-ui.icon name="lock" class="h-4 w-4 text-white/75" />
                        <h3 class="text-sm font-medium">Stok Akurat Saat Checkout</h3>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-white/55">
                        Ketersediaan stok langsung diamankan begitu pesanan dibuat, sehingga unit terbatas tidak terbeli ganda.
                    </p>
                </div>
                <div class="py-8 md:pl-8">
                    <div class="flex items-center gap-2.5 text-white">
                        <x-ui.icon name="credit-card" class="h-4 w-4 text-white/75" />
                        <h3 class="text-sm font-medium">Konfirmasi Pembayaran Otomatis</h3>
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-white/55">
                        Pembayaran melalui DOKU terkonfirmasi otomatis tanpa perlu kirim bukti transfer manual, lalu pesanan langsung diproses.
                    </p>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-7xl space-y-20 px-4 py-20 sm:px-6">
            {{-- 3. ACTIVE CATEGORIES (Balanced 3x2 Editorial Retail Grid) --}}
            @if ($categoryList->isNotEmpty())
                @php
                    $categoryMeta = [
                        'iphone' => ['desc' => 'Seri Pro & reguler, baru dan second', 'icon' => 'smartphone'],
                        'macbook' => ['desc' => 'MacBook Air & Pro Apple Silicon', 'icon' => 'cpu'],
                        'ipad' => ['desc' => 'Tablet ringan untuk kerja & kreatif', 'icon' => 'grid'],
                        'apple-watch' => ['desc' => 'Pelacak kesehatan & aktivitas harian', 'icon' => 'shield-check'],
                        'airpods' => ['desc' => 'Audio nirkabel dengan ANC', 'icon' => 'sparkles'],
                        'aksesori' => ['desc' => 'Charger, kabel & pelindung original', 'icon' => 'package'],
                    ];
                @endphp
                <section class="space-y-6">
                    <div class="flex flex-wrap items-end justify-between gap-2">
                        <div>
                            <h2 class="text-2xl font-medium tracking-tight text-white">Kategori Perangkat</h2>
                            <p class="mt-1 text-sm text-white/55">Pilih kategori perangkat Apple yang sedang Anda cari</p>
                        </div>
                        <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-white/60 hover:text-white transition-colors">
                            <span>Lihat semua katalog</span>
                            <x-ui.icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($categoryList as $category)
                            @php
                                $catThumb = $categoryThumbnails[$category->slug] ?? null;
                                $meta = $categoryMeta[$category->slug] ?? ['desc' => 'Pilihan perangkat Apple original', 'icon' => 'package'];
                            @endphp
                            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                               class="group glass-card flex items-center gap-4 rounded-xl p-4 sm:p-5">
                                <div class="flex h-20 w-20 sm:h-24 sm:w-24 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-white/10 bg-black">
                                    @if ($catThumb)
                                        <img
                                            src="{{ $catThumb }}"
                                            alt="{{ $category->name }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        >
                                    @else
                                        <x-ui.icon :name="$meta['icon']" class="h-7 w-7 text-white/45 transition-colors group-hover:text-white/80" />
                                    @endif
                                </div>

                                <div class="flex min-w-0 flex-1 flex-col justify-between self-stretch py-0.5">
                                    <div class="space-y-1">
                                        <h3 class="truncate text-base font-medium text-white">
                                            {{ $category->name }}
                                        </h3>
                                        <p class="line-clamp-1 text-xs text-white/50">
                                            {{ $meta['desc'] }}
                                        </p>
                                    </div>

                                    <div class="mt-3 flex items-center justify-between text-xs">
                                        <span class="{{ $category->products_count > 0 ? 'text-white/75 font-medium' : 'text-white/40' }}">
                                            {{ $category->products_count > 0 ? $category->products_count . ' produk tersedia' : 'Segera hadir' }}
                                        </span>
                                        <x-ui.icon name="arrow-right" class="h-3.5 w-3.5 text-white/40 transition-all duration-200 group-hover:translate-x-1 group-hover:text-white" />
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 4. FEATURED PRODUCTS WITH INTERACTIVE CONDITION FILTER --}}
            <section class="space-y-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-medium tracking-tight text-white">Produk Unggulan</h2>
                        <p class="mt-1 text-sm text-white/55">Unit baru dan second yang tersedia hari ini</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex rounded-md border border-white/10 bg-[#0a0a0a] p-1" role="tablist" aria-label="Filter kondisi produk">
                            <button type="button" data-filter="all" class="product-filter-btn cursor-pointer rounded px-3 py-1.5 text-xs font-medium bg-white text-black transition-colors" aria-selected="true">
                                Semua
                            </button>
                            <button type="button" data-filter="new" class="product-filter-btn cursor-pointer rounded px-3 py-1.5 text-xs font-medium text-white/60 hover:text-white transition-colors" aria-selected="false">
                                Baru
                            </button>
                            <button type="button" data-filter="used" class="product-filter-btn cursor-pointer rounded px-3 py-1.5 text-xs font-medium text-white/60 hover:text-white transition-colors" aria-selected="false">
                                Second
                            </button>
                        </div>

                        <x-ui.button href="{{ route('catalog.index') }}" variant="secondary" class="h-9 px-3.5 text-xs">
                            Katalog Lengkap
                        </x-ui.button>
                    </div>
                </div>

                <div id="featured-product-grid" class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
                    @forelse ($productList as $product)
                        @php $isUsed = $product->isUsed(); @endphp
                        <article
                            data-condition="{{ $isUsed ? 'used' : 'new' }}"
                            class="product-card group glass-card flex flex-col justify-between overflow-hidden rounded-xl"
                        >
                            <a href="{{ route('products.show', $product->id) }}"
                               class="relative block aspect-square overflow-hidden border-b border-white/10 bg-black">
                                <x-product-image
                                    :src="$product->imageUrl()"
                                    :alt="$product->name"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                />
                                <div class="absolute left-2 top-2 sm:left-3 sm:top-3 flex flex-wrap gap-1">
                                    @if ($isUsed)
                                        <span class="rounded-full border border-white/20 bg-black/80 px-2 py-0.5 text-[9px] sm:text-[10px] font-medium text-white backdrop-blur-sm">
                                            Second
                                        </span>
                                        @if ($product->condition_grade)
                                            <span class="hidden sm:inline-block rounded-full border border-white/15 bg-black/80 px-2 py-0.5 text-[10px] font-medium text-white/80 backdrop-blur-sm">
                                                Grade {{ is_object($product->condition_grade) ? $product->condition_grade->value : $product->condition_grade }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="rounded-full bg-white px-2 py-0.5 text-[9px] sm:text-[10px] font-medium text-black">
                                            Baru
                                        </span>
                                    @endif
                                </div>

                                @if ($isUsed && $product->battery_health)
                                    <div class="absolute bottom-2 right-2 rounded-full border border-emerald-500/30 bg-black/80 px-2 py-0.5 text-[9px] sm:text-[10px] font-medium text-emerald-300 backdrop-blur-sm">
                                        BH {{ $product->battery_health }}%
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-grow flex-col justify-between space-y-2.5 p-3 sm:space-y-3 sm:p-4">
                                <div class="space-y-1">
                                    <span class="block text-[9px] sm:text-[10px] font-medium uppercase tracking-wider text-white/45">
                                        {{ $product->category->name ?? 'Apple' }}
                                    </span>
                                    <a href="{{ route('products.show', $product->id) }}" class="block">
                                        <h3 class="line-clamp-2 text-xs sm:text-sm font-medium text-white transition-opacity group-hover:opacity-80">
                                            {{ $product->name }}
                                        </h3>
                                    </a>
                                    <p class="hidden sm:block line-clamp-1 text-xs text-white/50">
                                        {{ $product->model }}{{ $product->storage ? ' • ' . $product->storage : '' }}{{ $product->color ? ' • ' . $product->color : '' }}
                                    </p>
                                </div>

                                <div class="flex flex-col gap-2 border-t border-white/10 pt-2.5 sm:flex-row sm:items-end sm:justify-between sm:pt-3">
                                    <div class="min-w-0">
                                        <span class="hidden sm:block text-[10px] text-white/45">Harga</span>
                                        <span class="block truncate text-xs sm:text-sm font-semibold text-white">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <a href="{{ route('products.show', $product->id) }}" class="inline-flex h-7 sm:h-8 w-full sm:w-auto items-center justify-center rounded-md border border-white/15 bg-white/[0.04] px-2.5 sm:px-3 text-[11px] sm:text-xs font-medium text-white transition-colors hover:bg-white hover:text-black">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-xl border border-white/10 bg-[#0a0a0a] py-14 text-center text-sm text-white/50">
                            Belum ada produk aktif yang tersedia saat ini.
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- 5. ACTIVE PROMOTIONS --}}
            @if ($promoList->isNotEmpty())
                <section class="space-y-6">
                    <div class="flex flex-wrap items-end justify-between gap-2">
                        <div>
                            <h2 class="text-2xl font-medium tracking-tight text-white">Promosi Berlangsung</h2>
                            <p class="mt-1 text-sm text-white/55">Penawaran resmi toko yang berlaku saat ini</p>
                        </div>
                        <a href="{{ route('catalog.index') }}" class="text-xs font-medium text-white/60 hover:text-white transition-colors">
                            Lihat produk promo &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        @foreach ($promoList as $promo)
                            <div class="glass-card flex flex-col justify-between gap-4 rounded-xl p-6">
                                <div class="space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center rounded-full border border-white/15 bg-white/[0.05] px-2.5 py-0.5 text-[11px] font-medium text-white/80">
                                            Berlaku s.d. {{ $promo->end_date->format('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-medium tracking-tight text-white">{{ $promo->title }}</h3>
                                    <p class="text-xs leading-relaxed text-white/60 sm:text-sm">{{ $promo->description }}</p>
                                </div>

                                @if ($promo->imageUrl())
                                    <div class="h-44 overflow-hidden rounded-lg border border-white/10">
                                        <img src="{{ $promo->imageUrl() }}" alt="{{ $promo->title }}" loading="lazy" class="h-full w-full object-cover">
                                    </div>
                                @else
                                    <div class="flex items-center justify-between border-t border-white/10 pt-4">
                                        <span class="text-xs text-white/50">Berlaku pada katalog aktif</span>
                                        <x-ui.button href="{{ route('catalog.index') }}" variant="secondary" class="h-8 px-3.5 text-xs">
                                            Cek Katalog
                                        </x-ui.button>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 6. MINIMALIST BOTTOM CTA --}}
            <section class="rounded-xl border border-white/10 bg-[#0a0a0a] px-6 py-14 text-center sm:py-16">
                <div class="mx-auto max-w-xl space-y-4">
                    <h2 class="hero-headline text-2xl font-medium sm:text-4xl">
                        Temukan perangkat Apple yang sesuai kebutuhan Anda
                    </h2>
                    <p class="text-sm text-white/60">
                        Bandingkan spesifikasi, kondisi fisik, dan harga unit Baru maupun Second terinspeksi dalam satu tempat.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3 pt-3">
                        <a href="{{ route('catalog.index') }}" class="btn-primary-gradient inline-flex h-11 items-center justify-center rounded-lg px-7 text-sm font-medium text-black transition-all hover:scale-[1.02] active:scale-[0.98]">
                            Buka Katalog
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-white/15 bg-white/[0.04] px-6 text-sm font-medium text-white transition-colors hover:bg-white/10">
                                Buat Akun Pembeli
                            </a>
                        @endguest
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script>
        (function () {
            // 0. Interactive Hero Cursor Glow & Mode Switcher
            const heroStage = document.getElementById('hero-stage');
            const heroGlow = document.getElementById('hero-cursor-glow');
            if (heroStage && heroGlow) {
                heroStage.addEventListener('pointermove', function (e) {
                    const rect = heroStage.getBoundingClientRect();
                    heroGlow.style.setProperty('--hx', (e.clientX - rect.left) + 'px');
                    heroGlow.style.setProperty('--hy', (e.clientY - rect.top) + 'px');
                    heroGlow.style.opacity = '1';
                });
                heroStage.addEventListener('pointerleave', function () {
                    heroGlow.style.opacity = '0';
                });
            }

            const heroModes = {
                all: {
                    title: 'Perangkat Apple Baru &amp; Second,<br class="hidden sm:inline"> Jujur Soal Kondisi',
                    subtitle: 'Toko independen untuk iPhone, MacBook, iPad, Apple Watch, dan AirPods. Pilih unit baru bergaransi atau unit second dengan laporan kondisi fisik dan kesehatan baterai yang jelas.',
                    ctaLabel: 'Jelajahi Katalog',
                    ctaHref: @json(route('catalog.index')),
                    p1: 'Dicek 32 Titik',
                    p2: 'Pembayaran DOKU Otomatis',
                    p3: 'Garansi Toko 1 Bulan',
                },
                new: {
                    title: 'Perangkat Apple Baru,<br class="hidden sm:inline"> Segel Asli Siap Pakai',
                    subtitle: 'Temukan seri terbaru iPhone, MacBook Apple Silicon, iPad, Apple Watch, dan AirPods dalam kondisi baru, stok akurat, dan pengemasan aman.',
                    ctaLabel: 'Lihat Perangkat Baru',
                    ctaHref: @json(route('catalog.index', ['condition' => 'new'])),
                    p1: 'Kondisi Baru &amp; Original',
                    p2: 'Stok Langsung Diamankan',
                    p3: 'Pembayaran DOKU Otomatis',
                },
                used: {
                    title: 'Unit Second Terinspeksi,<br class="hidden sm:inline"> Tanpa Kejutan Fisik',
                    subtitle: 'Setiap perangkat bekas dicatat satu per satu—lengkap dengan Grade A/B/C, kesehatan baterai asli, kelengkapan paket, serta garansi tukar unit 1 bulan.',
                    ctaLabel: 'Lihat Unit Second',
                    ctaHref: @json(route('catalog.index', ['condition' => 'used'])),
                    p1: 'Laporan 32 Titik Inspeksi',
                    p2: 'Battery Health Asli',
                    p3: 'Garansi Tukar 1 Bulan',
                },
            };

            const modeBtns = document.querySelectorAll('.hero-mode-btn');
            const titleEl = document.getElementById('hero-title');
            const subEl = document.getElementById('hero-subtitle');
            const ctaEl = document.getElementById('hero-primary-cta');
            const ctaLabelEl = document.getElementById('hero-primary-cta-label');
            const p1El = document.getElementById('hero-point-1');
            const p2El = document.getElementById('hero-point-2');
            const p3El = document.getElementById('hero-point-3');

            modeBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const key = btn.getAttribute('data-hero-mode');
                    const data = heroModes[key];
                    if (!data) return;

                    modeBtns.forEach(function (b) {
                        const active = b === btn;
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                        b.className = 'hero-mode-btn cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium transition-all ' + (
                            active ? 'bg-white text-black' : 'text-white/60 hover:text-white'
                        );
                    });

                    if (titleEl) titleEl.innerHTML = data.title;
                    if (subEl) subEl.textContent = data.subtitle;
                    if (ctaEl) ctaEl.href = data.ctaHref;
                    if (ctaLabelEl) ctaLabelEl.textContent = data.ctaLabel;
                    if (p1El) p1El.innerHTML = data.p1;
                    if (p2El) p2El.innerHTML = data.p2;
                    if (p3El) p3El.innerHTML = data.p3;

                    if (window.iStoreMotion && window.iStoreMotion.animate) {
                        window.iStoreMotion.animate(
                            [titleEl, subEl].filter(Boolean),
                            { opacity: [0.35, 1], y: [6, 0] },
                            { duration: 0.3, ease: window.iStoreMotion.ease }
                        );
                    }
                });
            });

            // 1. Interactive Hero Device Switcher
            const stageData = @json($showcaseItems);
            const stageTabs = document.querySelectorAll('.stage-tab');
            if (stageData.length > 0 && stageTabs.length > 0) {
                const imgEl = document.getElementById('stage-image');
                const catEl = document.getElementById('stage-category');
                const stockEl = document.getElementById('stage-stock');
                const nameEl = document.getElementById('stage-name');
                const specsEl = document.getElementById('stage-specs');
                const priceEl = document.getElementById('stage-price');
                const linkEl = document.getElementById('stage-link');
                const condEl = document.getElementById('stage-condition');
                const bhEl = document.getElementById('stage-bh');

                stageTabs.forEach(function (tab) {
                    tab.addEventListener('click', function () {
                        const idx = parseInt(tab.getAttribute('data-stage-index'), 10);
                        const item = stageData[idx];
                        if (!item) return;

                        stageTabs.forEach(function (t) {
                            const active = t === tab;
                            t.setAttribute('aria-pressed', active ? 'true' : 'false');
                            t.className = 'stage-tab cursor-pointer truncate rounded-md border px-3 py-2 text-left text-xs transition-all ' + (
                                active
                                    ? 'border-white bg-white text-black font-medium'
                                    : 'border-white/10 bg-black text-white/60 hover:border-white/25 hover:text-white'
                            );
                        });

                        if (imgEl) {
                            imgEl.style.opacity = '0.35';
                            setTimeout(function () {
                                imgEl.src = item.image;
                                imgEl.alt = item.name;
                                imgEl.style.opacity = '1';
                            }, 120);
                        }
                        if (catEl) catEl.textContent = item.category;
                        if (stockEl) stockEl.textContent = 'Stok: ' + item.stock + ' unit';
                        if (nameEl) nameEl.textContent = item.name;
                        if (specsEl) specsEl.textContent = [item.model, item.storage, item.color].filter(Boolean).join(' • ');
                        if (priceEl) priceEl.textContent = item.price_formatted;
                        if (linkEl) linkEl.href = item.url;
                        if (condEl) {
                            condEl.textContent = item.is_used
                                ? 'Second Terinspeksi' + (item.grade ? ' • Grade ' + item.grade : '')
                                : 'Perangkat Baru';
                        }
                        if (bhEl) {
                            if (item.is_used && item.battery_health) {
                                bhEl.textContent = 'Battery Health ' + item.battery_health + '%';
                                bhEl.classList.remove('hidden');
                            } else {
                                bhEl.classList.add('hidden');
                            }
                        }
                    });
                });
            }

            // 2. Interactive Featured Product Condition Filter
            const filterBtns = document.querySelectorAll('.product-filter-btn');
            const productCards = document.querySelectorAll('#featured-product-grid .product-card');
            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const selected = btn.getAttribute('data-filter');
                    filterBtns.forEach(function (b) {
                        const active = b === btn;
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                        b.className = 'product-filter-btn cursor-pointer rounded px-3 py-1.5 text-xs font-medium transition-colors ' + (
                            active ? 'bg-white text-black' : 'text-white/60 hover:text-white'
                        );
                    });

                    productCards.forEach(function (card) {
                        const cond = card.getAttribute('data-condition');
                        const show = selected === 'all' || cond === selected;
                        card.classList.toggle('hidden', !show);
                    });
                });
            });
        })();
    </script>
</x-layouts.app>
