{{-- Unified Monochrome Professional Footer (Shared across Public, Auth, and Buyer layouts) --}}
<footer class="mt-24 border-t border-white/10 bg-[#050505] text-white/60">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
        <div class="grid grid-cols-2 gap-8 lg:grid-cols-12 lg:gap-10">
            {{-- Brand & Summary --}}
            <div class="col-span-2 space-y-4 lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center transition-opacity hover:opacity-90">
                    <x-brand-logo size="sm" />
                </a>
                <p class="max-w-sm text-xs leading-relaxed text-white/55 sm:text-sm">
                    Toko independen perangkat Apple baru dan second terinspeksi dengan laporan kondisi fisik, kesehatan baterai, dan garansi toko yang jelas.
                </p>
                <div class="flex flex-wrap items-center gap-2 pt-1 text-[11px] text-white/60">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-black px-3 py-1">
                        <x-ui.icon name="shield-check" class="h-3.5 w-3.5 text-white/75" />
                        <span>Inspeksi 32 Titik</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/10 bg-black px-3 py-1">
                        <x-ui.icon name="credit-card" class="h-3.5 w-3.5 text-white/75" />
                        <span>Pembayaran DOKU</span>
                    </span>
                </div>
            </div>

            {{-- Katalog Links --}}
            <div class="space-y-3 lg:col-span-2">
                <h3 class="text-xs font-medium uppercase tracking-wider text-white">Katalog</h3>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    <li>
                        <a href="{{ route('catalog.index') }}" class="hover:text-white transition-colors">Semua Perangkat</a>
                    </li>
                    <li>
                        <a href="{{ route('catalog.index', ['condition' => 'new']) }}" class="hover:text-white transition-colors">Perangkat Baru</a>
                    </li>
                    <li>
                        <a href="{{ route('catalog.index', ['condition' => 'used']) }}" class="hover:text-white transition-colors">Second Terinspeksi</a>
                    </li>
                    <li>
                        <a href="{{ route('catalog.index', ['category' => 'iphone']) }}" class="hover:text-white transition-colors">iPhone</a>
                    </li>
                    <li>
                        <a href="{{ route('catalog.index', ['category' => 'macbook']) }}" class="hover:text-white transition-colors">MacBook</a>
                    </li>
                </ul>
            </div>

            {{-- Akun Links --}}
            <div class="space-y-3 lg:col-span-2">
                <h3 class="text-xs font-medium uppercase tracking-wider text-white">Akun</h3>
                <ul class="space-y-2.5 text-xs sm:text-sm">
                    @guest
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk</a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar Pembeli</a>
                        </li>
                    @endguest

                    @auth
                        @if (auth()->user()->isBuyer())
                            <li>
                                <a href="{{ route('buyer.profile') }}" class="hover:text-white transition-colors">Profil &amp; Ringkasan</a>
                            </li>
                            <li>
                                <a href="{{ route('buyer.cart.index') }}" class="hover:text-white transition-colors">Keranjang Belanja</a>
                            </li>
                            <li>
                                <a href="{{ route('buyer.orders.index') }}" class="hover:text-white transition-colors">Pesanan Saya</a>
                            </li>
                        @endif

                        @if (auth()->user()->isSeller())
                            <li>
                                <a href="{{ route('seller.dashboard') }}" class="hover:text-white transition-colors">Panel Seller</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>

            {{-- Layanan & Informasi --}}
            <div class="col-span-2 space-y-3 lg:col-span-3">
                <h3 class="text-xs font-medium uppercase tracking-wider text-white">Layanan Toko</h3>
                <ul class="space-y-2.5 text-xs leading-relaxed text-white/55">
                    <li>Garansi tukar unit 1 bulan untuk setiap perangkat second terinspeksi.</li>
                    <li>Pembayaran mendukung Virtual Account, QRIS, dan Kartu Kredit melalui DOKU.</li>
                    <li>Jam operasional pemrosesan pesanan: Senin–Sabtu, 09.00–18.00 WIB.</li>
                </ul>
            </div>
        </div>

        {{-- Bottom Legal & Mandatory Disclaimer Bar --}}
        <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-[11px] leading-relaxed text-white/45 md:flex-row md:items-center md:justify-between">
            <p class="shrink-0">
                &copy; {{ date('Y') }} iStore. Hak cipta dilindungi.
            </p>
            <p class="max-w-2xl md:text-right">
                iStore adalah retailer independen perangkat Apple, bukan Apple Store resmi, dan tidak berafiliasi dengan Apple Inc. Seluruh merek dagang milik Apple Inc.
            </p>
        </div>
    </div>
</footer>
