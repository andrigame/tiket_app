{{-- Dibuat oleh: Ahmad Afandi (2024503001) | Fitur: 2d Buat Pesanan --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Pesanan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('pesan.store') }}">
                    @csrf

                    <div>
                        <x-input-label for="hotel_kode" value="Hotel" />
                        <select id="hotel_kode" name="hotel_kode"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @foreach ($hotels as $h)
                                <option value="{{ $h['kode'] }}" @selected(old('hotel_kode') === $h['kode'])>
                                    {{ $h['nama'] }} ({{ $h['kota'] }}) - Rp {{ number_format($h['harga'], 0, ',', '.') }}/malam
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('hotel_kode')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="tanggal_mulai" value="Check-in" />
                        <x-text-input id="tanggal_mulai" class="block mt-1 w-full" type="date" name="tanggal_mulai" :value="old('tanggal_mulai')" required />
                        <x-input-error :messages="$errors->get('tanggal_mulai')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="tanggal_selesai" value="Check-out" />
                        <x-text-input id="tanggal_selesai" class="block mt-1 w-full" type="date" name="tanggal_selesai" :value="old('tanggal_selesai')" required />
                        <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="jumlah_tamu" value="Jumlah tamu" />
                        <x-text-input id="jumlah_tamu" class="block mt-1 w-full" type="number" name="jumlah_tamu" min="1" max="10" :value="old('jumlah_tamu', 1)" required />
                        <x-input-error :messages="$errors->get('jumlah_tamu')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <x-primary-button>Pesan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
