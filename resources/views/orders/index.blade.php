@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
@php
    $totalOrders    = $orders->total();
    $countPending   = $orders->getCollection()->where('status', 'menunggu_bayar')->count();
    $countConfirmed = $orders->getCollection()->where('status', 'dikonfirmasi')->count();
    $countFailed    = $orders->getCollection()->where('status', 'gagal')->count();
@endphp

<div class="bg-slate-50 min-h-screen pb-20 pt-8">
    <div class="max-w-4xl mx-auto px-4 space-y-6">

        {{-- FLASH MESSAGE --}}
        @if (session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl flex items-center gap-2 text-sm font-medium">
                <span class="text-lg">✅</span> {{ session('status') }}
            </div>
        @endif

        {{-- HEADER BANNER --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-sky-600 via-blue-700 to-indigo-900 text-white p-6 md:p-8 shadow-xl">
            <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/10 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-10 w-56 h-56 rounded-full bg-sky-400/20 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-[11px] font-bold uppercase tracking-wider mb-3">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Riwayat Transaksi
                </div>
                <h1 class="text-2xl md:text-3xl font-black tracking-tight">Pesanan Saya</h1>
                <p class="mt-2 text-xs md:text-sm text-sky-100 leading-relaxed">
                    Pantau status tiketmu, selesaikan pembayaran, dan akses E-Ticket di satu tempat.
                </p>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Total Order</span>
                <span class="text-2xl font-black text-slate-900">{{ $totalOrders }}</span>
            </div>
            <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-amber-500 mb-1">Menunggu Bayar</span>
                <span class="text-2xl font-black text-amber-500">{{ $countPending }}</span>
            </div>
            <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-emerald-600 mb-1">Dikonfirmasi</span>
                <span class="text-2xl font-black text-emerald-600">{{ $countConfirmed }}</span>
            </div>
        </div>

        {{-- FILTER TABS --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
            <button type="button" onclick="filterOrders('all')" id="tab-all"
                    class="order-tab px-4 py-2 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-sm transition whitespace-nowrap">
                Semua ({{ $totalOrders }})
            </button>
            <button type="button" onclick="filterOrders('menunggu_bayar')" id="tab-menunggu_bayar"
                    class="order-tab px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition whitespace-nowrap">
                ⏳ Menunggu Bayar ({{ $countPending }})
            </button>
            <button type="button" onclick="filterOrders('dikonfirmasi')" id="tab-dikonfirmasi"
                    class="order-tab px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition whitespace-nowrap">
                ✓ Dikonfirmasi ({{ $countConfirmed }})
            </button>
            <button type="button" onclick="filterOrders('gagal')" id="tab-gagal"
                    class="order-tab px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition whitespace-nowrap">
                ✕ Gagal ({{ $countFailed }})
            </button>
        </div>

        {{-- ORDER LIST --}}
        <div id="orderList" class="space-y-3">
            @forelse ($orders as $order)
                @php
                    $firstItem = $order->items->first();
                    $eventBanner = $firstItem?->event?->banner ?? null;
                    $isPending = $order->status === 'menunggu_bayar';
                    $remainingSeconds = $isPending && $order->batas_bayar
                        ? max(0, now()->diffInSeconds($order->batas_bayar, false))
                        : null;
                @endphp

                <div class="order-card bg-white border border-slate-200/90 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300"
                     data-status="{{ $order->status }}">

                    <a href="{{ route('orders.show', $order) }}" class="block">
                        <div class="p-5 flex items-start gap-4">

                            {{-- THUMBNAIL EVENT (jika ada) --}}
                            <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-slate-100 overflow-hidden shrink-0 flex items-center justify-center">
                                @if ($eventBanner)
                                    <img src="{{ asset('storage/'.$eventBanner) }}" alt="Banner"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl">🎟️</span>
                                @endif
                            </div>

                            {{-- MAIN INFO --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2 flex-wrap">
                                    <div class="min-w-0">
                                        <p class="font-mono text-[11px] font-bold text-blue-600 uppercase tracking-wider">
                                            #{{ $order->kode_order }}
                                        </p>
                                        <p class="font-extrabold text-slate-900 text-sm md:text-base mt-0.5 truncate">
                                            {{ $firstItem?->nama_item ?? '—' }}
                                            @if ($order->items->count() > 1)
                                                <span class="text-xs font-medium text-slate-400">
                                                    (+{{ $order->items->count() - 1 }} item lain)
                                                </span>
                                            @endif
                                        </p>
                                    </div>

                                    {{-- STATUS BADGE --}}
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider shrink-0
                                        @if($order->status === 'dikonfirmasi') bg-emerald-100 text-emerald-700
                                        @elseif($order->status === 'menunggu_bayar') bg-amber-100 text-amber-700
                                        @elseif($order->status === 'gagal') bg-rose-100 text-rose-700
                                        @else bg-slate-100 text-slate-600 @endif">
                                        @if($order->status === 'dikonfirmasi') ✓
                                        @elseif($order->status === 'menunggu_bayar') ⏳
                                        @elseif($order->status === 'gagal') ✕
                                        @else •@endif
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                </div>

                                {{-- META INFO --}}
                                <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                    @if ($order->batas_bayar)
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $order->batas_bayar->format('d M Y • H:i') }}
                                        </span>
                                    @endif

                                    {{-- COUNTDOWN KHUSUS PENDING --}}
                                    @if ($isPending && $remainingSeconds !== null && $remainingSeconds > 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-600 font-bold countdown-timer"
                                              data-deadline="{{ $order->batas_bayar->timestamp * 1000 }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span class="countdown-text">menghitung…</span>
                                        </span>
                                    @endif
                                </div>

                                {{-- FOOTER: HARGA + CTA --}}
                                <div class="mt-3 flex items-end justify-between gap-2">
                                    <div>
                                        <span class="block text-[10px] text-slate-400 font-medium">Total</span>
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-xs font-extrabold text-orange-600">Rp</span>
                                            <span class="text-base font-black text-orange-600">
                                                {{ number_format($order->total, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    @if ($isPending)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 text-white text-[11px] font-bold shadow-sm">
                                            💳 Bayar Sekarang
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-[11px] font-bold">
                                            Lihat Detail
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                {{-- EMPTY STATE --}}
                <div class="bg-white border border-slate-200/90 rounded-3xl p-12 text-center shadow-sm">
                    <div class="mx-auto w-20 h-20 rounded-3xl bg-gradient-to-br from-blue-100 to-indigo-100 text-blue-600 flex items-center justify-center text-4xl mb-4">
                        🎟️
                    </div>
                    <h3 class="text-xl font-black text-slate-900">Belum Ada Pesanan</h3>
                    <p class="text-slate-500 text-sm mt-2 max-w-sm mx-auto leading-relaxed">
                        Kamu belum pernah memesan tiket. Yuk jelajahi event seru dan amankan kursimu sekarang!
                    </p>
                    <a href="{{ route('home') }}"
                       class="mt-6 inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-lg shadow-orange-500/25 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Cari Event Sekarang
                    </a>
                </div>
            @endforelse
        </div>

        {{-- EMPTY STATE PER FILTER --}}
        <div id="filterEmptyState" class="hidden bg-white border border-slate-200/90 rounded-3xl p-10 text-center shadow-sm">
            <div class="mx-auto w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center text-3xl mb-3">🔍</div>
            <h4 class="text-base font-bold text-slate-800">Tidak Ada Pesanan di Kategori Ini</h4>
            <p class="text-xs text-slate-500 mt-1">Coba pilih filter status lain.</p>
        </div>

        {{-- PAGINATION --}}
        @if ($orders->hasPages())
            <div class="pt-2">
                {{ $orders->links() }}
            </div>
        @endif

        {{-- TRUST BADGES --}}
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

@push('scripts')
<script>
    // === FILTER TABS ===
    function filterOrders(status) {
        const cards = document.querySelectorAll('.order-card');
        const tabs  = document.querySelectorAll('.order-tab');
        const emptyState = document.getElementById('filterEmptyState');
        let visibleCount = 0;

        tabs.forEach(tab => {
            tab.className = 'order-tab px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition whitespace-nowrap';
        });

        const activeTab = document.getElementById('tab-' + status);
        if (activeTab) {
            activeTab.className = 'order-tab px-4 py-2 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-sm transition whitespace-nowrap';
        }

        cards.forEach(card => {
            const show = status === 'all' || card.dataset.status === status;
            card.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0 || cards.length === 0);
        }
    }

    // === COUNTDOWN TIMER ===
    function updateCountdowns() {
        document.querySelectorAll('.countdown-timer').forEach(el => {
            const deadline = parseInt(el.dataset.deadline, 10);
            const diff = deadline - Date.now();
            const textEl = el.querySelector('.countdown-text');

            if (diff <= 0) {
                textEl.textContent = 'Kedaluwarsa';
                el.classList.remove('bg-rose-50', 'text-rose-600');
                el.classList.add('bg-slate-100', 'text-slate-500');
                return;
            }

            const hours = Math.floor(diff / 3_600_000);
            const mins  = Math.floor((diff % 3_600_000) / 60_000);
            const secs  = Math.floor((diff % 60_000) / 1_000);

            let text = '';
            if (hours > 0) text = `${hours}j ${mins}m ${secs}s`;
            else if (mins > 0) text = `${mins}m ${secs}s`;
            else text = `${secs}s`;

            textEl.textContent = text;
        });
    }

    if (document.querySelector('.countdown-timer')) {
        updateCountdowns();
        setInterval(updateCountdowns, 1000);
    }
</script>
@endpush
@endsection