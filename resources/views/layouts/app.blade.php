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
@php
    // Halaman yang punya foto hero: navbar transparan saat di paling atas
    $punyaHero = request()->routeIs('home', 'about', 'contact');

    $menu = [['Beranda', route('home'), 'home'], ['Tentang', route('about'), 'about'], ['Kontak', route('contact'), 'contact']];
    $pendingCount = 0;
    if (auth()->check()) {
        $menu[] = ['Pesanan Saya', route('orders.index'), 'orders.*'];
        $pendingCount = \App\Models\Order::where('user_id', auth()->id())->where('status', 'menunggu_bayar')->count();
        if (auth()->user()->role === 'admin') {
            $menu[] = ['Admin', url('/admin'), 'admin*'];
        }
    }
@endphp

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap');
        #navbar, footer { font-family: 'Figtree', sans-serif; }
        .brand { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -.02em; }
        #navbar { color: #fff; transition: background-color .25s, color .25s, box-shadow .25s; }
        #navbar.solid { background: #fff; color: #10243e; box-shadow: 0 2px 16px rgba(16,36,62,.12); }
        #navbar .nav-link { border-radius: 999px; padding: .5rem .9rem; font-weight: 700; font-size: .875rem; }
        #navbar .nav-link:hover, #navbar .nav-link.active { background: rgba(127,150,180,.22); }
    </style>
    <nav id="navbar" data-hero="{{ $punyaHero ? '1' : '0' }}" class="fixed inset-x-0 top-0 z-50 {{ $punyaHero ? '' : 'solid' }}">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="brand text-2xl font-extrabold">Tiket<span class="text-[#ff5a1f]">App</span></a>

            <div class="hidden md:flex items-center gap-1">
                @foreach ($menu as [$label, $url, $pola])
                    <a href="{{ $url }}" class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}">
                        {{ $label }}
                        @if ($pola === 'orders.*' && $pendingCount > 0)
                            <span class="ml-1 rounded-full bg-[#ff5a1f] text-white text-xs px-1.5">{{ $pendingCount > 9 ? '9+' : $pendingCount }}</span>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="hidden md:flex items-center gap-2">
                @auth
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open" class="nav-link max-w-[180px] truncate">{{ auth()->user()->name }} ▾</button>
                        <div x-show="open" x-transition style="display:none" class="absolute right-0 mt-2 w-60 rounded-2xl bg-white text-[#10243e] shadow-xl border border-slate-200 p-2 text-sm">
                            <p class="px-3 py-2 text-slate-500 truncate border-b border-slate-100">{{ auth()->user()->email }}</p>
                            <a href="{{ route('orders.index') }}" class="block px-3 py-2 rounded-xl font-bold hover:bg-slate-100">Pesanan Saya</a>
                            @if (auth()->user()->role === 'admin')
                                <a href="/admin" class="block px-3 py-2 rounded-xl font-bold hover:bg-slate-100">Dashboard Admin</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-2 rounded-xl font-bold text-rose-600 hover:bg-rose-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#ff5a1f] text-white text-sm font-bold px-5 py-2">Daftar</a>
                @endauth
            </div>

            <button type="button" id="menuButton" onclick="toggleMobileMenu()" aria-label="Buka menu" aria-expanded="false" class="md:hidden text-2xl w-10 h-10">☰</button>
        </div>

        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-100 bg-white text-[#10243e] px-4 py-3 font-bold max-h-[80vh] overflow-y-auto">
            @foreach ($menu as [$label, $url, $pola])
                <a href="{{ $url }}" class="block py-2.5">{{ $label }} @if ($pola === 'orders.*' && $pendingCount > 0) ({{ $pendingCount }}) @endif</a>
            @endforeach
            <div class="border-t border-slate-100 mt-2 pt-2">
                @auth
                    <p class="py-1 text-sm font-medium text-slate-500 truncate">{{ auth()->user()->name }}, {{ auth()->user()->email }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="py-2.5 text-rose-600">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2.5">Masuk</a>
                    <a href="{{ route('register') }}" class="block text-center rounded-full bg-[#ff5a1f] text-white py-2.5">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Halaman tanpa foto hero diberi jarak setinggi navbar --}}
    @unless ($punyaHero)
        <div class="h-16 shrink-0"></div>
    @endunless

    <script>
        (() => {
            const navbar = document.getElementById('navbar');
            const menu = document.getElementById('mobileMenu');
            const paint = () => navbar.classList.toggle('solid',
                navbar.dataset.hero !== '1' || window.scrollY > 20 || !menu.classList.contains('hidden'));
            const button = document.getElementById('menuButton');
            button.addEventListener('click', () => {
                button.setAttribute('aria-expanded', !menu.classList.contains('hidden'));
                paint();
            });
            window.addEventListener('scroll', paint, { passive: true });
            paint();
        })();
    </script>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-[#10243e] text-slate-300 text-sm {{ request()->routeIs('home') ? 'pb-16 md:pb-0' : '' }}">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
                <div class="col-span-2">
                    <p class="brand text-3xl font-extrabold text-white">Tiket<span class="text-[#ff5a1f]">App</span></p>
                    <p class="mt-3 max-w-xs">Pesan tiket konser, festival, dan acara favoritmu dalam satu tempat.</p>
                    <p class="mt-5 font-bold text-white">Metode pembayaran</p>
                    <div class="flex flex-wrap gap-2 mt-2">
                        @foreach (['QRIS', 'Transfer Bank', 'Virtual Account'] as $bayar)
                            <span class="rounded-lg bg-white text-[#10243e] font-bold text-xs px-3 py-2">{{ $bayar }}</span>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="font-bold text-white mb-3">Produk</h2>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}#events" class="hover:text-white">Tiket Event</a></li>
                        @foreach (['Hotel', 'Tiket Pesawat', 'Kereta Api', 'Bus & Shuttle'] as $produk)
                            <li class="text-slate-400">{{ $produk }} <span class="text-xs text-amber-300">segera</span></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h2 class="font-bold text-white mb-3">Perusahaan</h2>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about') }}" class="hover:text-white">Tentang kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">Hubungi kami</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="hover:text-white">Pesanan Saya</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-white">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white">Daftar</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="col-span-2 md:col-span-1">
                    <h2 class="font-bold text-white mb-3">Kenapa TiketApp?</h2>
                    <ul class="space-y-2">
                        @foreach (['100% tiket resmi', 'Konfirmasi instan', 'Pembayaran aman', 'Bantuan 24/7'] as $poin)
                            <li>{{ $poin }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/10">
                <h2 class="font-bold text-white mb-3">Cari event di kota populer</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach (['Jakarta', 'Bandung', 'Surabaya', 'Bali', 'Yogyakarta', 'Semarang', 'Malang', 'Medan'] as $kota)
                        <a href="{{ route('home', ['search' => $kota]) }}#events" class="rounded-full border border-white/20 px-4 py-1.5 hover:bg-white hover:text-[#10243e]">{{ $kota }}</a>
                    @endforeach
                </div>
            </div>

            <p class="mt-8 pt-6 border-t border-white/10 text-slate-400">&copy; {{ date('Y') }} TiketApp, by arwani_dev</p>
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