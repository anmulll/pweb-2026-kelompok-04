{{-- Unified Monochrome Navbar (Shared across Public, Auth, and Buyer layouts) --}}
<header class="sticky top-0 z-50 w-full border-b border-white/10 bg-black/80 backdrop-blur-md">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 md:grid md:grid-cols-3">
        {{-- Left: Brand (Klik logo/tulisan iStore untuk ke Beranda) --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center justify-self-start transition-opacity hover:opacity-90" title="Beranda iStore">
            <x-brand-logo size="sm" />
        </a>

        {{-- Center: Storefront Links (Mathematically Centered via 3-Column Grid) --}}
        <div class="hidden items-center justify-center justify-self-center gap-6 lg:gap-8 md:flex">
            <a href="{{ route('catalog.index') }}" class="inline-flex shrink-0 whitespace-nowrap items-center gap-1.5 text-sm {{ request()->routeIs('catalog.index') && request('condition') !== 'used' ? 'font-medium text-white' : 'text-white/60 hover:text-white' }} transition-colors">
                <x-ui.icon name="grid" class="h-3.5 w-3.5 opacity-75" />
                <span>Katalog</span>
            </a>
            <a href="{{ route('catalog.index', ['condition' => 'used']) }}" class="inline-flex shrink-0 whitespace-nowrap items-center gap-1.5 text-sm {{ request()->routeIs('catalog.index') && request('condition') === 'used' ? 'font-medium text-white' : 'text-white/60 hover:text-white' }} transition-colors">
                <x-ui.icon name="shield-check" class="h-3.5 w-3.5 opacity-75" />
                <span>Second Terinspeksi</span>
            </a>
        </div>

        {{-- Right: Consistent Auth / Buyer / Seller Actions --}}
        <div class="hidden shrink-0 items-center justify-self-end gap-2 md:flex">
            <button
                id="quick-search-trigger"
                type="button"
                data-open-quick-search
                class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-white/[0.03] text-white/65 transition-colors hover:border-white/30 hover:bg-white/10 hover:text-white"
                aria-label="Cari perangkat"
                title="Cari perangkat (Ctrl+K)"
            >
                <x-ui.icon name="search" class="h-4 w-4" />
            </button>

            @guest
                <a href="{{ route('login') }}" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md px-3.5 text-sm font-medium text-white/75 transition-colors hover:bg-white/10 hover:text-white">
                    <x-ui.icon name="log-in" class="h-3.5 w-3.5" />
                    <span>Masuk</span>
                </a>
                <a href="{{ route('register') }}" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-white px-4 text-sm font-medium text-black transition-all hover:bg-neutral-200 active:scale-[0.98]">
                    <x-ui.icon name="user-plus" class="h-3.5 w-3.5" />
                    <span>Daftar</span>
                </a>
            @endguest

            @auth
                @if (auth()->user()->isBuyer())
                    @php
                        $isProfileActive = request()->routeIs('buyer.profile*') || request()->routeIs('buyer.dashboard') || request()->routeIs('buyer.orders.*');
                        $navCartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
                    @endphp
                    <a
                        href="{{ route('buyer.cart.index') }}"
                        aria-label="Keranjang Belanja"
                        title="Keranjang Belanja"
                        class="relative inline-flex h-9 w-9 items-center justify-center rounded-md border transition-colors {{ request()->routeIs('buyer.cart.*') ? 'border-white bg-white text-black' : 'border-white/15 bg-white/[0.03] text-white/75 hover:border-white/30 hover:bg-white/10 hover:text-white' }}"
                    >
                        <x-ui.icon name="shopping-cart" class="h-4 w-4" />
                        @if ($navCartCount > 0)
                            <span class="absolute -right-1.5 -top-1.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-white px-1 text-[10px] font-semibold text-black ring-2 ring-black">
                                {{ $navCartCount > 99 ? '99+' : $navCartCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('buyer.profile') }}" class="inline-flex h-9 items-center gap-2 rounded-md border px-3 text-sm transition-colors {{ $isProfileActive ? 'border-white bg-white font-medium text-black' : 'border-white/15 bg-white/[0.04] text-white hover:bg-white/10' }}">
                        <x-ui.icon name="user" class="h-3.5 w-3.5" />
                        <span>Profil</span>
                    </a>
                @endif

                @if (auth()->user()->isSeller())
                    <a href="{{ route('seller.dashboard') }}" class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-white px-4 text-xs font-medium text-black transition-all hover:bg-neutral-200">
                        <x-ui.icon name="layout-dashboard" class="h-3.5 w-3.5" />
                        <span>Panel Seller</span>
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="inline-flex h-9 cursor-pointer items-center justify-center gap-1.5 rounded-md border border-white/15 bg-transparent px-3 text-xs font-medium text-white/75 transition-colors hover:bg-white/10 hover:text-white">
                        <x-ui.icon name="log-out" class="h-3.5 w-3.5" />
                        <span>Keluar</span>
                    </button>
                </form>
            @endauth
        </div>

        {{-- Mobile Quick Actions + Hamburger Toggle --}}
        <div class="flex items-center gap-1.5 md:hidden">
            <button
                type="button"
                data-open-quick-search
                class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-md border border-white/15 bg-white/[0.03] text-white/75 hover:bg-white/10 hover:text-white"
                aria-label="Cari perangkat"
            >
                <x-ui.icon name="search" class="h-4 w-4" />
            </button>

            @auth
                @if (auth()->user()->isBuyer())
                    @php
                        $mobileCartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
                    @endphp
                    <a
                        href="{{ route('buyer.cart.index') }}"
                        aria-label="Keranjang Belanja"
                        class="relative inline-flex h-9 w-9 items-center justify-center rounded-md border {{ request()->routeIs('buyer.cart.*') ? 'border-white bg-white text-black' : 'border-white/15 bg-white/[0.03] text-white/75 hover:bg-white/10 hover:text-white' }}"
                    >
                        <x-ui.icon name="shopping-cart" class="h-4 w-4" />
                        @if ($mobileCartCount > 0)
                            <span class="absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-white px-1 text-[10px] font-semibold text-black ring-2 ring-black">
                                {{ $mobileCartCount > 99 ? '99+' : $mobileCartCount }}
                            </span>
                        @endif
                    </a>
                @endif
            @endauth

            <button
                id="mobile-menu-btn"
                type="button"
                class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-white/15 bg-white/[0.03] text-white hover:bg-white/10 focus:outline-none"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-menu"
            >
                <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="12" y2="12"></line>
                    <line x1="4" x2="20" y1="6" y2="6"></line>
                    <line x1="4" x2="20" y1="18" y2="18"></line>
                </svg>
                <svg id="close-icon" class="hidden" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>
    </nav>

    {{-- Interactive Mobile Dropdown Menu --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 bg-black/95 backdrop-blur-md animate-[slideDown_0.25s_ease-out]">
        <div class="flex flex-col gap-1.5 px-6 py-4">
            <a href="{{ route('catalog.index') }}" class="mobile-nav-link flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm {{ request()->routeIs('catalog.index') && request('condition') !== 'used' ? 'bg-white/10 font-medium text-white' : 'text-white/65 hover:text-white' }} transition-colors">
                <x-ui.icon name="grid" class="h-4 w-4" />
                <span>Katalog</span>
            </a>
            <a href="{{ route('catalog.index', ['condition' => 'used']) }}" class="mobile-nav-link flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm {{ request()->routeIs('catalog.index') && request('condition') === 'used' ? 'bg-white/10 font-medium text-white' : 'text-white/65 hover:text-white' }} transition-colors">
                <x-ui.icon name="shield-check" class="h-4 w-4" />
                <span>Second Terinspeksi</span>
            </a>

            <div class="mt-2 flex flex-col gap-2 border-t border-white/10 pt-4">
                @guest
                    <a href="{{ route('login') }}" class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-md border border-white/15 text-sm font-medium text-white hover:bg-white/10 transition-colors">
                        <x-ui.icon name="log-in" class="h-4 w-4" />
                        <span>Masuk</span>
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-md bg-white text-sm font-medium text-black hover:bg-neutral-200 transition-colors">
                        <x-ui.icon name="user-plus" class="h-4 w-4" />
                        <span>Daftar</span>
                    </a>
                @endguest

                @auth
                    @if (auth()->user()->isBuyer())
                        <a href="{{ route('buyer.cart.index') }}" class="mobile-nav-link flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm {{ request()->routeIs('buyer.cart.*') ? 'bg-white/10 font-medium text-white' : 'text-white/75 hover:text-white' }}">
                            <x-ui.icon name="shopping-cart" class="h-4 w-4" />
                            <span>Keranjang</span>
                        </a>
                        <a href="{{ route('buyer.profile') }}" class="mobile-nav-link flex items-center gap-2.5 rounded-md px-2.5 py-2 text-sm {{ request()->routeIs('buyer.profile*') || request()->routeIs('buyer.dashboard') || request()->routeIs('buyer.orders.*') ? 'bg-white/10 font-medium text-white' : 'text-white/75 hover:text-white' }}">
                            <x-ui.icon name="user" class="h-4 w-4" />
                            <span>Profil &amp; Pesanan ({{ auth()->user()->name }})</span>
                        </a>
                    @endif

                    @if (auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-md bg-white text-sm font-medium text-black">
                            <x-ui.icon name="layout-dashboard" class="h-4 w-4" />
                            <span>Panel Seller</span>
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="m-0 pt-2">
                        @csrf
                        <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-md border border-white/15 text-sm font-medium text-white/80 hover:bg-white/10">
                            <x-ui.icon name="log-out" class="h-4 w-4" />
                            <span>Keluar</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</header>

{{-- Global Quick-Search Modal (Ctrl+K) --}}
<div
    id="quick-search-modal"
    class="fixed inset-0 z-[60] hidden items-start justify-center bg-black/80 px-4 pt-20 backdrop-blur-sm sm:pt-28"
    role="dialog"
    aria-modal="true"
    aria-label="Pencarian cepat perangkat"
>
    <div id="quick-search-panel" class="w-full max-w-lg overflow-hidden rounded-xl border border-white/15 bg-[#0a0a0a] shadow-2xl">
        <form action="{{ route('catalog.index') }}" method="GET" class="flex items-center gap-3 border-b border-white/10 px-4 py-3.5">
            <x-ui.icon name="search" class="h-4 w-4 shrink-0 text-white/50" />
            <input
                id="quick-search-input"
                type="text"
                name="search"
                placeholder="Cari iPhone, MacBook, iPad, AirPods..."
                autocomplete="off"
                class="w-full bg-transparent text-sm text-white placeholder-white/40 outline-none"
            >
            <button type="button" data-close-quick-search class="cursor-pointer rounded border border-white/15 px-2 py-0.5 text-[10px] text-white/50 hover:text-white transition-colors">
                ESC
            </button>
        </form>

        <div class="p-4 space-y-3">
            <span class="block text-[11px] font-medium uppercase tracking-wider text-white/45">Akses Cepat</span>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('catalog.index', ['category' => 'iphone']) }}" class="rounded-full border border-white/15 bg-black px-3 py-1 text-xs text-white/75 hover:border-white/35 hover:text-white transition-colors">iPhone</a>
                <a href="{{ route('catalog.index', ['category' => 'macbook']) }}" class="rounded-full border border-white/15 bg-black px-3 py-1 text-xs text-white/75 hover:border-white/35 hover:text-white transition-colors">MacBook</a>
                <a href="{{ route('catalog.index', ['category' => 'ipad']) }}" class="rounded-full border border-white/15 bg-black px-3 py-1 text-xs text-white/75 hover:border-white/35 hover:text-white transition-colors">iPad</a>
                <a href="{{ route('catalog.index', ['category' => 'apple-watch']) }}" class="rounded-full border border-white/15 bg-black px-3 py-1 text-xs text-white/75 hover:border-white/35 hover:text-white transition-colors">Apple Watch</a>
                <a href="{{ route('catalog.index', ['condition' => 'used']) }}" class="rounded-full border border-white/15 bg-black px-3 py-1 text-xs text-white/75 hover:border-white/35 hover:text-white transition-colors">Second Terinspeksi</a>
            </div>
        </div>
    </div>
</div>
