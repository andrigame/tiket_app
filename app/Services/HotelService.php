<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: 2d Buat Pesanan - penghubung ke hotel_app (sementara data dummy)
 */

namespace App\Services;

use Illuminate\Support\Facades\DB;

class HotelService
{
    // TODO: ganti isi method-method di bawah ke API hotel_app kalau kontraknya sudah jelas.

    public function daftar(): array
    {
        return [
            ['kode' => 'HTL-001', 'nama' => 'Hotel Melati Surabaya', 'kota' => 'Surabaya', 'harga' => 350000],
            ['kode' => 'HTL-002', 'nama' => 'Hotel Bromo View',      'kota' => 'Probolinggo', 'harga' => 500000],
            ['kode' => 'HTL-003', 'nama' => 'Hotel Ijen Asri',       'kota' => 'Bondowoso', 'harga' => 275000],
        ];
    }

    public function cari(string $kode): ?array
    {
        foreach ($this->daftar() as $hotel) {
            if ($hotel['kode'] === $kode) {
                return $hotel;
            }
        }
        return null;
    }

    // Ambil id mitra hotel di tabel mitras (dibuat otomatis kalau belum ada).
    public function mitraId(): int
    {
        DB::table('mitras')->updateOrInsert(
            ['kode' => 'hotel_a'],
            ['jenis' => 'hotel', 'base_url' => 'http://localhost/dummy', 'api_key' => 'dummy', 'status' => 'aktif']
        );

        return (int) DB::table('mitras')->where('kode', 'hotel_a')->value('id');
    }

    // Menahan kamar. Sekarang selalu sukses (dummy).
    public function tahanKamar(array $payload): array
    {
        return ['ok' => true, 'status' => 200, 'body' => ['message' => 'Kamar ditahan (dummy)', 'data' => $payload]];
    }
}
