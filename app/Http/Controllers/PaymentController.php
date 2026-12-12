<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
        abort_unless($order->pengguna_id === auth::id(), 403);
        $order->load('items.ticket', 'pembayarans');

        return view('orders.show', compact('order'));
    }

    public function pay(Order $order)
    {
        abort_unless($order->pengguna_id === auth::id(), 403);

        if ($order->status !== 'menunggu_bayar') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Order sudah tidak bisa dibayar.');
        }

        DB::transaction(function () use ($order) {
            // DUMMY: langsung anggap lunas
            $order->pembayarans()->create([
                'rekening_sumber' => auth::user()->no_rekening_bank ?? '0000000000',
                'rekening_tujuan' => '9999999999',  // dummy rekening sistem
                'jumlah'          => $order->total,
                'ref_bank_kode'   => 'DUMMY-' . Str::upper(Str::random(10)),
                'status'          => 'lunas',
                'waktu_bayar'     => now(),
            ]);

            $order->update(['status' => 'dikonfirmasi']);
            $order->items()->update(['status' => 'dikonfirmasi']);
        });

        return redirect()->route('orders.show', $order)
            ->with('status', 'Pembayaran berhasil bro! Tiket kamu sudah dikonfirmasi.');
    }
}