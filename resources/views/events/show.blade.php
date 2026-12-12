@extends('layouts.app')

@section('title', 'Beranda — TiketApp')

@section('content')

{{-- ===== CTA SECTION (Traveloka Style) ===== --}}
<div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg hover:shadow-xl transition-shadow">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">

        {{-- Info harga mulai --}}
        <div class="flex flex-col gap-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider bg-orange-50 text-orange-600 rounded-lg w-fit">
                🎟️ Harga Mulai
            </span>

            @php
                $minPrice = $event->tickets->min('price');
                $totalQuota = $event->tickets->sum('quota');
            @endphp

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

        {{-- Tombol aksi --}}
        <div>
            @if ($totalQuota > 0)
                <a href="{{ auth()->check() ? route('orders.create-event', $event) : route('login') }}"
                    class="group inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 active:scale-[0.98] text-white font-extrabold px-6 py-3.5 rounded-2xl shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 transition-all duration-200 hover:-translate-y-0.5">

                    <svg class="w-5 h-5 group-hover:rotate-12 transition-transform"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                    </svg>

                    <span class="text-base">Pesan Tiket Sekarang</span>
                </a>
            @else
                <button disabled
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

    {{-- Info tambahan --}}
    <div class="mt-5 pt-5 border-t border-slate-100 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs">

        <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
            <svg class="w-4 h-4 text-emerald-500" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Pembayaran aman
        </span>

        <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
            <svg class="w-4 h-4 text-emerald-500" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            Konfirmasi instan
        </span>

        <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
            🛡️ 100% Tiket Resmi
        </span>

        <span class="inline-flex items-center gap-1.5 text-slate-500 font-medium">
            ⚡ E-Ticket Instan
        </span>
    </div>
</div>

@endsection