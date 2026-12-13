@extends('layouts.app')

@extends('layouts.app')

@section('title', $event->name . ' — TiketApp')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

    {{-- Detail event --}}
    <div class="bg-white border border-slate-200/90 shadow-sm rounded-3xl overflow-hidden">
        @if ($event->banner)
            <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->name }}"
                class="w-full h-64 object-cover">
        @endif

        <div class="p-6 md:p-8">
            <div class="flex items-start justify-between gap-4">
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900">{{ $event->name }}</h1>
                @if ($event->status === 'sold_out')
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Sold out</span>
                @elseif ($event->status === 'closed')
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-200 text-slate-700">Ditutup</span>
                @endif
            </div>

            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="font-medium text-slate-800">{{ $event->date->format('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Venue</dt>
                    <dd class="font-medium text-slate-800">{{ $event->venue }}</dd>
                </div>
            </dl>

            @if ($event->description)
                <p class="mt-4 text-slate-700 whitespace-pre-line">{{ $event->description }}</p>
            @endif
        </div>
    </div>

    {{-- Daftar tiket & sisa stok aktual (memperhitungkan lock) --}}
    @php
        $bisaBeli = $event->status === 'published';
        $totalSisaStok = $event->tickets->sum(fn ($ticket) => $ticket->availableStock());
        $minPrice = $event->tickets->min('price');
    @endphp

    <div class="bg-white border border-slate-200/90 shadow-sm rounded-3xl p-6 md:p-8">
        <h2 class="text-lg font-semibold text-slate-900 mb-4">Pilihan Tiket</h2>

        <div class="divide-y divide-slate-200">
            @forelse ($event->tickets as $ticket)
                @php $sisa = $ticket->availableStock(); @endphp
                <div class="py-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="font-medium text-slate-900">{{ $ticket->name }}</p>
                        <p class="text-sm text-slate-500">
                            @if ($sisa > 0)
                                Sisa {{ $sisa }} tiket
                            @else
                                Habis
                            @endif
                        </p>
                    </div>
                    <p class="font-semibold text-slate-900 whitespace-nowrap">
                        Rp {{ number_format($ticket->price, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <p class="py-4 text-slate-500">Belum ada tiket untuk event ini.</p>
            @endforelse
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg hover:shadow-xl transition-shadow">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="flex flex-col gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider bg-orange-50 text-orange-600 rounded-lg w-fit">
                    Harga Mulai
                </span>

                @if ($minPrice !== null)
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-sm font-extrabold text-orange-600">Rp</span>
                        <span class="text-3xl font-black text-orange-600 tracking-tight">
                            {{ number_format($minPrice, 0, ',', '.') }}
                        </span>
                        <span class="text-sm font-normal text-slate-400">/ tiket</span>
                    </div>
                @else
                    <span class="text-base font-semibold text-slate-400">
                        Harga Belum Rilis
                    </span>
                @endif
            </div>

            <div>
                @if ($bisaBeli && $totalSisaStok > 0)
                    @php
                        $orderUrl = \Illuminate\Support\Facades\Route::has('orders.create-event')
                            ? route('orders.create-event', $event)
                            : route('pesan.create');
                    @endphp
                    <a href="{{ auth()->check() ? $orderUrl : route('login') }}"
                        class="group inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 active:scale-[0.98] text-white font-extrabold px-6 py-3.5 rounded-2xl shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 transition-all duration-200 hover:-translate-y-0.5">
                        <svg class="w-5 h-5 group-hover:rotate-12 transition-transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                        <span class="text-base">Pesan Tiket Sekarang</span>
                    </a>
                @else
                    <button type="button" disabled
                        class="inline-flex items-center justify-center gap-2 bg-slate-200 text-slate-500 font-bold px-6 py-3.5 rounded-2xl cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Tiket Habis
                    </button>
                @endif
            </div>
        </div>

        <div class="mt-5 pt-5 border-t border-slate-100 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">
            <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Pembayaran aman
            </span>

            <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Konfirmasi instan
            </span>

            <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
                100% Tiket Resmi
            </span>

            <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
                E-Ticket Instan
            </span>
        </div>
    </div>

    {{-- Rekomendasi hotel (tampil otomatis jika controller mengirim $hotels) --}}
    @if (!empty($hotels))
        <div class="bg-white border border-slate-200/90 shadow-sm rounded-3xl p-6 md:p-8">
            <h2 class="text-lg font-semibold text-slate-900">Rekomendasi Hotel</h2>
            <p class="text-sm text-slate-500 mb-4">
                @if (!empty($dekatVenue))
                    Hotel di sekitar venue.
                @else
                    Belum ada hotel yang cocok dengan lokasi venue. Berikut hotel populer.
                @endif
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($hotels as $hotel)
                    <div class="border border-slate-200 rounded-xl p-4">
                        <p class="font-medium text-slate-900">{{ $hotel['nama'] }}</p>
                        <p class="text-sm text-slate-500">{{ $hotel['kota'] }}</p>
                        <p class="mt-2 font-semibold text-slate-900">
                            Rp {{ number_format($hotel['harga'], 0, ',', '.') }}
                            <span class="text-xs font-normal text-slate-500">/ malam</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <a href="{{ url('/') }}" class="inline-block text-sm text-slate-600 hover:underline">&larr; Kembali</a>
</div>
@endsection
