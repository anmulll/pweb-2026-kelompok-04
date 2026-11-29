<x-layouts.app title="Katalog Perangkat — iStore">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10" style="animation: fadeIn 0.45s ease-out;">
        <div class="mb-8 flex flex-col gap-2 border-b border-white/10 pb-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1">
                <h1 class="text-2xl font-medium tracking-tight text-white sm:text-3xl">Katalog Perangkat Apple</h1>
                <p class="text-sm text-white/55">Pilihan perangkat baru dan unit second terinspeksi dengan spesifikasi lengkap.</p>
            </div>
            <div class="text-xs text-white/50">
                Menampilkan <span class="font-medium text-white">{{ $products->total() }}</span> perangkat
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-4 lg:gap-8">
            {{-- Filter Sidebar (Collapsible on Mobile, Always Open on Desktop) --}}
            <aside class="lg:col-span-1">
                <button
                    type="button"
                    id="mobile-filter-toggle"
                    aria-expanded="false"
                    aria-controls="catalog-filter-form"
                    class="mb-3 flex w-full cursor-pointer items-center justify-between rounded-xl border border-white/15 bg-[#0a0a0a] px-4 py-3 text-xs font-medium text-white lg:hidden"
                >
                    <span class="inline-flex items-center gap-2">
                        <x-ui.icon name="sliders" class="h-4 w-4 text-white/75" />
                        <span>Filter &amp; Urutkan</span>
                    </span>
                    <span id="mobile-filter-state" class="text-[11px] text-white/50">Tampilkan</span>
                </button>

                <form id="catalog-filter-form" action="{{ route('catalog.index') }}" method="GET" class="hidden lg:block sticky top-24 space-y-5 rounded-xl border border-white/10 bg-[#0a0a0a] p-5">
                    <div class="flex items-center gap-2 border-b border-white/10 pb-3 text-xs font-medium uppercase tracking-wider text-white/75">
                        <x-ui.icon name="sliders" class="h-3.5 w-3.5" />
                        <span>Filter Katalog</span>
                    </div>

                    <div class="space-y-1.5">
                        <label for="search" class="inline-flex items-center gap-1.5 text-xs font-medium text-white/80">
                            <x-ui.icon name="search" class="h-3.5 w-3.5 text-white/50" />
                            <span>Cari Nama / Model</span>
                        </label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="iPhone 15, MacBook M3..."
                            class="w-full rounded-md border border-white/15 bg-black px-3 py-2 text-xs text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                        >
                    </div>

                    <div class="space-y-1.5">
                        <label for="category" class="text-xs font-medium text-white/80">Kategori</label>
                        <select id="category" name="category" class="w-full rounded-md border border-white/15 bg-black px-3 py-2 text-xs text-white outline-none transition-colors focus:border-white/50">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="condition" class="text-xs font-medium text-white/80">Kondisi</label>
                        <select id="condition" name="condition" class="w-full rounded-md border border-white/15 bg-black px-3 py-2 text-xs text-white outline-none transition-colors focus:border-white/50">
                            <option value="">Semua Kondisi</option>
                            <option value="new" {{ request('condition') === 'new' ? 'selected' : '' }}>Baru (New)</option>
                            <option value="used" {{ request('condition') === 'used' ? 'selected' : '' }}>Second Terinspeksi</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="grade" class="text-xs font-medium text-white/80">Grade Fisik (Unit Second)</label>
                        <select id="grade" name="grade" class="w-full rounded-md border border-white/15 bg-black px-3 py-2 text-xs text-white outline-none transition-colors focus:border-white/50">
                            <option value="">Semua Grade</option>
                            <option value="A" {{ request('grade') === 'A' ? 'selected' : '' }}>Grade A (Mulus)</option>
                            <option value="B" {{ request('grade') === 'B' ? 'selected' : '' }}>Grade B (Lecet Halus)</option>
                            <option value="C" {{ request('grade') === 'C' ? 'selected' : '' }}>Grade C (Dent/Baret)</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-medium text-white/80">Rentang Harga (Rp)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input
                                type="number"
                                name="min_price"
                                value="{{ request('min_price') }}"
                                placeholder="Min"
                                class="w-full rounded-md border border-white/15 bg-black px-3 py-2 text-xs text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                            >
                            <input
                                type="number"
                                name="max_price"
                                value="{{ request('max_price') }}"
                                placeholder="Maks"
                                class="w-full rounded-md border border-white/15 bg-black px-3 py-2 text-xs text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                            >
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="sort" class="text-xs font-medium text-white/80">Urutkan</label>
                        <select id="sort" name="sort" class="w-full rounded-md border border-white/15 bg-black px-3 py-2 text-xs text-white outline-none transition-colors focus:border-white/50">
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2 pt-2">
                        <x-ui.button type="submit" variant="primary" class="h-9 w-full text-xs">
                            Terapkan Filter
                        </x-ui.button>
                        @if(request()->hasAny(['search', 'category', 'condition', 'grade', 'min_price', 'max_price', 'sort']))
                            <a href="{{ route('catalog.index') }}" class="py-1 text-center text-xs text-white/55 hover:text-white transition-colors">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </form>
            </aside>

            {{-- Product Grid (2 columns on mobile, 3 on md+) --}}
            <div class="lg:col-span-3 space-y-6">
                <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3">
                    @forelse($products as $product)
                        <article class="group glass-card flex flex-col justify-between overflow-hidden rounded-xl">
                            <a href="{{ route('products.show', $product->id) }}" class="relative block aspect-square overflow-hidden border-b border-white/10 bg-black">
                                <x-product-image
                                    :src="$product->imageUrl()"
                                    :alt="$product->name"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                />
                                <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
                                    @if($product->isUsed())
                                        <span class="rounded-full border border-white/20 bg-black/80 px-2.5 py-0.5 text-[10px] font-medium text-white backdrop-blur-sm">
                                            Second
                                        </span>
                                        @if($product->condition_grade)
                                            <span class="rounded-full border border-white/15 bg-black/80 px-2.5 py-0.5 text-[10px] font-medium text-white/80 backdrop-blur-sm">
                                                Grade {{ is_object($product->condition_grade) ? $product->condition_grade->value : $product->condition_grade }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-medium text-black">
                                            Baru
                                        </span>
                                    @endif
                                </div>

                                @if($product->isUsed() && $product->battery_health)
                                    <div class="absolute bottom-2.5 right-2.5 rounded-full border border-emerald-500/30 bg-black/80 px-2.5 py-0.5 text-[10px] font-medium text-emerald-300 backdrop-blur-sm">
                                        BH {{ $product->battery_health }}%
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-grow flex-col justify-between space-y-2.5 p-3 sm:space-y-3 sm:p-4">
                                <div class="space-y-1">
                                    <span class="block text-[9px] sm:text-[10px] font-medium uppercase tracking-wider text-white/45">{{ $product->category->name ?? 'Apple' }}</span>
                                    <a href="{{ route('products.show', $product->id) }}" class="block">
                                        <h3 class="line-clamp-2 sm:line-clamp-1 text-xs sm:text-sm font-medium text-white transition-opacity group-hover:opacity-80">
                                            {{ $product->name }}
                                        </h3>
                                    </a>
                                    <p class="hidden sm:block line-clamp-1 text-xs text-white/50">
                                        {{ $product->model }}{{ $product->storage ? ' • ' . $product->storage : '' }}
                                    </p>
                                </div>

                                <div class="flex flex-col gap-2 border-t border-white/10 pt-2.5 sm:flex-row sm:items-end sm:justify-between sm:pt-3">
                                    <div class="min-w-0">
                                        <span class="hidden sm:block text-[10px] text-white/45">Harga</span>
                                        <span class="block truncate text-xs sm:text-sm font-semibold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    </div>
                                    <a href="{{ route('products.show', $product->id) }}" class="inline-flex h-7 sm:h-8 w-full sm:w-auto items-center justify-center rounded-md border border-white/15 bg-white/[0.04] px-2.5 sm:px-3 text-[11px] sm:text-xs font-medium text-white transition-colors hover:bg-white hover:text-black">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full space-y-3 rounded-xl border border-white/10 bg-[#0a0a0a] py-16 text-center text-sm text-white/55">
                            <span class="block text-2xl text-white/40"></span>
                            <p>Tidak ada perangkat yang sesuai dengan kriteria filter.</p>
                            <a href="{{ route('catalog.index') }}" class="inline-block text-xs font-medium text-white underline underline-offset-4 hover:opacity-80">
                                Lihat Semua Perangkat
                            </a>
                        </div>
                    @endforelse
                </div>

                @if($products->hasPages())
                    <div class="pt-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('catalog-filter-form');
            const toggleBtn = document.getElementById('mobile-filter-toggle');
            const stateLabel = document.getElementById('mobile-filter-state');

            if (toggleBtn && form) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = form.classList.toggle('hidden');
                    toggleBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                    if (stateLabel) stateLabel.textContent = isHidden ? 'Tampilkan' : 'Sembunyikan';
                });
            }

            if (!form) return;
            form.querySelectorAll('select').forEach(function (select) {
                select.addEventListener('change', function () {
                    form.submit();
                });
            });
        })();
    </script>
</x-layouts.app>
