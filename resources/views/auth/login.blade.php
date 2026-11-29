@extends('layouts.app')

@section('title', 'Masuk — iStore')

@section('content')
<div class="flex min-h-[78vh] items-center justify-center px-4 py-12" style="animation: fadeIn 0.5s ease-out;">
    <div class="w-full max-w-md space-y-6">
        <div class="space-y-3 text-center">
            <a href="{{ route('home') }}" class="inline-flex justify-center">
                <x-brand-logo size="lg" :show-text="false" />
            </a>
            <h1 class="text-2xl font-medium tracking-tight text-white sm:text-3xl">
                Masuk ke iStore
            </h1>
            <p class="text-sm text-white/60">
                Kelola keranjang belanja, pesanan, dan pembayaran Anda
            </p>
        </div>

        <div class="rounded-xl border border-white/10 bg-[#0a0a0a] p-7 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-rose-500/30 bg-rose-950/40 p-4 text-xs text-rose-300">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-xs font-medium text-white/80">
                        Alamat Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-xs font-medium text-white/80">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 pr-16 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                        >
                        <button
                            type="button"
                            data-toggle-password="password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-xs text-white/50 hover:text-white transition-colors"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex cursor-pointer items-center gap-2 text-white/60">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                            class="rounded border-white/20 bg-black text-white focus:ring-white/40"
                        >
                        Ingat saya
                    </label>
                </div>

                <button
                    type="submit"
                    class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-white px-6 text-sm font-medium text-black transition-all hover:bg-neutral-200 active:scale-[0.98]"
                >
                    <x-ui.icon name="log-in" class="h-4 w-4" />
                    <span>Masuk</span>
                </button>
            </form>

            <div class="mt-6 border-t border-white/10 pt-5 text-center text-xs text-white/60">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="font-medium text-white underline underline-offset-4 hover:opacity-80 transition-opacity">
                    Daftar sebagai Pembeli
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.getAttribute('data-toggle-password'));
                if (!input) return;
                const isPwd = input.type === 'password';
                input.type = isPwd ? 'text' : 'password';
                btn.textContent = isPwd ? 'Tutup' : 'Lihat';
            });
        });
    })();
</script>
@endsection
