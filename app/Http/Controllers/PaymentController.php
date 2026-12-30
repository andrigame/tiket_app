<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\TicketPass;

class PaymentController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->where('pengguna_id', Auth::id())
            ->orderByDesc('id')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->pengguna_id === Auth::id(), 403);
        $order->load([
            'items.ticket.event',
            'items.ticketPasses',
            'pembayarans',
        ]);

        return view('orders.show', compact('order'));
    }


    public function pay(Order $order)
    {
        abort_unless($order->pengguna_id === Auth::id(), 403);

        $paymentProcessed = DB::transaction(function () use ($order) {

            // Kunci order agar tidak diproses bersamaan
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cegah pembayaran dan penerbitan tiket berulang
            if ($lockedOrder->status !== 'menunggu_bayar') {
                return false;
            }

            // Catat pembayaran
            $lockedOrder->pembayarans()->create([
                'rekening_sumber' => Auth::user()->no_rekening_bank ?? '0000000000',
                'rekening_tujuan' => '9999999999',
                'jumlah'          => $lockedOrder->total,
                'ref_bank_kode'   => 'DUMMY-' . Str::upper(Str::random(10)),
                'status'          => 'lunas',
                'waktu_bayar'     => now(),
            ]);

            // Konfirmasi order
            $lockedOrder->update([
                'status' => 'dikonfirmasi',
            ]);

            // Konfirmasi semua item pesanan
            $lockedOrder->items()->update([
                'status' => 'dikonfirmasi',
            ]);

            // Ambil hanya item tiket event
            $eventItems = $lockedOrder->items()
                ->where('jenis', 'tiket_event')
                ->lockForUpdate()
                ->get();

            foreach ($eventItems as $item) {

                $quantity = (int) $item->jumlah_tamu;

                // Hitung tiket yang sudah pernah diterbitkan
                $existingPasses = $item->ticketPasses()->count();

                // Buat hanya tiket yang belum diterbitkan
                $missingPasses = max(0, $quantity - $existingPasses);

                for ($i = 0; $i < $missingPasses; $i++) {
                    TicketPass::create([
                        'order_item_id' => $item->id,
                        'token'         => Str::random(64),
                        'status'        => 'valid',
                    ]);
                }
            }

            return true;
        });

        if (!$paymentProcessed) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Order sudah tidak bisa dibayar.');
        }

        return redirect()->route('orders.show', $order)
            ->with('status', 'Pembayaran berhasil! E-ticket kamu sudah diterbitkan.');
    }
}
