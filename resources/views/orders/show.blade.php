@extends('layouts.app')
@section('title', 'Order ' . $order->kode_order)

@section('content')
@php
    // Ambil item event saja agar pesanan hotel tidak dianggap sebagai tiket event.
    $eventItems  = $order->items->where('jenis', 'tiket_event');
    $primaryItem = $eventItems->first();
    $event       = $primaryItem?->ticket?->event;
    $ticketCount = $eventItems->sum('jumlah_tamu');
@endphp

<div class="bg-slate-50 min-h-screen pb-20 pt-8">
    <div class="max-w-3xl mx-auto px-4 space-y-6">

        {{-- FLASH MESSAGES --}}
        @if (session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center gap-2 text-sm font-medium">
                <span class="text-lg">✅</span> {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center gap-2 text-sm font-medium">
                <span class="text-lg">⚠️</span> {{ session('error') }}
            </div>
        @endif

        {{-- HEADER BANNER (existing) --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-sky-600 via-blue-700 to-indigo-900 text-white p-6 md:p-8 shadow-xl">
            <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-10 w-56 h-56 rounded-full bg-sky-400/20 blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex justify-between items-start gap-4 flex-wrap">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-[11px] font-bold uppercase tracking-wider mb-3">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        Detail Pesanan
                    </div>
                    <h1 class="text-2xl md:text-3xl font-black tracking-tight">
                        Order #{{ $order->kode_order }}
                    </h1>
                    @if ($order->batas_bayar)
                        <p class="mt-2 inline-flex items-center gap-1.5 text-xs text-sky-100">
                            <svg class="w-4 h-4 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Bayar sebelum {{ $order->batas_bayar->format('d M Y • H:i') }}
                        </p>
                    @endif
                </div>

                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-black uppercase tracking-wide shadow-md
                    @if($order->status === 'dikonfirmasi') bg-emerald-500 text-white
                    @elseif($order->status === 'menunggu_bayar') bg-amber-400 text-slate-900
                    @elseif($order->status === 'gagal') bg-rose-500 text-white
                    @else bg-slate-500 text-white @endif">
                    @if($order->status === 'dikonfirmasi') ✓
                    @elseif($order->status === 'menunggu_bayar') ⏳
                    @elseif($order->status === 'gagal') ✕
                    @else •@endif
                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                </span>
            </div>
        </div>

        {{-- ================================================ --}}
        {{-- ✨ NEW: EVENT INFO CARD (adaptasi dari events/show) --}}
        {{-- ================================================ --}}
        @if ($event)
            <div class="bg-white border border-slate-200/90 rounded-3xl overflow-hidden shadow-lg">

                {{-- Banner dengan overlay --}}
                @if ($event->banner)
                    <div class="relative h-48 md:h-56 overflow-hidden">
                        <img src="{{ asset('storage/' . $event->banner) }}"
                             alt="{{ $event->name }}"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/30 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-white/20 backdrop-blur-md border border-white/30 rounded-lg mb-2">
                                🎟️ Event
                            </span>
                            <h2 class="text-xl md:text-2xl font-black leading-tight">{{ $event->name }}</h2>
                        </div>
                    </div>
                @endif

                <div class="p-6 md:p-8 {{ $event->banner ? '' : 'pt-6' }}">

                    {{-- Fallback title jika tidak ada banner --}}
                    @if (!$event->banner)
                        <div class="flex items-center gap-2 mb-4">
                            <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base font-bold shrink-0">🎟️</span>
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Event</span>
                                <h2 class="text-lg md:text-xl font-black text-slate-900 leading-tight">{{ $event->name }}</h2>
                            </div>
                        </div>
                    @endif

                    {{-- Tanggal & Venue (adaptasi dari events/show) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3 flex items-start gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal</span>
                                <span class="text-sm font-bold text-slate-900">
                                    {{ $event->date?->format('d M Y, H:i') ?? 'Segera' }}
                                </span>
                            </div>
                        </div>

                        <div class="bg-slate-50 border border-slate-100 rounded-2xl p-3 flex items-start gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Venue</span>
                                <span class="text-sm font-bold text-slate-900">{{ $event->venue }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Deskripsi event (adaptasi dari events/show) --}}
                    @if ($event->description)
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Tentang Event</h3>
                            <p class="text-sm text-slate-700 whitespace-pre-line leading-relaxed line-clamp-4">
                                {{ $event->description }}
                            </p>
                        </div>
                    @endif

                    {{-- Link ke detail event --}}
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-2 flex-wrap">
                        <a href="{{ route('events.show', $event) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700 transition group">
                            Lihat Detail Event
                            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                            🎟️ Event Terkait
                        </span>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================================================ --}}
        {{-- ITEM CARD (existing) --}}
        {{-- ================================================ --}}
        <div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">🎟️</span>
                <h2 class="font-extrabold text-slate-900 text-lg">Detail Item Pesanan</h2>
            </div>

            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 flex justify-between items-center gap-4 hover:bg-slate-100/80 transition">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 text-sm md:text-base truncate">{{ $item->nama_item }}</p>
                            <p class="text-xs text-slate-500 mt-1 inline-flex items-center gap-1.5 flex-wrap">
                                <span class="px-1.5 py-0.5 rounded bg-white border border-slate-200 font-semibold text-slate-600">
                                    {{ $item->jumlah_tamu }}× {{ $item->jenis === 'tiket_event' ? 'tiket' : 'kamar' }}
                                </span>
                                @if ($item->tanggal_mulai)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $item->tanggal_mulai->format('d M Y') }}
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-black text-orange-600 text-sm md:text-base">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>
                            <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-md text-[10px] font-bold uppercase tracking-wider
                                @if($item->status === 'aktif' || $item->status === 'dikonfirmasi') bg-emerald-100 text-emerald-700
                                @elseif($item->status === 'pending') bg-amber-100 text-amber-700
                                @else bg-slate-100 text-slate-600 @endif">
                                {{ $item->status }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- TOTAL --}}
            <div class="mt-5 bg-gradient-to-r from-amber-50 via-orange-50 to-amber-50 border border-amber-200/70 rounded-2xl p-4 flex items-center justify-between">
                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-amber-600 mb-0.5">
                        Total Pembayaran
                    </span>
                    <span class="text-xs text-slate-500">Sudah termasuk semua biaya</span>
                </div>
                <div class="flex items-baseline gap-1">
                    <span class="text-sm font-extrabold text-orange-600">Rp</span>
                    <b class="text-2xl font-black text-orange-600 tracking-tight">
                        {{ number_format($order->total, 0, ',', '.') }}
                    </b>
                </div>
            </div>
        </div>

        {{-- ================================================ --}}
        {{-- E-TICKET CARD: hanya untuk order terkonfirmasi yang memiliki tiket event --}}
        @if ($order->status === 'dikonfirmasi' && $eventItems->isNotEmpty())
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">🎫</span>
                    <div>
                        <h2 class="font-extrabold text-slate-900 text-lg">E-Ticket Kamu</h2>
                        <p class="text-xs text-slate-500">Setiap tiket memiliki QR Code dan file PDF tersendiri.</p>
                    </div>
                </div>

                <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                    <p class="text-sm font-bold text-emerald-800">
                        {{ $event?->name ?? $primaryItem?->nama_item ?? 'Event' }}
                    </p>
                    <p class="text-xs text-emerald-700 mt-1">
                        {{ $ticketCount }} tiket • {{ $event?->venue ?? 'Lokasi mengikuti informasi event' }}
                    </p>
                    <p class="text-xs text-emerald-700 mt-1">
                        Kode pesanan: <span class="font-mono font-bold">{{ $order->kode_order }}</span>
                    </p>
                </div>

                @php
                    $issuedPasses = $eventItems->flatMap(fn ($item) => $item->ticketPasses);
                @endphp

                @forelse ($issuedPasses as $pass)
                    <div class="mb-3 last:mb-0 rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-slate-900">E-Ticket #{{ $pass->id }}</h3>
                            <p class="text-xs text-slate-500 mt-1">
                                Status:
                                <span class="font-bold {{ $pass->status === 'valid' ? 'text-emerald-600' : 'text-slate-600' }}">
                                    {{ strtoupper($pass->status) }}
                                </span>
                            </p>
                        </div>

                        <a
                            href="{{ route('ticket-passes.download', $pass) }}"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm"
                        >
                            <span>📥</span>
                            Download PDF
                        </a>
                    </div>
                @empty
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        E-ticket belum tersedia. Jika pembayaran baru saja berhasil, muat ulang halaman ini.
                        Jika pesan ini tetap muncul, hubungi administrator.
                    </div>
                @endforelse
            </div>
        @endif

        {{-- PEMBAYARAN CARD (existing) --}}
        @if ($order->status === 'menunggu_bayar')
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">💳</span>
                    <h2 class="font-extrabold text-slate-900 text-lg">Pembayaran</h2>
                </div>

                <div class="bg-amber-50 border border-amber-200/80 rounded-2xl p-4 mb-4 flex items-start gap-3">
                    <span class="text-lg leading-none">💡</span>
                    <p class="text-xs text-amber-800 leading-relaxed">
                        Metode: <b>Dummy</b> (belum terintegrasi bank). Klik tombol di bawah untuk simulasi pembayaran.
                    </p>
                </div>

                <form method="POST" action="{{ route('orders.pay', $order) }}">
                    @csrf
                    <button class="group w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 active:scale-[0.98] text-white font-extrabold text-base rounded-2xl px-6 py-3.5 shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 transition duration-200">
                        <svg class="w-5 h-5 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <span>Bayar Sekarang (Dummy)</span>
                    </button>
                </form>
            </div>
        @endif

        {{-- RIWAYAT PEMBAYARAN (existing) --}}
        @if ($order->pembayarans->isNotEmpty())
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold">🧾</span>
                    <h2 class="font-extrabold text-slate-900 text-lg">Riwayat Pembayaran</h2>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach ($order->pembayarans as $p)
                        <div class="py-3 flex justify-between items-center gap-4">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-800">
                                    Ref: <span class="font-mono text-blue-600">{{ $p->ref_bank_kode }}</span>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $p->waktu_bayar?->format('d M Y • H:i') ?? '—' }}
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-black text-slate-800 text-sm">
                                    Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                </p>
                                <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-md text-[10px] font-bold uppercase tracking-wider
                                    @if(in_array($p->status, ['berhasil','dikonfirmasi','sukses'])) bg-emerald-100 text-emerald-700
                                    @elseif($p->status === 'pending') bg-amber-100 text-amber-700
                                    @elseif(in_array($p->status, ['gagal','batal'])) bg-rose-100 text-rose-700
                                    @else bg-slate-100 text-slate-600 @endif">
                                    {{ $p->status }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ================================================ --}}
        {{-- ✨ NEW: REKOMENDASI HOTEL (adaptasi dari events/show) --}}
        {{-- ================================================ --}}
        @if (!empty($hotels))
            <div class="bg-white border border-slate-200/90 shadow-lg rounded-3xl p-6 md:p-8">
                <div class="flex items-start gap-2 mb-4">
                    <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold shrink-0">🏨</span>
                    <div>
                        <h2 class="font-extrabold text-slate-900 text-lg">Rekomendasi Hotel</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            @if (!empty($dekatVenue))
                                Hotel di sekitar venue. Pesan sekarang, kamar terbatas!
                            @else
                                Belum ada hotel yang cocok dengan lokasi venue. Berikut hotel populer.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ($hotels as $hotel)
                        <div class="group bg-slate-50 border border-slate-200 rounded-2xl p-4 hover:bg-white hover:shadow-md hover:border-slate-300 transition">
                            <div class="flex items-start justify-between mb-2">
                                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg shrink-0 group-hover:scale-105 transition-transform">
                                    🏨
                                </div>
                                <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded shrink-0">
                                    ⭐ Populer
                                </span>
                            </div>
                            <p class="font-bold text-slate-900 text-sm line-clamp-2 leading-snug min-h-[2.5rem]">
                                {{ $hotel['nama'] }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1 inline-flex items-center gap-1">
                                <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $hotel['kota'] }}
                            </p>
                            <div class="mt-3 pt-3 border-t border-slate-200 flex items-baseline justify-between">
                                <span class="text-[10px] font-medium text-slate-400">Mulai dari</span>
                                <p class="font-black text-orange-600 text-sm">
                                    Rp {{ number_format($hotel['harga'], 0, ',', '.') }}
                                    <span class="text-[10px] font-normal text-slate-400">/malam</span>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-2 flex-wrap">
                    <p class="text-xs text-slate-400">
                        ✨ Diskon khusus hingga 25% untuk pemegang tiket event
                    </p>
                    <button type="button" onclick="showToast('Fitur booking hotel segera hadir!')"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                        Lihat Semua Hotel
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        @elseif ($event)
            {{-- Fallback: teaser hotel jika $hotels belum dikirim --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 p-6 md:p-8 text-white shadow-xl">
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-center md:text-left">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-[10px] font-bold uppercase tracking-wider mb-2">
                            🏨 Paket Penginapan
                        </span>
                        <h3 class="text-lg md:text-xl font-black">Nginap di sekitar venue?</h3>
                        <p class="text-xs text-slate-300 mt-1 max-w-md">
                            Amankan hotel terdekat dengan harga promo sebelum kehabisan kamar.
                        </p>
                    </div>
                    <button type="button" onclick="showToast('Fitur hotel segera hadir!')"
                            class="shrink-0 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-sm shadow-lg shadow-amber-500/20 transition">
                        Cari Hotel
                    </button>
                </div>
            </div>
        @endif

        {{-- BACK LINK (existing) --}}
        <div class="text-center pt-2">
            <a href="{{ route('orders.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700 hover:gap-2.5 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke daftar order
            </a>
        </div>

        {{-- TRUST BADGES (existing) --}}
        <div class="pt-2 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs text-slate-400">
            <span class="inline-flex items-center gap-1.5 font-medium">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Pembayaran aman
            </span>
            <span class="inline-flex items-center gap-1.5 font-medium">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Konfirmasi instan
            </span>
            <span class="inline-flex items-center gap-1.5 font-medium">🛡️ 100% Tiket Resmi</span>
        </div>

    </div>
</div>

{{-- TOAST NOTIFICATION (dipakai untuk placeholder fitur baru) --}}
<div id="orderToast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-xl flex items-center gap-3 text-xs font-semibold max-w-xs">
        <span>✨</span>
        <span id="orderToastMessage">Info</span>
    </div>
</div>

@push('scripts')
<script>
    function showToast(message) {
        const toast = document.getElementById('orderToast');
        const msg   = document.getElementById('orderToastMessage');
        if (!toast || !msg) return;
        msg.textContent = message;
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        clearTimeout(window.__orderToastTimer);
        window.__orderToastTimer = setTimeout(() => {
            toast.classList.add('translate-y-24', 'opacity-0');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }, 3000);
    }
</script>
@endpush
@endsection