<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: 2d Buat Pesanan
 */

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\HotelService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create(HotelService $hotelService)
    {
        return view('pesan.create', ['hotels' => $hotelService->daftar()]);
    }

    public function store(Request $request, HotelService $hotelService)
    {
        $data = $request->validate([
            'hotel_kode'      => ['required', 'string'],
            'tanggal_mulai'   => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'jumlah_tamu'     => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $hotel = $hotelService->cari($data['hotel_kode']);
        if (! $hotel) {
            return back()->withErrors(['hotel_kode' => 'Hotel tidak ditemukan.'])->withInput();
        }

        $malam = (int) Carbon::parse($data['tanggal_mulai'])->startOfDay()
            ->diffInDays(Carbon::parse($data['tanggal_selesai'])->startOfDay());
        $total = $hotel['harga'] * $malam;

        DB::transaction(function () use ($request, $hotelService, $hotel, $data, $total) {
            $mitraId = $hotelService->mitraId();

            $order = Order::create([
                'kode_order'  => Str::upper(Str::random(12)),
                'pengguna_id' => $request->user()->id,
                'total'       => $total,
                'status'      => 'dibuat',
                'batas_bayar' => now()->addDay(),
            ]);

            $order->items()->create([
                'mitra_id'        => $mitraId,
                'jenis'           => 'kamar_hotel',
                'nama_item'       => $hotel['nama'],
                'ref_hotel_kode'  => $hotel['kode'],
                'tanggal_mulai'   => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'jumlah_tamu'     => $data['jumlah_tamu'],
                'harga'           => $total,
                'status'          => 'ditahan',
            ]);

            $payload = [
                'ref_hotel_kode'  => $hotel['kode'],
                'tanggal_mulai'   => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'jumlah_tamu'     => $data['jumlah_tamu'],
            ];
            $hasil = $hotelService->tahanKamar($payload);

            DB::table('integrasi_logs')->insert([
                'order_id'        => $order->id,
                'mitra_id'        => $mitraId,
                'endpoint'        => '/hotel/tahan-kamar',
                'idempotency_key' => (string) Str::uuid(),
                'request_body'    => json_encode($payload),
                'response_status' => $hasil['status'],
                'response_body'   => json_encode($hasil['body']),
                'waktu'           => now(),
            ]);

            if ($hasil['ok']) {
                $order->update(['status' => 'menunggu_bayar']);
            } else {
                $order->update(['status' => 'gagal']);
                $order->items()->update(['status' => 'dibatalkan']);
            }
        });

        return redirect()->route('dashboard')->with('status', 'Pesanan berhasil dibuat.');
    }
}
