@extends('layouts.app')
@section('title', 'Order ' . $order->kode_order)

@section('content')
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

        {{-- HEADER BANNER (mirip hero kecil) --}}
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

                {{-- STATUS BADGE --}}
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

        {{-- ITEM CARD --}}
        <div class="bg-white border border-slate-200/90 rounded-3xl p-6 md:p-8 shadow-lg">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">🎟️</span>
                <h2 class="font-extrabold text-slate-900 text-lg">Item Tiket</h2>
            </div>

            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 flex justify-between items-center gap-4 hover:bg-slate-100/80 transition">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 text-sm md:text-base truncate">{{ $item->nama_item }}</p>
                            <p class="text-xs text-slate-500 mt-1 inline-flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded bg-white border border-slate-200 font-semibold text-slate-600">
                                    {{ $item->jumlah_tamu }}× tiket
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

        {{-- PEMBAYARAN CARD --}}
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

        {{-- RIWAYAT PEMBAYARAN --}}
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

        {{-- BACK LINK --}}
        <div class="text-center pt-2">
            <a href="{{ route('orders.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700 hover:gap-2.5 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke daftar order
            </a>
        </div>

        {{-- TRUST BADGES FOOTER --}}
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
@endsection