@extends('layouts.app')

@section('title', 'Daftar Akun — iStore')

@section('content')
<div class="flex min-h-[78vh] items-center justify-center px-4 py-12" style="animation: fadeIn 0.5s ease-out;">
    <div class="w-full max-w-lg space-y-6">
        <div class="space-y-3 text-center">
            <a href="{{ route('home') }}" class="inline-flex justify-center">
                <x-brand-logo size="lg" :show-text="false" />
            </a>
            <h1 class="text-2xl font-medium tracking-tight text-white sm:text-3xl">
                Daftar Akun Pembeli
            </h1>
            <p class="text-sm text-white/60">
                Buat akun untuk menyimpan keranjang belanja dan memantau pesanan Anda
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

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-xs font-medium text-white/80">
                        Nama Lengkap
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autocomplete="name"
                        class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                    >
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-medium text-white/80">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            autocomplete="username"
                            class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                        >
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-xs font-medium text-white/80">
                            Nomor Telepon (Opsional)
                        </label>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                        >
                    </div>
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-xs font-medium text-white/80">
                        Alamat Pengiriman Utama (Opsional)
                    </label>
                    <textarea
                        id="address"
                        name="address"
                        rows="2"
                        placeholder="Jalan, nomor rumah, kecamatan, kota, kode pos"
                        class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                    >{{ old('address') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-1.5 block text-xs font-medium text-white/80">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 pr-14 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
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

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-xs font-medium text-white/80">
                            Konfirmasi Kata Sandi
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-md border border-white/15 bg-black px-3.5 py-2.5 text-sm text-white placeholder-white/35 outline-none transition-colors focus:border-white/50"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-2 inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-white px-6 text-sm font-medium text-black transition-all hover:bg-neutral-200 active:scale-[0.98]"
                >
                    <x-ui.icon name="user-plus" class="h-4 w-4" />
                    <span>Buat Akun Pembeli</span>
                </button>
            </form>

            <div class="mt-6 border-t border-white/10 pt-5 text-center text-xs text-white/60">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-medium text-white underline underline-offset-4 hover:opacity-80 transition-opacity">
                    Masuk di sini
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
