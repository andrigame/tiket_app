<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: D1 Order Expiry Job
 */

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Batalkan order menunggu_bayar yang sudah lewat batas bayar dan kembalikan kuota tiket';

    public function handle(): int
    {
        $expiredIds = Order::where('status', 'menunggu_bayar')
            ->where('batas_bayar', '<', now())
            ->pluck('id');

        $count = 0;

        foreach ($expiredIds as $id) {
            DB::transaction(function () use ($id, &$count) {
                // Kunci order lalu cek ulang: bisa jadi sudah dibayar sejak daftar di atas diambil.
                $order = Order::whereKey($id)->lockForUpdate()->first();

                if (! $order || $order->status !== 'menunggu_bayar') {
                    return;
                }

                foreach ($order->items as $item) {
                    if ($item->ticket_id && $item->status === 'ditahan') {
                        Ticket::whereKey($item->ticket_id)->increment('quota', $item->jumlah_tamu);
                    }
                }

                $order->items()->update(['status' => 'dibatalkan']);
                $order->update(['status' => 'dibatalkan']);

                $count++;
            });
        }

        $this->info("{$count} order kedaluwarsa dibatalkan.");

        return self::SUCCESS;
    }
}
