<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tiket & Hotel')</title>

    {{-- Tailwind CDN (opsi cepat) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 flex flex-col antialiased">

    {{-- ===== NAVBAR ===== --}}
    <nav class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 shadow-sm">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">

                {{-- BRAND --}}
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5 shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white text-lg shadow-md shadow-orange-500/25 group-hover:scale-105 transition-transform">
                        🎫
                    </span>
                    <div class="leading-tight">
                        <span class="block text-base font-black text-slate-900 tracking-tight">
                            Tiket<span class="text-orange-500">App</span>
                        </span>
                        <span class="hidden sm:block text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                            Event & Hiburan
                        </span>
                    </div>
                </a>

                {{-- DESKTOP MENU --}}
                <div class="hidden md:flex items-center gap-1 text-sm">
                    @php
                        $isHome = request()->routeIs('home');
                    @endphp
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded-xl font-semibold transition
                              {{ $isHome
                                  ? 'bg-blue-50 text-blue-600'
                                  : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Beranda
                    </a>

                    @auth
                        @php
                            $isOrders = request()->routeIs('orders.*');
                            $pendingCount = \App\Models\Order::where('pengguna_id', auth()->id())
                                ->where('status', 'menunggu_bayar')
                                ->count();
                        @endphp

                        <a href="{{ route('orders.index') }}"
                           class="relative px-3 py-2 rounded-xl font-semibold transition inline-flex items-center gap-1.5
                                  {{ $isOrders
                                      ? 'bg-blue-50 text-blue-600'
                                      : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Pesanan Saya
                            @if ($pendingCount > 0)
                                <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-orange-500 text-white text-[10px] font-black shadow-sm">
                                    {{ $pendingCount > 9 ? '9+' : $pendingCount }}
                                </span>
                            @endif
                        </a>

                        @if (auth()->user()->role === 'admin')
                            <a href="/admin"
                               class="px-3 py-2 rounded-xl font-semibold transition
                                      {{ request()->is('admin*')
                                          ? 'bg-blue-50 text-blue-600'
                                          : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                                Admin
                            </a>
                        @endif
                    @endauth
                </div>

                {{-- RIGHT: USER AREA / AUTH --}}
                <div class="hidden md:flex items-center gap-2">

                    @auth
                        {{-- DROPDOWN USER --}}
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open"
                                    class="flex items-center gap-2 px-2 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition">
                                @php
                                    $initial = strtoupper(substr(auth()->user()->name, 0, 1));
                                @endphp
                                <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                                    {{ $initial }}
                                </span>
                                <span class="text-sm font-semibold text-slate-700 max-w-[120px] truncate">
                                    {{ auth()->user()->name }}
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open" x-transition
                                 class="absolute right-0 mt-2 w-60 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 overflow-hidden"
                                 style="display: none;">

                                {{-- User info header --}}
                                <div class="px-4 py-3 bg-gradient-to-br from-slate-50 to-slate-100 border-b border-slate-100">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-sm font-bold flex items-center justify-center shadow-sm">
                                            {{ $initial }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-900 truncate">
                                                {{ auth()->user()->name }}
                                            </p>
                                            <p class="text-[11px] text-slate-500 truncate">
                                                {{ auth()->user()->email }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Menu items --}}
                                <div class="p-1.5">
                                    <a href="{{ route('orders.index') }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                                        <span class="text-base">🎟️</span>
                                        Pesanan Saya
                                    </a>
                                    @if (auth()->user()->role === 'admin')
                                        <a href="/admin"
                                           class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                                            <span class="text-base">⚙️</span>
                                            Dashboard Admin
                                        </a>
                                    @endif
                                </div>

                                {{-- Logout --}}
                                <div class="border-t border-slate-100 p-1.5">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 transition">
                                            <span class="text-base">🚪</span>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 shadow-md shadow-orange-500/25 transition">
                            Daftar
                        </a>
                    @endauth
                </div>

                {{-- MOBILE HAMBURGER --}}
                <button type="button" onclick="toggleMobileMenu()"
                        class="md:hidden w-10 h-10 rounded-xl hover:bg-slate-100 flex items-center justify-center transition">
                    <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- MOBILE MENU (DROPDOWN) --}}
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-100 bg-white">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100">
                    🏠 Beranda
                </a>

                @auth
                    <a href="{{ route('orders.index') }}"
                       class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        <span>🎟️ Pesanan Saya</span>
                        @if ($pendingCount ?? 0 > 0)
                            <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-orange-500 text-white text-[10px] font-black">
                                {{ $pendingCount }}
                            </span>
                        @endif
                    </a>

                    @if (auth()->user()->role === 'admin')
                        <a href="/admin"
                           class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            ⚙️ Admin
                        </a>
                    @endif

                    <div class="border-t border-slate-100 pt-2 mt-2">
                        <div class="px-3 py-2 flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2 px-3 py-2.5 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-slate-100 pt-2 mt-2 space-y-1">
                        <a href="{{ route('login') }}"
                           class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100 text-center">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="block px-3 py-2.5 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-orange-500 to-amber-500 shadow-md shadow-orange-500/25 text-center">
                            Daftar Sekarang
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-white border-t border-slate-200/80 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-8">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 md:gap-10">

                {{-- Brand --}}
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-orange-500 to-amber-500 flex items-center justify-center text-white text-lg shadow-md shadow-orange-500/25">
                            🎫
                        </span>
                        <span class="text-base font-black text-slate-900 tracking-tight">
                            Tiket<span class="text-orange-500">App</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed max-w-xs">
                        Solusi hiburan & atraksi terlengkap. Pesan tiket konser, festival, dan event favoritmu dengan harga terbaik.
                    </p>
                </div>

                {{-- Navigasi --}}
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-400 mb-3">Navigasi</h5>
                    <ul class="space-y-1.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-600 hover:text-orange-500 font-medium transition">Beranda</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="text-slate-600 hover:text-orange-500 font-medium transition">Pesanan Saya</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-slate-600 hover:text-orange-500 font-medium transition">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="text-slate-600 hover:text-orange-500 font-medium transition">Daftar</a></li>
                        @endauth
                    </ul>
                </div>

                {{-- Trust --}}
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-400 mb-3">Kenapa TiketApp?</h5>
                    <ul class="space-y-1.5 text-xs text-slate-600 font-medium">
                        <li class="flex items-center gap-1.5">
                            <span class="text-emerald-500">✓</span> 100% Tiket Resmi
                        </li>
                        <li class="flex items-center gap-1.5">
                            <span class="text-emerald-500">✓</span> Konfirmasi Instan
                        </li>
                        <li class="flex items-center gap-1.5">
                            <span class="text-emerald-500">✓</span> Pembayaran Aman
                        </li>
                        <li class="flex items-center gap-1.5">
                            <span class="text-emerald-500">✓</span> Support 24/7
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <span>&copy; {{ date('Y') }} <b class="text-slate-700">TiketApp</b> — by Ahmad Afandi</span>
                <span class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Sistem beroperasi normal
                </span>
            </div>
        </div>
    </footer>

    {{-- Alpine.js untuk dropdown (kalau belum ada) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Mobile menu toggle --}}
    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }
    </script>

    @stack('scripts')
</body>

</html>
