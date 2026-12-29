@section('title', 'Masuk Akun — TiketApp')

<x-guest-layout>
    @php
        $foto = fn ($id, $w = 1200) => "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?auto=compress&cs=tinysrgb&w={$w}";
        $sideHero = $foto(13230484, 1400);
        $hotelThumb = $foto(258154, 500);
    @endphp

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap');
        .tk-auth { font-family: 'Figtree', sans-serif; }
        .tk-auth h1, .tk-auth h2, .tk-auth h3 { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -.02em; }
        .tk-auth :focus-visible { outline: 3px solid #ff5a1f; outline-offset: 2px; }
    </style>

    <div class="tk-auth grid grid-cols-1 lg:grid-cols-12 min-h-[600px]">

        {{-- SEBELAH KIRI: TEKS & GAMBAR TEMA TIKETAPP --}}
        <div class="relative lg:col-span-6 bg-[#10243e] text-white p-7 sm:p-10 flex flex-col justify-between bg-cover bg-center" style="background-image:url('{{ $sideHero }}')">
            <div class="absolute inset-0 bg-gradient-to-t from-[#10243e] via-[#10243e]/75 to-[#10243e]/35"></div>

            {{-- Brand & Kategori --}}
            <div class="relative z-10 flex items-center justify-between gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 font-extrabold text-xl tracking-tight text-white">
                    <span class="w-9 h-9 rounded-lg bg-[#ff5a1f] text-white flex items-center justify-center font-extrabold text-base">T</span>
                    <span>TiketApp</span>
                </a>
                <span class="rounded-full bg-white/15 border border-white/20 px-3 py-1 text-xs font-bold text-slate-100">
                    Konser · Kereta · Hotel
                </span>
            </div>

            {{-- Headline & Ringkasan Layanan --}}
            <div class="relative z-10 my-8">
                <span class="inline-block rounded-full bg-[#ff5a1f] px-3 py-1 text-xs font-bold text-white mb-3">
                    Selamat Datang Kembali
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight text-white">
                    Lanjutkan rencanamu bersama TiketApp.
                </h1>
                <p class="mt-3 text-sm sm:text-base text-slate-200 leading-relaxed max-w-lg">
                    Masuk untuk cek e-ticket konser, jadwal perjalanan kereta, atau reservasi hotel yang sudah kamu simpan.
                </p>

                <div class="mt-6 grid grid-cols-3 gap-3 text-left">
                    <div class="rounded-[0.875rem] bg-white/10 border border-white/15 p-3">
                        <p class="text-xs font-extrabold text-white">Tiket Event</p>
                        <p class="text-xs text-slate-200 mt-0.5">Konser &amp; festival resmi</p>
                    </div>
                    <div class="rounded-[0.875rem] bg-white/10 border border-white/15 p-3">
                        <p class="text-xs font-extrabold text-white">Kereta Api</p>
                        <p class="text-xs text-slate-200 mt-0.5">Perjalanan antarkota</p>
                    </div>
                    <div class="rounded-[0.875rem] bg-white/10 border border-white/15 p-3">
                        <p class="text-xs font-extrabold text-white">Hotel</p>
                        <p class="text-xs text-slate-200 mt-0.5">Menginap dekat venue</p>
                    </div>
                </div>
            </div>

            {{-- Cuplikan Visual Bawah --}}
            <div class="relative z-10 flex items-center gap-3.5 pt-4 border-t border-white/15">
                <img src="{{ $hotelThumb }}" alt="Penginapan dan hotel dekat lokasi acara" loading="lazy" class="w-16 h-12 rounded-[0.875rem] object-cover shrink-0 border border-white/20">
                <p class="text-xs sm:text-sm text-slate-200 leading-snug">
                    Akses kode QR e-ticket lebih praktis saat check-in acara maupun perjalananmu.
                </p>
            </div>
        </div>

        {{-- SEBELAH KANAN: FORM LOGIN --}}
        <div class="lg:col-span-6 p-7 sm:p-10 lg:p-12 flex flex-col justify-center bg-white text-[#10243e]">
            <div class="w-full max-w-md mx-auto">
                <p class="text-xs font-bold uppercase tracking-wider text-[#0b64d8]">
                    Masuk ke Akun TiketApp
                </p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#10243e]">
                    {{ __('Log in') }}
                </h2>
                <p class="mt-1.5 text-sm text-slate-600">
                    Masukkan email dan password akun kamu untuk melanjutkan.
                </p>

                <!-- Session Status -->
                <x-auth-session-status class="mt-4 mb-2" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="font-bold text-[#10243e]" />
                        <x-text-input
                            id="email"
                            class="block mt-1.5 w-full rounded-[0.875rem] border-slate-300 px-4 py-2.5 text-[#10243e] focus:border-[#0b64d8] focus:ring-[#0b64d8]"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="font-bold text-[#10243e]" />
                        <x-text-input
                            id="password"
                            class="block mt-1.5 w-full rounded-[0.875rem] border-slate-300 px-4 py-2.5 text-[#10243e] focus:border-[#0b64d8] focus:ring-[#0b64d8]"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password kamu"
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-[#0b64d8] shadow-sm focus:ring-[#0b64d8]" name="remember">
                            <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-bold text-[#0b64d8] hover:underline">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full min-h-[48px] rounded-full bg-[#ff5a1f] hover:bg-[#e04a12] text-white font-bold text-sm sm:text-base px-5 py-3 shadow-md transition cursor-pointer"
                        >
                            {{ __('Log in') }}
                        </button>
                    </div>

                    <!-- Register Link -->
                    @if (Route::has('register'))
                        <div class="pt-2 text-center text-sm text-slate-600">
                            Belum punya akun TiketApp?
                            <a
                                href="{{ route('register') }}"
                                class="ms-1 font-bold text-[#0b64d8] hover:underline"
                            >
                                {{ __('Register') }}
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

    </div>
</x-guest-layout>