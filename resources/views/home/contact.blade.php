@extends('layouts.app')

@section('title', 'Hubungi Kami — TiketApp')

@section('content')
@php
    $hero = 'https://images.pexels.com/photos/40576004/pexels-photo-40576004.jpeg?auto=compress&cs=tinysrgb&w=1920';

    // label, isi, tautan
    $kontak = [
        ['Telepon', '+62 812-3456-7890', 'tel:+6281234567890'],
        ['Email', 'support@tiketapp.com', 'mailto:support@tiketapp.com'],
        ['Alamat', 'Jl. Teknologi No. 1, Gedung Inovasi Lt. 15, Jakarta Selatan 12345, Indonesia', null],
        ['Jam kerja', 'Senin - Jumat, 09.00 - 18.00 WIB', null],
    ];

    $faq = [
        'Bagaimana cara memesan tiket?' => 'Buka halaman acara, pilih tiket, lalu ikuti langkah pemesanan. Pembayaran bisa lewat QRIS, transfer bank, atau virtual account.',
        'Apakah pembayaran aman?' => 'Ya, kami memakai enkripsi dan mitra pembayaran tepercaya untuk menjaga keamanan transaksimu.',
        'Bagaimana cara menghubungi dukungan?' => 'Pakai formulir di halaman ini, telepon kami, atau kirim email ke tim dukungan.',
    ];

    $input = 'mt-1 w-full rounded-2xl bg-slate-100 border-2 border-transparent px-4 py-3 focus:bg-white focus:border-[#0b64d8] focus:outline-none';
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap');
    .tk { font-family: 'Figtree', sans-serif; }
    .tk h1, .tk h2, .tk h3 { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -.02em; }
    .tk a:focus-visible, .tk button:focus-visible, .tk summary:focus-visible { outline: 3px solid #ff5a1f; outline-offset: 2px; }
</style>

<div class="tk bg-white text-[#10243e] pb-20">

    {{-- HERO --}}
    <header class="relative bg-[#10243e] bg-cover bg-center text-white pt-28 pb-32 md:pt-40" style="background-image:url('{{ $hero }}')">
        <div class="absolute inset-0 bg-gradient-to-t from-[#10243e] via-[#10243e]/60 to-[#10243e]/20"></div>
        <div class="relative max-w-6xl mx-auto px-4">
            <h1 class="text-4xl md:text-7xl font-extrabold leading-none">Hubungi kami</h1>
            <p class="mt-4 text-base md:text-lg text-slate-100">Ada pertanyaan, saran, atau masalah? Tim kami siap membantu.</p>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-4">

        {{-- KONTAK + FORM --}}
        <section class="relative -mt-16 grid md:grid-cols-5 rounded-3xl overflow-hidden shadow-2xl bg-white">
            <div class="md:col-span-2 bg-[#0b64d8] text-white p-7 md:p-10">
                <h2 class="text-2xl font-extrabold mb-6">Informasi kontak</h2>
                <dl class="space-y-5">
                    @foreach ($kontak as [$label, $isi, $link])
                        <div>
                            <dt class="text-sm text-blue-200">{{ $label }}</dt>
                            <dd class="text-lg font-bold">
                                @if ($link) <a href="{{ $link }}" class="hover:underline">{{ $isi }}</a> @else {{ $isi }} @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="md:col-span-3 p-7 md:p-10">
                <h2 class="text-2xl font-extrabold mb-6">Kirim pesan</h2>
                <form id="contactForm" class="grid md:grid-cols-2 gap-4">
                    <label class="text-sm font-bold">Nama lengkap <input type="text" name="name" required autocomplete="name" class="{{ $input }}"></label>
                    <label class="text-sm font-bold">Alamat email <input type="email" name="email" required autocomplete="email" class="{{ $input }}"></label>
                    <label class="text-sm font-bold md:col-span-2">Subjek <input type="text" name="subject" required class="{{ $input }}"></label>
                    <label class="text-sm font-bold md:col-span-2">Pesan <textarea name="message" rows="5" required class="{{ $input }}"></textarea></label>
                    <div class="md:col-span-2">
                        <button type="submit" class="rounded-full bg-[#ff5a1f] hover:bg-[#e04a12] text-white font-bold px-8 py-3">Kirim lewat email</button>
                        <p class="text-sm text-slate-500 mt-2">Aplikasi emailmu akan terbuka dengan pesan yang sudah terisi.</p>
                    </div>
                </form>
            </div>
        </section>

        {{-- FAQ --}}
        <section class="mt-20 max-w-3xl mx-auto">
            <h2 class="text-3xl font-extrabold text-center mb-6">Pertanyaan umum</h2>
            @foreach ($faq as $tanya => $jawab)
                <details name="faq-kontak" class="group mb-3 rounded-2xl bg-sky-50 px-5 py-4">
                    <summary class="flex justify-between gap-4 cursor-pointer list-none font-bold text-lg">
                        {{ $tanya }}
                        <span class="text-2xl leading-none text-[#0b64d8] group-open:rotate-45 transition" aria-hidden="true">+</span>
                    </summary>
                    <p class="mt-3 text-slate-600">{{ $jawab }}</p>
                </details>
            @endforeach
        </section>
    </div>
</div>

<script>
    document.getElementById('contactForm').addEventListener('submit', e => {
        e.preventDefault();
        const f = new FormData(e.target);
        const body = `${f.get('message')}\n\nNama: ${f.get('name')}\nEmail: ${f.get('email')}`;
        location.href = `mailto:support@tiketapp.com?subject=${encodeURIComponent(f.get('subject'))}&body=${encodeURIComponent(body)}`;
    });
</script>
@endsection