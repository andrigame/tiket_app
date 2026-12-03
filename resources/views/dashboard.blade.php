<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pesanan Saya
        </h2>
    </x-slot>

    @php
        $orders = auth()->user()
            ->orders()
            ->withCount('items')
            ->orderByDesc('dibuat_pada')
            ->paginate(10);

        $badge = [
            'dibuat'         => 'bg-gray-100 text-gray-700',
            'menunggu_bayar' => 'bg-yellow-100 text-yellow-800',
            'dibayar'        => 'bg-blue-100 text-blue-800',
            'dikonfirmasi'   => 'bg-green-100 text-green-800',
            'gagal'          => 'bg-red-100 text-red-800',
            'dibatalkan'     => 'bg-red-100 text-red-800',
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900">Halo, {{ auth()->user()->name }}!</h3>
    <p            p class="text-gray-600 mt-1">Berikut daftar pesananmu.</p>

            {{-- Tombol Buat Pesanan: Ahmad Afandi (2024503001), fitur 2d --}}
                <a href="{{ route('pesan.create') }}"
                    class="inline-flex items-center mt-4 px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                         + Buat Pesanan
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Batas Bayar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $order->kode_order }}</td>
                                <td class="px-6 py-4">{{ $order->dibuat_pada->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">{{ $order->items_count }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">{{ $order->batas_bayar->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $badge[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Kamu belum punya pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
