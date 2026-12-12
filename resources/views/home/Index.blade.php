@extends('layouts.app')

@section('title', 'TiketApp — Jelajahi Event & Hiburan Seru Ala Traveloka')

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">

    {{-- TRAVELOKA STYLE HERO & SEARCH WIDGET --}}
    <div class="relative bg-gradient-to-br from-sky-600 via-blue-700 to-indigo-900 text-white overflow-hidden pb-28 pt-10 md:pt-14">
        {{-- Background decorative shapes --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-20 w-80 h-80 rounded-full bg-sky-400/20 blur-2xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 relative z-10">
            {{-- Top Branding Tagline --}}
            <div class="text-center md:text-left max-w-2xl mb-8">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-xs font-semibold tracking-wide uppercase mb-3">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Solusi Hiburan & Atraksi Terlengkap
                </div>
                <h1 class="text-3xl md:text-5xl font-black tracking-tight leading-tight">
                    Mau Nonton Apa Hari Ini?
                </h1>
                <p class="mt-3 text-sky-100 text-sm md:text-base leading-relaxed">
                    Pesan tiket konser, festival musik, seminar, dan hiburan favoritmu dengan harga terbaik, konfirmasi instan & 100% aman.
                </p>
            </div>

            {{-- TRAVELOKA STYLE TABBED SEARCH BOX --}}
            <div class="bg-white rounded-3xl shadow-2xl p-4 md:p-6 text-slate-800 border border-slate-100 transition-all">
                {{-- Product Category Tabs --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-5 border-b border-slate-100 no-scrollbar">
                    <button type="button" onclick="selectTab('event')" id="tab-event"
                            class="category-tab active-tab flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold bg-blue-50 text-blue-600 transition">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                        <span>Tiket Event</span>
                    </button>

                    <button type="button" onclick="openComingSoonModal('Tiket Pesawat')"
                            class="category-tab flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Tiket Pesawat</span>
                        <span class="text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full font-bold">Segera</span>
                    </button>

                    <button type="button" onclick="openComingSoonModal('Hotel & Staycation')"
                            class="category-tab flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Hotel & Penginapan</span>
                        <span class="text-[10px] bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded-full font-bold">Promo</span>
                    </button>

                    <button type="button" onclick="openComingSoonModal('Kereta Api')"
                            class="category-tab flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span>Kereta Api</span>
                    </button>

                    <button type="button" onclick="openComingSoonModal('Bus & Travel')"
                            class="category-tab flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span>Bus & Shuttle</span>
                    </button>
                </div>

                {{-- Search Form --}}
                <form action="{{ route('home') }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                        {{-- Search Input (Main) --}}
                        <div class="md:col-span-6 bg-slate-50 hover:bg-slate-100/80 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500 border border-slate-200 rounded-2xl p-3 transition duration-150">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">
                                Cari Event atau Tempat
                            </label>
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                                       placeholder="Nama konser, artis, festival, atau kota venue..."
                                       class="w-full bg-transparent text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none">
                                @if (request('search'))
                                    <a href="{{ route('home') }}" title="Hapus pencarian" class="text-xs text-slate-400 hover:text-slate-600 px-1">✕</a>
                                @endif
                            </div>
                        </div>

                        {{-- Quick Date/Schedule Indicator --}}
                        <div class="md:col-span-3 bg-slate-50 hover:bg-slate-100/80 border border-slate-200 rounded-2xl p-3 transition duration-150">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">
                                Waktu Acara
                            </label>
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm font-semibold text-slate-700">Semua Tanggal</span>
                            </div>
                        </div>

                        {{-- Search CTA Button --}}
                        <div class="md:col-span-3">
                            <button type="submit"
                                    class="w-full h-full min-h-[58px] bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 active:scale-[0.98] text-white font-extrabold rounded-2xl shadow-lg shadow-orange-500/25 transition duration-200 flex items-center justify-center gap-2 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span class="text-base">Cari Tiket</span>
                            </button>
                        </div>
                    </div>

                    {{-- Popular Location Quick Chips --}}
                    <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                        <span class="text-slate-400 font-medium">Destinasi populer:</span>
                        <button type="button" onclick="setCitySearch('Jakarta')" class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-600 font-medium transition cursor-pointer">📍 Jakarta</button>
                        <button type="button" onclick="setCitySearch('Bandung')" class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-600 font-medium transition cursor-pointer">📍 Bandung</button>
                        <button type="button" onclick="setCitySearch('Surabaya')" class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-600 font-medium transition cursor-pointer">📍 Surabaya</button>
                        <button type="button" onclick="setCitySearch('Bali')" class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-600 font-medium transition cursor-pointer">📍 Bali</button>
                        <button type="button" onclick="setCitySearch('Yogyakarta')" class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-blue-100 hover:text-blue-700 text-slate-600 font-medium transition cursor-pointer">📍 Yogyakarta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- QUICK SERVICE ICONS (TRAVELOKA ICON GRID) --}}
    <div class="max-w-6xl mx-auto px-4 -mt-12 relative z-20">
        <div class="bg-white rounded-2xl p-4 md:p-6 shadow-lg border border-slate-100 grid grid-cols-4 sm:grid-cols-8 gap-3 text-center">
            <a href="#events" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 group-hover:scale-110 text-blue-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">🎟️</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Tiket Event</span>
            </a>

            <div onclick="openComingSoonModal('Hotel & Villa')" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition cursor-pointer">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 group-hover:scale-110 text-amber-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">🏨</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Hotel</span>
            </div>

            <div onclick="openComingSoonModal('Tiket Pesawat')" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition cursor-pointer">
                <div class="w-12 h-12 rounded-2xl bg-sky-100 group-hover:scale-110 text-sky-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">✈️</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Penerbangan</span>
            </div>

            <div onclick="openComingSoonModal('Kereta Api')" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition cursor-pointer">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 group-hover:scale-110 text-emerald-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">🚆</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Kereta Api</span>
            </div>

            <div onclick="openComingSoonModal('Wisata & Atraksi')" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition cursor-pointer">
                <div class="w-12 h-12 rounded-2xl bg-rose-100 group-hover:scale-110 text-rose-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">🎡</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Xperience</span>
            </div>

            <div onclick="openComingSoonModal('Sewa Rental Kendaraan')" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition cursor-pointer">
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 group-hover:scale-110 text-indigo-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">🚗</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Rental Mobil</span>
            </div>

            <div onclick="copyPromo('TIKETHEMAT')" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition cursor-pointer">
                <div class="w-12 h-12 rounded-2xl bg-purple-100 group-hover:scale-110 text-purple-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">🎁</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">Kode Promo</span>
            </div>

            <div onclick="openComingSoonModal('TiketApp PayLater')" class="group flex flex-col items-center gap-2 p-2 rounded-xl hover:bg-blue-50/60 transition cursor-pointer">
                <div class="w-12 h-12 rounded-2xl bg-teal-100 group-hover:scale-110 text-teal-600 flex items-center justify-center transition duration-200 shadow-sm">
                    <span class="text-2xl">💳</span>
                </div>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-600">PayLater</span>
            </div>
        </div>
    </div>

    {{-- PROMO CAROUSEL / BANNERS --}}
    <div class="max-w-6xl mx-auto px-4 mt-8">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <span>🔥 Promo Spesial Hari Ini</span>
                    <span class="text-xs font-extrabold bg-red-100 text-red-600 px-2 py-0.5 rounded-md uppercase">Hot Deal</span>
                </h3>
            </div>
            <span class="text-xs font-medium text-slate-400">Geser untuk melihat penawaran</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Promo Card 1 --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-600 text-white p-5 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider bg-white/20 px-2 py-0.5 rounded">Pengguna Baru</span>
                        <h4 class="text-xl font-black mt-2">Diskon s.d 30%</h4>
                        <p class="text-xs text-sky-100 mt-1">Gunakan kupon spesial untuk pesanan pertamamu</p>
                    </div>
                    <span class="text-3xl">🎉</span>
                </div>
                <div class="mt-4 flex items-center justify-between pt-3 border-t border-white/20">
                    <div class="bg-black/20 px-2.5 py-1 rounded font-mono text-xs font-bold tracking-wider">TIKETBARU30</div>
                    <button onclick="copyPromo('TIKETBARU30')" class="text-xs font-bold text-white bg-white/20 hover:bg-white/30 px-3 py-1 rounded-lg transition">Salin</button>
                </div>
            </div>

            {{-- Promo Card 2 --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 text-white p-5 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider bg-white/20 px-2 py-0.5 rounded">Konser Weekend</span>
                        <h4 class="text-xl font-black mt-2">Cashback Rp 50.000</h4>
                        <p class="text-xs text-amber-100 mt-1">Berlaku untuk semua pembelian kategori festival</p>
                    </div>
                    <span class="text-3xl">⚡</span>
                </div>
                <div class="mt-4 flex items-center justify-between pt-3 border-t border-white/20">
                    <div class="bg-black/20 px-2.5 py-1 rounded font-mono text-xs font-bold tracking-wider">FESTIVALHEMAT</div>
                    <button onclick="copyPromo('FESTIVALHEMAT')" class="text-xs font-bold text-white bg-white/20 hover:bg-white/30 px-3 py-1 rounded-lg transition">Salin</button>
                </div>
            </div>

            {{-- Promo Card 3 --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-5 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider bg-white/20 px-2 py-0.5 rounded">Metode QRIS</span>
                        <h4 class="text-xl font-black mt-2">Bebas Biaya Layanan</h4>
                        <p class="text-xs text-indigo-100 mt-1">Pembayaran instan scan QRIS tanpa biaya admin</p>
                    </div>
                    <span class="text-3xl">✨</span>
                </div>
                <div class="mt-4 flex items-center justify-between pt-3 border-t border-white/20">
                    <div class="bg-black/20 px-2.5 py-1 rounded font-mono text-xs font-bold tracking-wider">BEBASADMIN</div>
                    <button onclick="copyPromo('BEBASADMIN')" class="text-xs font-bold text-white bg-white/20 hover:bg-white/30 px-3 py-1 rounded-lg transition">Salin</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT: EVENTS SECTION --}}
    <div class="max-w-6xl mx-auto px-4 mt-12 space-y-12">

        {{-- SECTION: EVENT LISTING --}}
        <section id="events">
            {{-- Header & Dynamic Filter Pills --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-blue-600 font-bold text-xs uppercase tracking-wider mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                        Traveloka Xperience
                    </div>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">Event & Hiburan Pilihan</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Pilih tiket atraksi terfavorit dan amankan kuotamu sekarang.
                    </p>
                </div>

                {{-- Interactive Filter Controls --}}
                <div class="flex items-center gap-2 flex-wrap">
                    <button type="button" onclick="filterEvents('all')" id="btn-filter-all"
                            class="event-filter-btn px-3 py-1.5 rounded-full text-xs font-bold bg-blue-600 text-white shadow-sm transition">
                        Semua Event ({{ $events->count() }})
                    </button>
                    <button type="button" onclick="filterEvents('available')" id="btn-filter-available"
                            class="event-filter-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                        Tersedia Saja
                    </button>
                    <button type="button" onclick="sortEvents('cheapest')" id="btn-filter-cheapest"
                            class="event-filter-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                        Harga Termurah
                    </button>
                </div>
            </div>

            @if ($events->isEmpty())
                {{-- EMPTY STATE --}}
                <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center shadow-sm">
                    <div class="mx-auto w-16 h-16 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mb-4 text-3xl">
                        🔍
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">
                        @if (request('search'))
                            Event "{{ request('search') }}" Tidak Ditemukan
                        @else
                            Belum Ada Event Tersedia
                        @endif
                    </h3>
                    <p class="text-slate-500 text-sm mt-2 max-w-md mx-auto leading-relaxed">
                        @if (request('search'))
                            Kami tidak menemukan jadwal event yang sesuai dengan kata kunci tersebut. Silakan coba cari dengan nama kota atau kata kunci lainnya.
                        @else
                            Saat ini belum ada tiket event yang sedang dipublikasikan. Jangan lewatkan, kembali beberapa saat lagi!
                        @endif
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-md transition">
                            Tampilkan Semua Event
                        </a>
                    </div>
                </div>
            @else
                {{-- EVENT GRID --}}
                <div id="eventGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($events as $event)
                        @php
                            $hasTickets = $event->tickets->isNotEmpty();
                            $totalQuota = $event->tickets->sum('quota');
                            $minPrice = $hasTickets ? $event->tickets->min('price') : null;
                            $isSoldOut = $hasTickets && $totalQuota <= 0;
                        @endphp

                        <div class="event-card group bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between"
                             data-quota="{{ $totalQuota }}"
                             data-price="{{ $minPrice ?? 999999999 }}">

                            <div>
                                {{-- IMAGE BANNER & TRAVELOKA BADGES --}}
                                <div class="relative h-52 overflow-hidden bg-slate-100">
                                    @if ($event->banner)
                                        <img src="{{ asset('storage/'.$event->banner) }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                             alt="{{ $event->name }}"
                                             loading="lazy">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-slate-200 via-sky-100 to-indigo-100 flex flex-col items-center justify-center text-slate-400">
                                            <span class="text-4xl mb-1">🎟️</span>
                                            <span class="text-xs font-semibold text-slate-500">TiketApp Verified</span>
                                        </div>
                                    @endif

                                    {{-- TRAVELOKA TOP TAGS --}}
                                    <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold bg-white/95 backdrop-blur-md text-blue-700 rounded-lg shadow-sm">
                                            ⭐ 4.9 <span class="text-[10px] text-slate-400 font-normal">(Traveloka Pick)</span>
                                        </span>
                                    </div>

                                    {{-- QUOTA AVAILABILITY BADGE --}}
                                    <div class="absolute top-3 right-3">
                                        @if (! $hasTickets)
                                            <span class="px-2.5 py-1 text-xs font-bold bg-slate-800/80 backdrop-blur-sm text-white rounded-lg shadow-sm">
                                                Segera Hadir
                                            </span>
                                        @elseif ($isSoldOut)
                                            <span class="px-2.5 py-1 text-xs font-black bg-rose-600 text-white rounded-lg shadow-sm uppercase tracking-wide">
                                                Habis Terjual
                                            </span>
                                        @elseif ($totalQuota <= 10)
                                            <span class="px-2.5 py-1 text-xs font-black bg-amber-500 text-white rounded-lg shadow-sm animate-pulse">
                                                🔥 Sisa {{ $totalQuota }} Tiket!
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-bold bg-emerald-600 text-white rounded-lg shadow-sm">
                                                Tersedia
                                            </span>
                                        @endif
                                    </div>

                                    {{-- DATE BADGE OVERLAY --}}
                                    <div class="absolute bottom-3 left-3">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold bg-slate-900/75 backdrop-blur-md text-white rounded-lg">
                                            <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $event->date?->format('d M Y') ?? 'Tanggal Segera' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- CARD BODY --}}
                                <div class="p-5">
                                    {{-- EVENT CATEGORY / BADGE --}}
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                                            Live Event & Konser
                                        </span>
                                        <span class="text-xs text-slate-400 font-medium">
                                            {{ $event->tickets->count() }} Pilihan Tiket
                                        </span>
                                    </div>

                                    {{-- EVENT NAME --}}
                                    <h3 class="font-extrabold text-base md:text-lg text-slate-900 group-hover:text-blue-600 transition-colors line-clamp-2 leading-snug">
                                        {{ $event->name }}
                                    </h3>

                                    {{-- VENUE & LOCATION --}}
                                    <div class="flex items-center gap-1.5 text-xs text-slate-500 mt-2.5">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="truncate font-medium">{{ $event->venue }}</span>
                                    </div>

                                    {{-- TRAVELOKA HIGHLIGHTS/TAGS --}}
                                    <div class="mt-4 flex flex-wrap gap-1.5 text-[11px]">
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-medium">⚡ E-Ticket Instan</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-medium">🛡️ Jaminan Resmi</span>
                                    </div>
                                </div>
                            </div>

                            {{-- CARD FOOTER (PRICING & CTA) --}}
                            <div class="p-5 pt-3 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="block text-[11px] text-slate-400 font-medium">Mulai dari</span>
                                    @if ($minPrice !== null)
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-sm font-extrabold text-orange-600">Rp</span>
                                            <span class="text-lg font-black text-orange-600">
                                                {{ number_format($minPrice, 0, ',', '.') }}
                                            </span>
                                            <span class="text-[10px] text-slate-400 font-normal">/tiket</span>
                                        </div>
                                    @else
                                        <span class="text-sm font-bold text-slate-400">Harga Belum Rilis</span>
                                    @endif
                                </div>

                                <a href="{{ route('events.show', $event) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition duration-200 shadow-sm {{ $isSoldOut ? 'bg-slate-200 text-slate-500 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white hover:shadow-md' }}">
                                    <span>{{ $isSoldOut ? 'Detail Event' : 'Pesan Tiket' }}</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- TRAVELOKA STAYCATION & HOTEL TEASER (COMBO TRIP) --}}
        <section class="relative overflow-hidden bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-3xl p-6 md:p-10 text-white shadow-xl">
            <div class="absolute right-0 top-0 w-80 h-full opacity-10 bg-contain bg-no-repeat bg-right pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-8">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-bold uppercase tracking-wider mb-3">
                        🏨 Paket Penginapan & Konser
                    </span>
                    <h3 class="text-2xl md:text-3xl font-black">
                        Nonton Konser di Luar Kota? Amankan Hotelmu Sekarang!
                    </h3>
                    <p class="mt-2 text-slate-300 text-sm md:text-base leading-relaxed">
                        Nikmati kemudahan pesan hotel di sekitar venue event dengan harga promo terjangkau. Tidak perlu panik kehabisan kamar setelah pesta konser selesai!
                    </p>
                    <div class="mt-6 flex flex-wrap gap-4 items-center">
                        <button type="button" onclick="openComingSoonModal('Booking Hotel Konser')"
                                class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-sm shadow-lg shadow-amber-500/20 transition cursor-pointer">
                            Jelajahi Hotel Terdekat
                        </button>
                        <span class="text-xs text-slate-400">✨ Diskon khusus hingga 25% untuk pemegang tiket event</span>
                    </div>
                </div>

                <div class="md:col-span-4 flex justify-center">
                    <div class="w-48 h-48 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-5 flex flex-col justify-center items-center text-center shadow-2xl">
                        <span class="text-5xl mb-2">🏨✨</span>
                        <h5 class="font-extrabold text-base">Traveloka Stay</h5>
                        <p class="text-xs text-slate-300 mt-1">Ribuan pilihan hotel berbintang di Indonesia</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- TRAVELOKA ADVANTAGES / VALUE PROPOSITIONS --}}
        <section class="pt-6">
            <div class="text-center max-w-xl mx-auto mb-10">
                <h3 class="text-xl md:text-2xl font-black text-slate-900">
                    Kenapa Harus Beli Tiket di TiketApp?
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Standar kenyamanan dan keamanan transaksi setara platform terkemuka.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Feature 1 --}}
                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-4">
                        🛡️
                    </div>
                    <h4 class="font-extrabold text-base text-slate-900">100% Tiket Resmi</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Semua tiket diterbitkan langsung bekerja sama dengan promotor & penyelenggara acara resmi.
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mb-4">
                        ⚡
                    </div>
                    <h4 class="font-extrabold text-base text-slate-900">Konfirmasi Instan</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Begitu pembayaran terverifikasi, E-Ticket dan kode QR langsung aktif di akunmu tanpa ribet.
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mb-4">
                        💳
                    </div>
                    <h4 class="font-extrabold text-base text-slate-900">Pembayaran Praktis</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Mendukung QRIS, transfer antar-bank, hingga virtual account dengan konfirmasi otomatis.
                    </p>
                </div>

                {{-- Feature 4 --}}
                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl mb-4">
                        🎧
                    </div>
                    <h4 class="font-extrabold text-base text-slate-900">Layanan Pelanggan 24/7</h4>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Tim customer support selalu siaga membantumu kapan saja terjadi kendala pada tiketmu.
                    </p>
                </div>
            </div>
        </section>

        {{-- NEWSLETTER & APP DOWNLOAD PROMO --}}
        <section class="bg-gradient-to-r from-sky-500 to-blue-600 rounded-3xl p-6 md:p-8 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg">
            <div class="space-y-1 text-center md:text-left">
                <h4 class="text-xl md:text-2xl font-black">Jangan Ketinggalan War Tiket Event Favoritmu!</h4>
                <p class="text-sky-100 text-xs md:text-sm">Daftarkan emailmu dan dapatkan info line-up serta early bird ticket paling pertama.</p>
            </div>
            <div class="flex w-full md:w-auto max-w-md items-center gap-2 bg-white/20 backdrop-blur-md p-1.5 rounded-2xl border border-white/30">
                <input type="email" id="newsletterEmail" placeholder="Masukkan alamat email kamu..."
                       class="w-full bg-transparent px-3 py-2 text-sm text-white placeholder-sky-200 focus:outline-none">
                <button type="button" onclick="subscribeNewsletter()"
                        class="px-5 py-2 rounded-xl bg-white text-blue-600 font-bold text-xs hover:bg-sky-50 transition shrink-0 cursor-pointer">
                    Langganan
                </button>
            </div>
        </section>

    </div>
</div>

{{-- TRAVELOKA COMING SOON MODAL --}}
<div id="featureModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 md:p-8 max-w-sm w-full text-center shadow-2xl animate-in fade-in zoom-in duration-200">
        <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto text-3xl mb-4">
            🚀
        </div>
        <h4 id="featureModalTitle" class="text-xl font-black text-slate-900">Fitur Segera Hadir!</h4>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed" id="featureModalDesc">
            Fitur pemesanan ini sedang kami kembangkan untuk menghadirkan pengalaman super-app layaknya Traveloka.
        </p>
        <button type="button" onclick="closeComingSoonModal()"
                class="mt-6 w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md transition cursor-pointer">
            Mengerti & Tutup
        </button>
    </div>
</div>

{{-- TOAST NOTIFICATION --}}
<div id="toastNotification" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-xl flex items-center gap-3 text-xs font-semibold">
        <span id="toastIcon">📋</span>
        <span id="toastMessage">Pesan promo</span>
    </div>
</div>

@push('scripts')
<script>
    function setCitySearch(cityName) {
        const input = document.getElementById('searchInput');
        if (input) {
            input.value = cityName;
            input.focus();
            input.form.submit();
        }
    }

    function openComingSoonModal(featureName) {
        const modal = document.getElementById('featureModal');
        const title = document.getElementById('featureModalTitle');
        const desc = document.getElementById('featureModalDesc');
        if (modal) {
            title.textContent = featureName + ' Segera Hadir!';
            desc.textContent = 'Kami sedang menyiapkan integrasi terbaik untuk ' + featureName + ' agar kamu bisa memesan segalanya dalam satu aplikasi TiketApp.';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeComingSoonModal() {
        const modal = document.getElementById('featureModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function copyPromo(code) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(code);
        }
        showToast('Kupon ' + code + ' berhasil disalin ke clipboard!', '🎉');
    }

    function subscribeNewsletter() {
        const email = document.getElementById('newsletterEmail');
        if (!email || !email.value) {
            showToast('Silakan masukkan email yang valid!', '⚠️');
            return;
        }
        showToast('Terima kasih! Kamu akan menerima promo event pertama.', '💌');
        email.value = '';
    }

    function showToast(message, icon = '📋') {
        const toast = document.getElementById('toastNotification');
        const toastMsg = document.getElementById('toastMessage');
        const toastIco = document.getElementById('toastIcon');
        if (toast && toastMsg) {
            toastMsg.textContent = message;
            if (toastIco) toastIco.textContent = icon;
            toast.classList.remove('translate-y-24', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
            setTimeout(() => {
                toast.classList.add('translate-y-24', 'opacity-0');
                toast.classList.remove('translate-y-0', 'opacity-100');
            }, 3000);
        }
    }

    function filterEvents(type) {
        const cards = document.querySelectorAll('.event-card');
        const btnAll = document.getElementById('btn-filter-all');
        const btnAvail = document.getElementById('btn-filter-available');
        const btnCheap = document.getElementById('btn-filter-cheapest');

        [btnAll, btnAvail, btnCheap].forEach(btn => {
            if (btn) {
                btn.className = 'event-filter-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition';
            }
        });

        if (type === 'all') {
            if (btnAll) btnAll.className = 'event-filter-btn px-3 py-1.5 rounded-full text-xs font-bold bg-blue-600 text-white shadow-sm transition';
            cards.forEach(card => card.style.display = '');
        } else if (type === 'available') {
            if (btnAvail) btnAvail.className = 'event-filter-btn px-3 py-1.5 rounded-full text-xs font-bold bg-blue-600 text-white shadow-sm transition';
            cards.forEach(card => {
                const quota = parseInt(card.dataset.quota || '0', 10);
                card.style.display = quota > 0 ? '' : 'none';
            });
        }
    }

    function sortEvents(type) {
        const grid = document.getElementById('eventGrid');
        if (!grid) return;
        const cards = Array.from(grid.querySelectorAll('.event-card'));
        const btnAll = document.getElementById('btn-filter-all');
        const btnAvail = document.getElementById('btn-filter-available');
        const btnCheap = document.getElementById('btn-filter-cheapest');

        [btnAll, btnAvail, btnCheap].forEach(btn => {
            if (btn) {
                btn.className = 'event-filter-btn px-3 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition';
            }
        });

        if (type === 'cheapest') {
            if (btnCheap) btnCheap.className = 'event-filter-btn px-3 py-1.5 rounded-full text-xs font-bold bg-blue-600 text-white shadow-sm transition';
            cards.forEach(card => card.style.display = '');
            cards.sort((a, b) => {
                const priceA = parseFloat(a.dataset.price || '999999999');
                const priceB = parseFloat(b.dataset.price || '999999999');
                return priceA - priceB;
            });
            cards.forEach(card => grid.appendChild(card));
        }
    }
</script>
@endpush
@endsection
