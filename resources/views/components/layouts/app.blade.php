<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'iStore — Retailer Independen Apple' }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-black text-white antialiased overflow-x-hidden selection:bg-white/20 selection:text-white">
    @include('partials.navbar')

    {{-- Main Content --}}
    <main class="flex-grow">
        @if (session('success'))
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6">
                <div class="rounded-lg border border-emerald-500/30 bg-emerald-950/40 px-4 py-3 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('warning'))
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6">
                <div class="rounded-lg border border-amber-500/30 bg-amber-950/40 px-4 py-3 text-sm text-amber-300">
                    {{ session('warning') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6">
                <div class="rounded-lg border border-rose-500/30 bg-rose-950/40 px-4 py-3 text-sm text-rose-300">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    @include('partials.footer')

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');
            if (!btn || !menu) return;

            function setOpen(open) {
                menu.classList.toggle('hidden', !open);
                if (menuIcon) menuIcon.classList.toggle('hidden', open);
                if (closeIcon) closeIcon.classList.toggle('hidden', !open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            btn.addEventListener('click', function () {
                const isOpen = btn.getAttribute('aria-expanded') === 'true';
                setOpen(!isOpen);
            });

            menu.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    setOpen(false);
                });
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                    setOpen(false);
                }
            });
        })();
    </script>
</body>
</html>
