@extends('layouts.app')

@section('title', 'Tentang Kami — TiketApp')

@section('content')
@php
    $foto = fn ($id, $w = 1000) => "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?auto=compress&cs=tinysrgb&w={$w}";

    // nama, jabatan, keterangan, file foto di public/images/tim
    $tim = [
        ['John Doe', 'CEO & Founder', 'Pengusaha serial dengan hasrat untuk teknologi dan perjalanan.', 'john.jpg'],
        ['Jane Smith', 'Chief Technology Officer', 'Ahli dalam pengembangan platform yang skalabel.', 'jane.jpg'],
        ['Ahmed Khan', 'Head of Partnerships', 'Membangun hubungan strategis dengan hotel dan bank.', 'ahmed.jpg'],
    ];

    $alasan = [
        'Akses instan' => 'Pesan tiket, hotel, dan layanan dalam hitungan detik.',
        'Penawaran eksklusif' => 'Promo dan diskon khusus untuk pengguna kami.',
        'Dukungan 24/7' => 'Tim kami selalu siap membantu kamu.',
    ];
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap');
    .tk { font-family: 'Figtree', sans-serif; }
    .tk h1, .tk h2, .tk h3 { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -.02em; }
    .tk :focus-visible { outline: 3px solid #ff5a1f; outline-offset: 2px; }
</style>

<div class="tk bg-white text-[#10243e] pb-20">

    {{-- HERO --}}
    <header class="relative bg-[#10243e] bg-cover bg-center text-white pt-32 pb-20 md:pt-48" style="background-image:url('{{ $foto(20532119, 1920) }}')">
        <div class="absolute inset-0 bg-gradient-to-t from-[#10243e] via-[#10243e]/60 to-transparent"></div>
        <div class="relative max-w-6xl mx-auto px-4">
            <h1 class="text-4xl md:text-7xl font-extrabold leading-none max-w-3xl">Tentang TiketApp</h1>
            <p class="mt-4 max-w-xl text-base md:text-lg text-slate-100">Platform tiket yang menghubungkan kamu dengan hiburan, hotel, dan layanan perbankan.</p>
        </div>
        <svg class="absolute bottom-0 inset-x-0 w-full h-10 text-white" viewBox="0 0 1440 40" preserveAspectRatio="none" fill="currentColor" aria-hidden="true"><path d="M0 22C240 44 480 0 720 14s480 34 720 4V40H0Z"/></svg>
    </header>

    <div class="max-w-6xl mx-auto px-4">

        {{-- CERITA --}}
        <section class="mt-14 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold mb-5">Cerita kami</h2>
                <p class="text-slate-600 leading-relaxed mb-4">Didirikan pada tahun 2023, TiketApp lahir dari keinginan untuk menyederhanakan cara orang mengakses hiburan, akomodasi, dan layanan keuangan. Kami bermitra dengan hotel dan bank untuk menghadirkan pengalaman tanpa ribet.</p>
                <p class="text-slate-600 leading-relaxed">Visi kami adalah menjadi platform serba ada untuk semua kebutuhan perjalanan dan hiburanmu, dengan teknologi terkini, penawaran eksklusif, dan layanan pelanggan yang baik.</p>
            </div>
            <div class="relative pb-8 pr-8">
                <img src="{{ $foto(37790569) }}" alt="Penonton di sebuah konser" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-3xl bg-slate-200">
                <img src="{{ $foto(40576004, 500) }}" alt="Lampu panggung" loading="lazy" class="absolute bottom-0 right-0 w-1/2 aspect-square object-cover rounded-3xl border-8 border-white bg-slate-200">
            </div>
        </section>

        {{-- TIM --}}
        <section class="mt-20">
            <h2 class="text-3xl font-extrabold mb-6">Tim kami</h2>
            <div class="grid sm:grid-cols-3 gap-5">
                @foreach ($tim as [$nama, $jabatan, $ket, $file])
                    <article>
                        <div class="aspect-[4/5] rounded-3xl bg-sky-100 bg-cover bg-center relative overflow-hidden">
                            <span class="absolute inset-0 flex items-center justify-center text-6xl font-extrabold text-[#0b64d8]">{{ substr($nama, 0, 1) }}</span>
                            <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('{{ asset('images/tim/'.$file) }}')" role="img" aria-label="Foto {{ $nama }}"></div>
                        </div>
                        <h3 class="text-xl font-extrabold mt-3">{{ $nama }}</h3>
                        <p class="text-sm font-bold text-[#0b64d8]">{{ $jabatan }}</p>
                        <p class="text-sm text-slate-600 mt-1">{{ $ket }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- ALASAN --}}
        <section class="mt-20 rounded-3xl bg-[#10243e] text-white p-7 md:p-12">
            <h2 class="text-3xl font-extrabold">Kenapa pilih TiketApp?</h2>
            <p class="text-slate-300 mt-1 mb-8">Gabungan teknologi, kemitraan, dan layanan pelanggan.</p>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($alasan as $judul => $isi)
                    <div class="border-t-4 border-[#ff5a1f] pt-3">
                        <h3 class="text-xl font-extrabold">{{ $judul }}</h3>
                        <p class="text-slate-300 mt-1">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- NEWSLETTER --}}
        <section class="mt-16 bg-[#0b64d8] text-white rounded-3xl p-7 md:flex items-center justify-between gap-6">
            <div>
                <h2 class="text-2xl font-extrabold">Dapatkan berita dan penawaran terbaru</h2>
                <p class="text-blue-100">Daftar dengan emailmu.</p>
            </div>
            <form class="mt-4 md:mt-0" onsubmit="event.preventDefault(); this.querySelector('p').textContent = 'Terima kasih sudah berlangganan'; this.reset();">
                <div class="flex gap-2">
                    <input type="email" required aria-label="Alamat email" placeholder="Alamat email kamu" class="min-w-0 w-full md:w-72 rounded-full px-4 py-2.5 bg-white text-[#10243e]">
                    <button type="submit" class="shrink-0 rounded-full bg-[#10243e] px-5 font-bold">Langganan</button>
                </div>
                <p role="status" class="text-sm mt-2"></p>
            </form>
        </section>
    </div>
</div>
@endsection