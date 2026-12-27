@extends('layouts.app')

@section('title', 'TiketApp — Tiket Konser, Festival, dan Acara')

@section('content')
@php
    // Ganti foto di sini. Untuk produksi, unduh lalu simpan di public/images.
    $foto = fn ($id, $w = 800) => "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?auto=compress&cs=tinysrgb&w={$w}";
    $hero = $foto(13230484, 1920);

    $tabs = ['Tiket Pesawat' => 'Segera', 'Hotel & Penginapan' => 'Promo', 'Kereta Api' => null, 'Bus & Shuttle' => null];

    // label => [nama untuk modal, id foto]
    $services = [
        'Hotel' => ['Hotel & Villa', 258154], 'Penerbangan' => ['Tiket Pesawat', 46148],
        'Kereta Api' => ['Kereta Api', 302428], 'Xperience' => ['Wisata & Atraksi', 784916],
        'Rental Mobil' => ['Sewa Rental Kendaraan', 170811], 'PayLater' => ['TiketApp PayLater', 4968391],
    ];

    $promos = [
        ['Pengguna baru', 'Diskon s.d 30%', 'Kupon untuk pesanan pertamamu', 'TIKETBARU30', 37790569],
        ['Konser akhir pekan', 'Cashback Rp 50.000', 'Untuk semua pembelian kategori festival', 'FESTIVALHEMAT', 20532119],
        ['Bayar pakai QRIS', 'Bebas biaya layanan', 'Scan QRIS tanpa biaya admin', 'BEBASADMIN', 40576004],
    ];

    $keunggulan = [
        '100% tiket resmi' => 'Diterbitkan bekerja sama dengan promotor dan penyelenggara acara resmi.',
        'Konfirmasi instan' => 'Setelah pembayaran terverifikasi, e-ticket dan kode QR langsung aktif di akunmu.',
        'Pembayaran praktis' => 'QRIS, transfer bank, dan virtual account dengan konfirmasi otomatis.',
        'Bantuan 24/7' => 'Tim kami siap membantu kapan saja ada kendala pada tiketmu.',
    ];
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap');
    .tk { font-family: 'Figtree', sans-serif; }
    .tk h1, .tk h2, .tk h3 { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -.02em; }
    .tk :focus-visible { outline: 3px solid #ff5a1f; outline-offset: 2px; }
    .tk .event-filter-btn { border: 1px solid #cbd5e1; background: #fff; }
    .tk .event-filter-btn[aria-pressed="true"] { background: #10243e; border-color: #10243e; color: #fff; }
    .tk .rounded-xl { border-radius: 1.25rem; }
    .tk .rounded-lg { border-radius: .875rem; }
    .tk .event-filter-btn, .tk form button[type="submit"] { border-radius: 999px; }
    .tk .scroll-x { scrollbar-width: none; }
    html { scroll-behavior: smooth; }
    @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
</style>

<div class="tk bg-white text-[#10243e] pb-20">

    {{-- HERO --}}
    <header class="relative bg-[#10243e] bg-cover bg-center text-white pt-16 pb-20 md:pt-28" style="background-image:url('{{ $hero }}')">
        <div class="absolute inset-0 bg-gradient-to-t from-[#10243e] via-[#10243e]/60 to-[#10243e]/20"></div>
        <div class="relative max-w-6xl mx-auto px-4">
            <h1 class="text-4xl md:text-7xl font-extrabold leading-none max-w-3xl">Mau nonton apa hari ini?</h1>
            <p class="mt-4 mb-8 max-w-xl text-base md:text-lg text-slate-100">Konser, festival musik, seminar, dan hiburan favoritmu. Pesan online, e-ticket langsung masuk akun.</p>

            <div class="bg-white text-[#10243e] rounded-xl p-4 md:p-5 shadow-2xl">
                <nav class="flex gap-6 overflow-x-auto border-b border-slate-200 mb-4 text-sm font-bold whitespace-nowrap">
                    <a href="#events" class="pb-3 border-b-[3px] border-[#ff5a1f]">Tiket Event</a>
                    @foreach ($tabs as $nama => $label)
                        <button type="button" onclick="openComingSoonModal(@js($nama))" class="pb-3 text-slate-500 hover:text-[#10243e]">
                            {{ $nama }}
                            @if ($label) <span class="ml-1 text-xs text-[#c2410c]">{{ $label }}</span> @endif
                        </button>
                    @endforeach
                </nav>

                <form action="{{ route('home') }}" method="GET">
                    <div class="grid md:grid-cols-12 gap-3">
                        <label class="md:col-span-7 border border-slate-300 rounded-lg px-4 py-2 focus-within:border-[#0b64d8]">
                            <span class="block text-xs text-slate-500">Cari event atau tempat</span>
                            <input type="text" name="search" id="searchInput" value="{{ request('search') }}" placeholder="Nama konser, artis, festival, atau kota" class="w-full bg-transparent font-bold focus:outline-none">
                        </label>
                        <div class="md:col-span-3 border border-slate-300 rounded-lg px-4 py-2">
                            <span class="block text-xs text-slate-500">Waktu acara</span>
                            <span class="font-bold">Semua tanggal</span>
                        </div>
                        <button type="submit" class="md:col-span-2 min-h-[56px] rounded-lg bg-[#ff5a1f] hover:bg-[#e04a12] text-white font-bold">Cari tiket</button>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-3 text-sm">
                        <span class="text-slate-500">Kota populer:</span>
                        @foreach (['Jakarta', 'Bandung', 'Surabaya', 'Bali', 'Yogyakarta'] as $kota)
                            <button type="button" onclick="setCitySearch(@js($kota))" class="font-medium text-[#0b64d8] hover:underline">{{ $kota }}</button>
                        @endforeach
                        @if (request('search'))
                            <a href="{{ route('home') }}" class="ml-auto text-slate-500 underline">Hapus pencarian</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
        <svg class="absolute bottom-0 inset-x-0 w-full h-10 text-white" viewBox="0 0 1440 40" preserveAspectRatio="none" fill="currentColor" aria-hidden="true"><path d="M0 22C240 44 480 0 720 14s480 34 720 4V40H0Z"/></svg>
    </header>

    {{-- BAR CARI MENEMPEL --}}
    <div id="stickyBar" class="fixed top-0 inset-x-0 z-40 bg-white/95 backdrop-blur shadow -translate-y-full invisible transition-all">
        <form action="{{ route('home') }}" method="GET" class="max-w-3xl mx-auto px-4 py-2 flex gap-2">
            <input type="search" name="search" value="{{ request('search') }}" aria-label="Cari event" placeholder="Cari konser, artis, atau kota" class="min-w-0 flex-1 rounded-full bg-slate-100 px-4 py-2">
            <button type="submit" class="bg-[#ff5a1f] text-white font-bold px-5">Cari</button>
        </form>
    </div>

    <div class="max-w-6xl mx-auto px-4">

        {{-- LAYANAN --}}
        <div class="grid grid-cols-4 md:grid-cols-8 gap-3 mt-8 text-center text-xs md:text-sm font-bold">
            <a href="#events">
                <img src="{{ $foto(1190297, 240) }}" alt="" class="aspect-square w-full object-cover rounded-lg mb-2 bg-slate-200">Tiket Event
            </a>
            @foreach ($services as $label => [$nama, $id])
                <button type="button" onclick="openComingSoonModal(@js($nama))" class="font-bold">
                    <img src="{{ $foto($id, 240) }}" alt="" loading="lazy" class="aspect-square w-full object-cover rounded-lg mb-2 bg-slate-200">{{ $label }}
                </button>
            @endforeach
            <button type="button" onclick="copyPromo('TIKETHEMAT')" class="font-bold">
                <span class="aspect-square w-full rounded-lg mb-2 bg-[#ff5a1f] text-white flex items-center justify-center text-2xl font-extrabold">%</span>Kode Promo
            </button>
        </div>

        {{-- PROMO --}}
        <h2 class="text-2xl font-extrabold mt-12 mb-4">Promo hari ini</h2>
        <div class="flex md:grid md:grid-cols-3 gap-4 overflow-x-auto snap-x">
            @foreach ($promos as [$jenis, $judul, $ket, $kode, $id])
                <article class="relative shrink-0 w-[85%] md:w-auto snap-start rounded-xl overflow-hidden bg-[#10243e] bg-cover bg-center text-white" style="background-image:url('{{ $foto($id) }}')">
                    <div class="h-full bg-gradient-to-t from-black/90 to-black/30 p-5 pt-20">
                        <p class="text-sm font-medium">{{ $jenis }}</p>
                        <h3 class="text-2xl font-extrabold">{{ $judul }}</h3>
                        <p class="text-sm text-slate-200">{{ $ket }}</p>
                        <button type="button" onclick="copyPromo(@js($kode))" class="mt-3 bg-white text-[#10243e] rounded-md px-3 py-1.5 text-sm font-bold">Salin {{ $kode }}</button>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- DESTINASI --}}
        <h2 class="text-2xl font-extrabold mt-14 mb-4">Seru-seruan di kota mana?</h2>
        <div class="scroll-x flex gap-4 overflow-x-auto snap-x pb-2">
            @foreach (['Jakarta' => '#0b64d8', 'Bandung' => '#0f766e', 'Surabaya' => '#c2410c', 'Bali' => '#be185d', 'Yogyakarta' => '#6d28d9'] as $kota => $warna)
                <a href="{{ route('home', ['search' => $kota]) }}#events" class="snap-start shrink-0 w-40 md:flex-1 h-52 rounded-xl bg-cover bg-center flex items-end p-4 text-white text-xl font-extrabold hover:-translate-y-1 transition" style="background-color:{{ $warna }};background-image:linear-gradient(to top,rgba(0,0,0,.6),transparent),url('{{ asset('images/kota/'.strtolower($kota).'.jpg') }}')">{{ $kota }}</a>
            @endforeach
        </div>

        {{-- DAFTAR EVENT --}}
        <section id="events" class="mt-14">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-3xl font-extrabold">Event pilihan</h2>
                    <p class="text-slate-500">Amankan tiketmu sebelum kuotanya habis.</p>
                </div>
                <div class="flex flex-wrap gap-2 text-sm font-bold">
                    <button type="button" id="btn-filter-all" aria-pressed="true" onclick="filterEvents('all')" class="event-filter-btn rounded-md px-3 py-1.5">Semua ({{ $events->count() }})</button>
                    <button type="button" id="btn-filter-available" aria-pressed="false" onclick="filterEvents('available')" class="event-filter-btn rounded-md px-3 py-1.5">Tersedia saja</button>
                    <button type="button" id="btn-filter-cheapest" aria-pressed="false" onclick="sortEvents()" class="event-filter-btn rounded-md px-3 py-1.5">Harga termurah</button>
                    <button type="button" id="btn-filter-favorite" aria-pressed="false" onclick="filterEvents('favorite')" class="event-filter-btn rounded-md px-3 py-1.5">Favorit (<span id="favCount">0</span>)</button>
                </div>
            </div>

            @if ($events->isEmpty())
                <div class="bg-slate-100 rounded-xl p-10 text-center">
                    <h3 class="text-xl font-extrabold">
                        {{ request('search') ? 'Event "'.request('search').'" tidak ditemukan' : 'Belum ada event tersedia' }}
                    </h3>
                    <p class="text-slate-600 mt-2">{{ request('search') ? 'Coba nama kota atau kata kunci lain.' : 'Cek lagi beberapa saat lagi.' }}</p>
                    <a href="{{ route('home') }}" class="inline-block mt-5 bg-[#0b64d8] text-white font-bold rounded-lg px-5 py-2.5">Tampilkan semua event</a>
                </div>
            @else
                <div id="eventGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-10">
                    @foreach ($events as $event)
                        @php
                            $hasTickets = $event->tickets->isNotEmpty();
                            $totalQuota = $event->tickets->sum('quota');
                            $minPrice = $hasTickets ? $event->tickets->min('price') : null;
                            $isSoldOut = $hasTickets && $totalQuota <= 0;
                            $status = ! $hasTickets ? 'Segera hadir' : ($isSoldOut ? 'Habis terjual' : ($totalQuota <= 10 ? "Sisa {$totalQuota} tiket" : 'Tersedia'));
                        @endphp
                        <div class="event-card relative flex flex-col" data-id="{{ $event->getKey() }}" data-quota="{{ $totalQuota }}" data-price="{{ $minPrice ?? 999999999 }}">
                        <button type="button" onclick="toggleFavorite(this)" aria-label="Simpan ke favorit" aria-pressed="false" class="fav-btn absolute z-10 top-3 right-3 w-10 h-10 rounded-full bg-white text-xl text-[#e11d48] shadow">♡</button>
                        <a href="{{ route('events.show', $event) }}" class="group flex flex-col flex-1">
                            <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-200">
                                <img src="{{ $event->banner ? asset('storage/'.$event->image) : $foto(41672060) }}" alt="{{ $event->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-300 {{ $isSoldOut ? 'grayscale' : '' }}">
                                <span class="absolute top-3 left-3 rounded-md px-2.5 py-1 text-xs font-bold {{ $hasTickets && ! $isSoldOut && $totalQuota <= 10 ? 'bg-[#ff5a1f] text-white' : 'bg-white text-[#10243e]' }}">{{ $status }}</span>
                            </div>
                            <p class="mt-3 text-sm font-bold text-[#0b64d8]">{{ $event->date?->format('d M Y') ?? 'Tanggal segera' }}</p>
                            <h3 class="text-xl font-extrabold leading-tight line-clamp-2 group-hover:underline">{{ $event->name }}</h3>
                            <p class="text-sm text-slate-500 truncate">{{ $event->venue }}</p>
                            <p class="text-sm text-slate-500">{{ $event->tickets->count() }} pilihan tiket, e-ticket instan</p>
                            <div class="mt-auto pt-3 flex items-center justify-between">
                                <span class="text-lg font-extrabold">{{ $minPrice !== null ? 'Rp '.number_format($minPrice, 0, ',', '.') : 'Harga belum rilis' }}</span>
                                <span class="rounded-lg px-4 py-2 text-sm font-bold {{ $isSoldOut ? 'bg-slate-200 text-slate-600' : 'bg-[#0b64d8] text-white' }}">{{ $isSoldOut ? 'Detail event' : 'Pesan tiket' }}</span>
                            </div>
                        </a>
                        </div>
                    @endforeach
                </div>
                <p id="favEmpty" class="hidden text-center text-slate-500 py-8">Belum ada favorit di daftar ini. Tekan hati pada event yang kamu suka.</p>
            @endif
        </section>

        {{-- HOTEL --}}
        <section class="mt-16 grid md:grid-cols-2 rounded-xl overflow-hidden bg-[#10243e] text-white">
            <img src="{{ $foto(258154, 900) }}" alt="Kolam renang hotel" loading="lazy" class="w-full h-full min-h-[240px] object-cover">
            <div class="p-7 md:p-10">
                <h2 class="text-3xl font-extrabold">Nonton konser di luar kota? Pesan hotelnya sekalian.</h2>
                <p class="mt-3 text-slate-300">Cari penginapan dekat venue supaya tidak kehabisan kamar setelah konser selesai. Diskon hingga 25% untuk pemegang tiket event.</p>
                <button type="button" onclick="openComingSoonModal('Booking Hotel Konser')" class="mt-5 bg-[#ff5a1f] rounded-lg px-5 py-2.5 font-bold">Lihat hotel terdekat</button>
            </div>
        </section>

        {{-- KEUNGGULAN --}}
        <section class="mt-16">
            <h2 class="text-2xl font-extrabold mb-5">Kenapa beli tiket di TiketApp?</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($keunggulan as $judul => $isi)
                    <div class="border-t-4 border-[#10243e] pt-3">
                        <h3 class="text-lg font-extrabold">{{ $judul }}</h3>
                        <p class="text-sm text-slate-600 mt-1">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- CARA PESAN --}}
        <section class="mt-16 rounded-xl bg-sky-50 p-7 md:p-10">
            <h2 class="text-2xl font-extrabold mb-6">Pesan tiket dalam 3 langkah</h2>
            <ol class="grid md:grid-cols-3 gap-6">
                @foreach (['Pilih event' => 'Cari acara lalu tentukan jenis tiketnya.', 'Bayar' => 'Gunakan QRIS, transfer bank, atau virtual account.', 'Tunjukkan QR' => 'Buka e-ticket di akunmu saat masuk venue.'] as $judul => $isi)
                    <li class="flex gap-4">
                        <span class="shrink-0 w-11 h-11 rounded-full bg-[#0b64d8] text-white font-extrabold flex items-center justify-center">{{ $loop->iteration }}</span>
                        <div><h3 class="font-extrabold text-lg">{{ $judul }}</h3><p class="text-sm text-slate-600">{{ $isi }}</p></div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- FAQ --}}
        <section class="mt-16 max-w-3xl mx-auto">
            <h2 class="text-2xl font-extrabold mb-4 text-center">Sering ditanyakan</h2>
            @foreach (['Di mana saya melihat e-ticket?' => 'E-ticket dan kode QR muncul di akunmu setelah pembayaran terverifikasi.', 'Metode pembayaran apa saja yang bisa dipakai?' => 'QRIS, transfer bank, dan virtual account.', 'Apakah tiket bisa direfund?' => 'Tergantung kebijakan penyelenggara. Cek ketentuan di halaman event sebelum membayar.'] as $tanya => $jawab)
                <details name="faq" class="border-b border-slate-200 py-4">
                    <summary class="cursor-pointer font-bold">{{ $tanya }}</summary>
                    <p class="mt-2 text-slate-600">{{ $jawab }}</p>
                </details>
            @endforeach
        </section>

        {{-- NEWSLETTER --}}
        <section class="mt-16 bg-[#0b64d8] text-white rounded-xl p-7 md:flex items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl font-extrabold">Jangan sampai kalah war tiket</h2>
                <p class="text-blue-100">Dapatkan info line-up dan early bird lewat email.</p>
            </div>
            <div class="mt-4 md:mt-0 flex gap-2">
                <input type="email" id="newsletterEmail" aria-label="Alamat email" placeholder="Alamat email kamu" class="min-w-0 w-full md:w-72 rounded-lg px-4 py-2.5 text-[#10243e] bg-white">
                <button type="button" onclick="subscribeNewsletter()" class="shrink-0 rounded-lg bg-[#10243e] px-5 font-bold">Langganan</button>
            </div>
        </section>
    </div>
</div>

{{-- NAVIGASI BAWAH (HP) --}}
<nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 grid grid-cols-3 text-center text-sm font-bold text-[#10243e]" style="padding-bottom:env(safe-area-inset-bottom)">
    <a href="#" class="py-3">Beranda</a>
    <a href="#events" class="py-3">Event</a>
    <a href="#events" onclick="filterEvents('favorite')" class="py-3">Favorit</a>
</nav>

{{-- MODAL --}}
<div id="featureModal" class="fixed inset-0 z-50 bg-black/60 hidden items-center justify-center p-4">
    <div role="dialog" aria-modal="true" class="bg-white rounded-xl p-6 max-w-sm w-full">
        <h4 id="featureModalTitle" class="text-xl font-bold text-slate-900"></h4>
        <p id="featureModalDesc" class="text-sm text-slate-600 mt-2"></p>
        <button type="button" onclick="closeComingSoonModal()" class="mt-5 w-full py-2.5 rounded-lg bg-slate-900 text-white font-bold">Tutup</button>
    </div>
</div>

{{-- TOAST --}}
<div id="toastNotification" role="status" class="fixed bottom-20 md:bottom-6 right-6 z-50 bg-slate-900 text-white px-4 py-3 rounded-lg text-sm font-semibold opacity-0 pointer-events-none transition">
    <span id="toastMessage"></span>
</div>

@push('scripts')
<script>
    const byId = id => document.getElementById(id);

    function setCitySearch(city) {
        const input = byId('searchInput');
        input.value = city;
        input.form.submit();
    }

    function toggleModal(show) {
        byId('featureModal').classList.toggle('hidden', !show);
        byId('featureModal').classList.toggle('flex', show);
    }

    function openComingSoonModal(name) {
        byId('featureModalTitle').textContent = name + ' segera hadir';
        byId('featureModalDesc').textContent = 'Kami sedang menyiapkan ' + name + ' supaya bisa kamu pesan langsung di TiketApp.';
        toggleModal(true);
    }

    const closeComingSoonModal = () => toggleModal(false);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeComingSoonModal(); });

    let toastTimer;
    function showToast(message) {
        byId('toastMessage').textContent = message;
        byId('toastNotification').classList.remove('opacity-0');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => byId('toastNotification').classList.add('opacity-0'), 3000);
    }

    function copyPromo(code) {
        navigator.clipboard?.writeText(code);
        showToast('Kode ' + code + ' disalin');
    }

    function subscribeNewsletter() {
        const email = byId('newsletterEmail');
        if (!email.value || !email.checkValidity()) return showToast('Masukkan email yang valid');
        showToast('Terima kasih sudah berlangganan');
        email.value = '';
    }

    function setActive(id) {
        document.querySelectorAll('.event-filter-btn').forEach(b => b.setAttribute('aria-pressed', b.id === id));
    }

    let favorites = [];
    try { favorites = JSON.parse(localStorage.getItem('tiket_favorit')) || []; } catch (e) {}
    let activeFilter = 'all';

    function paintFavorites() {
        document.querySelectorAll('.event-card').forEach(card => {
            const on = favorites.includes(card.dataset.id);
            const btn = card.querySelector('.fav-btn');
            btn.textContent = on ? '♥' : '♡';
            btn.setAttribute('aria-pressed', on);
        });
        byId('favCount').textContent = document.querySelectorAll('.fav-btn[aria-pressed="true"]').length;
    }

    function toggleFavorite(btn) {
        const id = btn.closest('.event-card').dataset.id;
        favorites = favorites.includes(id) ? favorites.filter(x => x !== id) : [...favorites, id];
        try { localStorage.setItem('tiket_favorit', JSON.stringify(favorites)); } catch (e) {}
        paintFavorites();
        if (activeFilter === 'favorite') filterEvents('favorite');
    }

    function filterEvents(type) {
        activeFilter = type;
        setActive('btn-filter-' + type);
        let shown = 0;
        document.querySelectorAll('.event-card').forEach(card => {
            const ok = type === 'all'
                || (type === 'available' && Number(card.dataset.quota) > 0)
                || (type === 'favorite' && favorites.includes(card.dataset.id));
            card.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        byId('favEmpty')?.classList.toggle('hidden', !(type === 'favorite' && !shown));
    }

    paintFavorites();

    window.addEventListener('scroll', () => {
        const hide = window.scrollY < 500;
        byId('stickyBar').classList.toggle('-translate-y-full', hide);
        byId('stickyBar').classList.toggle('invisible', hide);
    }, { passive: true });

    function sortEvents() {
        const grid = byId('eventGrid');
        if (!grid) return;
        filterEvents('all');
        setActive('btn-filter-cheapest');
        [...grid.querySelectorAll('.event-card')]
            .sort((a, b) => a.dataset.price - b.dataset.price)
            .forEach(card => grid.appendChild(card));
    }
</script>
@endpush
@endsection