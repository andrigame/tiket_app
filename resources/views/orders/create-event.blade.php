@extends('layouts.app')
@section('title', 'Pesan — ' . $event->name)

@section('content')
<div class="bg-slate-50 min-h-screen pb-20 pt-8">
    <div class="max-w-2xl mx-auto px-4">

        {{-- HEADER BANNER (mirip hero kecil) --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-sky-600 via-blue-700 to-indigo-900 text-white p-6 md:p-8 shadow-xl mb-6">
            <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-10 w-56 h-56 rounded-full bg-sky-400/20 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-[11px] font-bold uppercase tracking-wider mb-3">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Pemesanan Tiket
                </div>
                <h1 class="text-2xl md:text-3xl font-black leading-tight">
                    {{ $event->name }}
                </h1>
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-sky-100">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $event->date->format('d M Y • H:i') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-sky-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $event->venue }}
                    </span>
                </div>
            </div>
        </div>

        {{-- FORM CARD --}}
        <div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg">

            {{-- ERROR ALERT --}}
            @if ($errors->any())
                <div class="mb-5 bg-rose-50 border border-rose-200 rounded-2xl p-4 text-sm text-rose-700">
                    <div class="flex items-start gap-2">
                        <span class="text-lg leading-none">⚠️</span>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('orders.store-event', $event) }}" class="space-y-5">
                @csrf

                {{-- PILIH TIKET --}}
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                        </svg>
                        Pilih Kategori Tiket
                    </label>
                    <select name="ticket_id" required onchange="updateTotal()"
                            class="w-full bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 rounded-2xl p-3 text-sm font-semibold text-slate-800 transition duration-150 cursor-pointer">
                        @foreach ($event->tickets as $t)
                            <option value="{{ $t->id }}"
                                    data-price="{{ $t->price }}"
                                    data-quota="{{ $t->quota }}"
                                    @disabled($t->quota <= 0)>
                                {{ $t->name }} — Rp {{ number_format($t->price, 0, ',', '.') }}
                                (sisa {{ $t->quota }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- JUMLAH --}}
                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                        </svg>
                        Jumlah Tiket
                    </label>
                    <input type="number" name="quantity" id="quantity" min="1" value="1" required
                           onchange="updateTotal()" oninput="updateTotal()"
                           class="w-full bg-slate-50 hover:bg-slate-100/80 focus:bg-white border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 rounded-2xl p-3 text-sm font-semibold text-slate-800 transition duration-150">
                </div>

                {{-- TOTAL BOX --}}
                <div class="bg-gradient-to-r from-amber-50 via-orange-50 to-amber-50 border border-amber-200/70 rounded-2xl p-4 flex items-center justify-between">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-amber-600 mb-0.5">
                            Total Pembayaran
                        </span>
                        <span class="text-xs text-slate-500">Sudah termasuk semua biaya</span>
                    </div>
                    <div class="flex items-baseline gap-1">
                        <span class="text-sm font-extrabold text-orange-600">Rp</span>
                        <b id="total-label" class="text-2xl font-black text-orange-600 tracking-tight">0</b>
                    </div>
                </div>

                {{-- CTA --}}
                <button type="submit"
                        class="group w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 active:scale-[0.98] text-white font-extrabold text-base rounded-2xl px-6 py-3.5 shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 transition duration-200">
                    <svg class="w-5 h-5 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Pesan & Lanjut Bayar</span>
                </button>

                {{-- TRUST BADGES --}}
                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs text-slate-500">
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
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
function updateTotal() {
    const sel = document.querySelector('select[name="ticket_id"]');
    const qty = parseInt(document.getElementById('quantity').value) || 0;
    const price = parseFloat(sel.selectedOptions[0]?.dataset.price) || 0;
    const total = price * qty;
    document.getElementById('total-label').textContent =
        total.toLocaleString('id-ID');
}
updateTotal();
</script>
@endpush
@endsection