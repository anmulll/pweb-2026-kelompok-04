<x-layouts.app :title="$product->name . ' — iStore'">
    @php
        $isUsed = $product->isUsed();
        $gradeValue = $product->condition_grade
            ? (is_object($product->condition_grade) ? $product->condition_grade->value : $product->condition_grade)
            : null;
        $gradeLabel = $product->condition_grade
            ? (is_object($product->condition_grade) ? $product->condition_grade->label() : 'Grade ' . $product->condition_grade)
            : '-';
        $batteryHealth = $product->battery_health ? (int) $product->battery_health : null;
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 space-y-8" style="animation: fadeIn 0.45s ease-out;">
        {{-- Breadcrumb Navigation --}}
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-white/50">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <span class="text-white/25">/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-white transition-colors">Katalog</a>
            <span class="text-white/25">/</span>
            <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="hover:text-white transition-colors">{{ $product->category->name }}</a>
            <span class="text-white/25">/</span>
            <span class="text-white font-medium truncate max-w-xs">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start">
            {{-- Left Column: Product Studio Photo + Click-to-Zoom --}}
            <div class="lg:col-span-6 space-y-3 lg:sticky lg:top-24">
                <div class="group relative aspect-square overflow-hidden rounded-xl border border-white/10 bg-[#0a0a0a]">
                    <x-product-image
                        :src="$product->imageUrl()"
                        :alt="$product->name"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                    />

                    @if ($product->imageUrl())
                        <button
                            type="button"
                            id="zoom-image-btn"
                            class="absolute bottom-4 right-4 inline-flex cursor-pointer items-center gap-1.5 rounded-md border border-white/15 bg-black/75 px-3 py-1.5 text-xs font-medium text-white/80 backdrop-blur-sm transition-colors hover:bg-white hover:text-black"
                            aria-label="Perbesar foto produk"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                                <path d="M11 8v6"></path>
                                <path d="M8 11h6"></path>
                            </svg>
                            Perbesar
                        </button>
                    @endif
                </div>

                {{-- Quick Key Specs Bar --}}
                <div class="grid grid-cols-3 divide-x divide-white/10 rounded-xl border border-white/10 bg-[#0a0a0a] text-center">
                    <div class="p-3.5 space-y-1">
                        <x-ui.icon name="cpu" class="mx-auto h-3.5 w-3.5 text-white/45" />
                        <span class="block text-[10px] uppercase tracking-wider text-white/45">Model</span>
                        <span class="block truncate text-xs font-medium text-white">{{ $product->model ?: '-' }}</span>
                    </div>
                    <div class="p-3.5 space-y-1">
                        <x-ui.icon name="hard-drive" class="mx-auto h-3.5 w-3.5 text-white/45" />
                        <span class="block text-[10px] uppercase tracking-wider text-white/45">Kapasitas</span>
                        <span class="block truncate text-xs font-medium text-white">{{ $product->storage ?: 'Standar' }}</span>
                    </div>
                    <div class="p-3.5 space-y-1">
                        <x-ui.icon name="palette" class="mx-auto h-3.5 w-3.5 text-white/45" />
                        <span class="block text-[10px] uppercase tracking-wider text-white/45">Warna</span>
                        <span class="block truncate text-xs font-medium text-white">{{ $product->color ?: '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Right Column: Specs, Inspection & Purchase Actions --}}
            <div class="lg:col-span-6 space-y-6">
                {{-- Header & Badges --}}
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($isUsed)
                            <span class="rounded-full border border-white/20 bg-white/[0.06] px-3 py-0.5 text-[11px] font-medium text-white">
                                Unit Second Terinspeksi
                            </span>
                            @if($gradeValue)
                                <span class="rounded-full border border-white/15 bg-black px-3 py-0.5 text-[11px] font-medium text-white/80">
                                    Grade {{ $gradeValue }}
                                </span>
                            @endif
                        @else
                            <span class="rounded-full bg-white px-3 py-0.5 text-[11px] font-medium text-black">
                                Perangkat Baru (Brand New)
                            </span>
                        @endif

                        <button
                            type="button"
                            id="copy-sku-btn"
                            data-sku="{{ $product->sku }}"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-white/10 bg-transparent px-2.5 py-0.5 text-[11px] text-white/50 transition-colors hover:border-white/25 hover:text-white"
                            title="Salin kode SKU"
                        >
                            <span>SKU: {{ $product->sku }}</span>
                            <span id="copy-sku-label" class="text-[10px] text-white/40">Salin</span>
                        </button>
                    </div>

                    <h1 class="text-2xl font-medium tracking-tight text-white sm:text-3xl lg:text-4xl">
                        {{ $product->name }}
                    </h1>

                    <p class="text-sm text-white/60">
                        {{ collect([$product->category->name ?? null, $product->model, $product->storage, $product->color])->filter()->implode(' • ') }}
                    </p>
                </div>

                {{-- Price & Availability Box --}}
                <div class="rounded-xl border border-white/10 bg-[#0a0a0a] p-5 sm:p-6">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <span class="block text-xs text-white/50">Harga Perangkat</span>
                            <div class="mt-1 text-3xl font-semibold tracking-tight text-white">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="text-xs">
                            @if($product->stock > 0)
                                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-950/40 px-3 py-1 font-medium text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    Tersedia ({{ $product->stock }} unit)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full border border-rose-500/30 bg-rose-950/40 px-3 py-1 font-medium text-rose-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Purchase CTA inside Primary Card --}}
                    <div class="mt-6 border-t border-white/10 pt-5">
                        @if($product->stock <= 0)
                            <button type="button" disabled class="h-11 w-full cursor-not-allowed rounded-lg border border-white/10 bg-white/[0.03] px-4 text-sm font-medium text-white/40">
                                Stok Habis
                            </button>
                        @else
                            @auth
                                @if(auth()->user()->isBuyer())
                                    <form method="POST" action="{{ route('buyer.cart.store') }}" class="flex w-full flex-col gap-3 sm:flex-row sm:items-center">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                                        @if($isUsed)
                                            <input type="hidden" name="quantity" value="1">
                                        @else
                                            <div class="inline-flex h-11 items-center justify-between rounded-lg border border-white/15 bg-black px-1 sm:w-32 shrink-0">
                                                <button type="button" id="qty-minus" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded text-white/70 transition-colors hover:bg-white/10 hover:text-white" aria-label="Kurangi jumlah">&minus;</button>
                                                <label for="quantity" class="sr-only">Jumlah</label>
                                                <input
                                                    id="quantity"
                                                    type="number"
                                                    name="quantity"
                                                    value="1"
                                                    min="1"
                                                    max="{{ $product->stock }}"
                                                    class="w-10 bg-transparent text-center text-sm font-medium text-white focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                                >
                                                <button type="button" id="qty-plus" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded text-white/70 transition-colors hover:bg-white/10 hover:text-white" aria-label="Tambah jumlah">+</button>
                                            </div>
                                        @endif

                                        <button
                                            type="submit"
                                            class="btn-primary-gradient inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-lg px-6 text-sm font-medium text-black shadow-lg transition-all duration-200 hover:scale-[1.01] active:scale-[0.98]"
                                        >
                                            <x-ui.icon name="shopping-cart" class="h-4 w-4" />
                                            <span>Tambah ke Keranjang</span>
                                        </button>
                                    </form>
                                @elseif(auth()->user()->isSeller())
                                    <x-ui.button href="{{ route('seller.products.edit', $product) }}" variant="secondary" class="h-11 w-full text-sm">
                                        Edit Produk di Panel Seller
                                    </x-ui.button>
                                @endif
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="btn-primary-gradient inline-flex h-11 w-full items-center justify-center rounded-lg px-6 text-sm font-medium text-black shadow-lg transition-all duration-200 hover:scale-[1.01] active:scale-[0.98]"
                                >
                                    Masuk untuk Membeli
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>

                {{-- SECOND-HAND INSPECTION PANEL (Clean Monochrome Report) --}}
                @if($isUsed)
                    <div class="rounded-xl border border-white/15 bg-[#0a0a0a] p-5 sm:p-6 space-y-5">
                        <div class="flex items-center justify-between border-b border-white/10 pb-3.5">
                            <div class="flex items-center gap-2.5">
                                <x-ui.icon name="shield-check" class="h-4 w-4 text-white/75" />
                                <div>
                                    <h2 class="text-sm font-medium text-white">Hasil Inspeksi Unit Second</h2>
                                    <p class="text-[11px] text-white/50">Sudah dicek langsung oleh teknisi iStore</p>
                                </div>
                            </div>
                            <span class="rounded-full border border-white/15 bg-black px-2.5 py-0.5 text-[10px] font-medium text-white/75">
                                Unit Satuan
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-xs">
                            <div class="rounded-lg border border-white/10 bg-black p-3.5 space-y-1">
                                <span class="text-white/45">Grade Fisik</span>
                                <p class="text-sm font-medium text-white">{{ $gradeLabel }}</p>
                            </div>

                            <div class="rounded-lg border border-white/10 bg-black p-3.5 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-white/45">Kesehatan Baterai</span>
                                    <span class="text-sm font-medium text-white">{{ $batteryHealth ? $batteryHealth . '%' : '-' }}</span>
                                </div>
                                @if($batteryHealth)
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full rounded-full bg-white" style="width: {{ min(100, max(0, $batteryHealth)) }}%"></div>
                                    </div>
                                @endif
                            </div>

                            <div class="rounded-lg border border-white/10 bg-black p-3.5 space-y-1">
                                <span class="text-white/45">Status Fungsi</span>
                                <p class="text-xs font-medium text-white">{{ $product->functional_status ?? 'Semua Berfungsi Normal' }}</p>
                            </div>

                            <div class="rounded-lg border border-white/10 bg-black p-3.5 space-y-1">
                                <span class="text-white/45">Garansi Toko</span>
                                <p class="text-xs font-medium text-white">{{ $product->warranty_info ?? 'Garansi Toko 1 Bulan' }}</p>
                            </div>
                        </div>

                        @if($product->included_accessories)
                            <div class="border-t border-white/10 pt-4 text-xs space-y-1">
                                <span class="text-white/45">Kelengkapan Paket</span>
                                <p class="text-white/80 leading-relaxed">{{ $product->included_accessories }}</p>
                            </div>
                        @endif

                        @if($product->defect_notes)
                            <div class="border-t border-white/10 pt-4 text-xs space-y-1">
                                <span class="text-white/45">Catatan Kondisi Fisik / Fungsi</span>
                                <p class="text-amber-300/90 leading-relaxed">{{ $product->defect_notes }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Description --}}
                @if($product->description)
                    <div class="rounded-xl border border-white/10 bg-[#0a0a0a] p-5 sm:p-6 space-y-2.5">
                        <h3 class="text-sm font-medium text-white">Deskripsi Produk</h3>
                        <p class="whitespace-pre-line text-xs leading-relaxed text-white/65 sm:text-sm">{{ $product->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Lightbox Modal for Zooming Product Image --}}
    @if ($product->imageUrl())
        <div id="image-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 p-4 backdrop-blur-md" role="dialog" aria-modal="true" aria-label="Pratinjau gambar produk">
            <button type="button" id="close-lightbox-btn" class="absolute right-5 top-5 inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-black/80 text-white hover:bg-white hover:text-black transition-colors" aria-label="Tutup pratinjau">
                &times;
            </button>
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="max-h-[85vh] max-w-[90vw] rounded-xl border border-white/15 object-contain shadow-2xl">
        </div>
    @endif

    <script>
        (function () {
            // Quantity Stepper
            const qtyInput = document.getElementById('quantity');
            const minusBtn = document.getElementById('qty-minus');
            const plusBtn = document.getElementById('qty-plus');
            if (qtyInput && minusBtn && plusBtn) {
                const min = parseInt(qtyInput.min || '1', 10);
                const max = parseInt(qtyInput.max || '99', 10);
                minusBtn.addEventListener('click', function () {
                    const val = parseInt(qtyInput.value || '1', 10);
                    if (val > min) qtyInput.value = String(val - 1);
                });
                plusBtn.addEventListener('click', function () {
                    const val = parseInt(qtyInput.value || '1', 10);
                    if (val < max) qtyInput.value = String(val + 1);
                });
            }

            // Copy SKU
            const copyBtn = document.getElementById('copy-sku-btn');
            const copyLabel = document.getElementById('copy-sku-label');
            if (copyBtn && copyLabel) {
                copyBtn.addEventListener('click', function () {
                    const sku = copyBtn.getAttribute('data-sku');
                    if (navigator.clipboard && sku) {
                        navigator.clipboard.writeText(sku).then(function () {
                            copyLabel.textContent = 'Tersalin';
                            setTimeout(function () { copyLabel.textContent = 'Salin'; }, 1600);
                        });
                    }
                });
            }

            // Image Lightbox
            const zoomBtn = document.getElementById('zoom-image-btn');
            const lightbox = document.getElementById('image-lightbox');
            const closeBtn = document.getElementById('close-lightbox-btn');
            if (zoomBtn && lightbox && closeBtn) {
                const openLb = function () {
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                };
                const closeLb = function () {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                };
                zoomBtn.addEventListener('click', openLb);
                closeBtn.addEventListener('click', closeLb);
                lightbox.addEventListener('click', function (e) {
                    if (e.target === lightbox) closeLb();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) closeLb();
                });
            }
        })();
    </script>
</x-layouts.app>
