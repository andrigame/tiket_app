<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventOrderController extends Controller
{
    public function create(Event $event)
    {
        abort_unless($event->tickets()->exists(), 404);
        $event->load('tickets');

        return view('orders.create-event', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'exists:tickets,id'],
            'quantity'  => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $ticket = $event->tickets()->findOrFail($data['ticket_id']);

        if ($ticket->quota < $data['quantity']) {
            return back()->withErrors([
                'quantity' => "Sisa quota tiket hanya {$ticket->quota}.",
            ])->withInput();
        }

        $total = $ticket->price * $data['quantity'];

        $order = DB::transaction(function () use ($request, $event, $ticket, $data, $total) {
            $order = Order::create([
                'kode_order'  => Str::upper(Str::random(12)),
                'pengguna_id' => $request->user()->id,
                'total'       => $total,
                'status'      => 'menunggu_bayar',
                'batas_bayar' => now()->addHour(),
            ]);

            $order->items()->create([
                'ticket_id'       => $ticket->id,
                'jenis'           => 'tiket_event',
                'nama_item'       => $ticket->name,
                'tanggal_mulai'   => $event->date,
                'tanggal_selesai' => $event->date,
                'jumlah_tamu'     => $data['quantity'],
                'harga'           => $total,
                'status'          => 'ditahan',
            ]);

            $ticket->decrement('quota', $data['quantity']);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('status', 'Pesanan dibuat. Silakan lakukan pembayaran.');
    }
}