<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->name }} - Tiket App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 antialiased">

    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="font-semibold text-gray-800">Tiket App</a>
            @auth
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:underline">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:underline">Masuk</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8 space-y-6">

        {{-- Detail event --}}
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            @if ($event->banner)
                <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->name }}"
                    class="w-full h-64 object-cover">
            @endif

            <div class="p-6">
                <div class="flex items-start justify-between gap-4">
                    <h1 class="text-2xl font-bold">{{ $event->name }}</h1>
                    @if ($event->status === 'sold_out')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Sold out</span>
                    @elseif ($event->status === 'closed')
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700">Ditutup</span>
                    @endif
                </div>

                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Tanggal</dt>
                        <dd class="font-medium">{{ $event->date->format('d M Y, H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Venue</dt>
                        <dd class="font-medium">{{ $event->venue }}</dd>
                    </div>
                </dl>

                @if ($event->description)
                    <p class="mt-4 text-gray-700 whitespace-pre-line">{{ $event->description }}</p>
                @endif
            </div>
        </div>

        {{-- Jenis tiket --}}
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-semibold mb-4">Tiket</h2>

            @php $bisaBeli = $event->status === 'published'; @endphp

            <div class="divide-y divide-gray-200">
                @forelse ($event->tickets as $ticket)
                    @php $sisa = $ticket->availableStock(); @endphp
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-medium">{{ $ticket->name }}</p>
                            <p class="text-sm text-gray-500">
                                @if ($sisa > 0) Sisa {{ $sisa }} tiket @else Habis @endif
                            </p>
                        </div>
                        <p class="font-semibold whitespace-nowrap">
                            Rp {{ number_format($ticket->price, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="py-4 text-gray-500">Belum ada tiket untuk event ini.</p>
                @endforelse
            </div>

            @if ($bisaBeli && $event->tickets->isNotEmpty())
                <div class="mt-4">
                    @auth
                        <a href="{{ route('pesan.create') }}"
                            class="inline-block px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-700">
                            Pesan Tiket
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-block px-4 py-2 bg-gray-800 text-white text-sm font-semibold rounded-md hover:bg-gray-700">
                            Masuk untuk memesan
                        </a>
                    @endauth
                </div>
            @endif
        </div>

        {{-- Rekomendasi hotel --}}
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h2 class="text-lg font-semibold">Rekomendasi Hotel</h2>
            <p class="text-sm text-gray-500 mb-4">
                @if ($dekatVenue)
                    Hotel di sekitar venue.
                @else
                    Belum ada hotel yang cocok dengan lokasi venue. Berikut hotel populer.
                @endif
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($hotels as $hotel)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="font-medium">{{ $hotel['nama'] }}</p>
                        <p class="text-sm text-gray-500">{{ $hotel['kota'] }}</p>
                        <p class="mt-2 font-semibold">
                            Rp {{ number_format($hotel['harga'], 0, ',', '.') }}
                            <span class="text-xs font-normal text-gray-500">/ malam</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="{{ url('/') }}" class="inline-block text-sm text-gray-600 hover:underline">&larr; Kembali</a>
    </main>
</body>
</html>