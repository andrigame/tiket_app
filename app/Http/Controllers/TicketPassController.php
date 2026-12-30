<?php

namespace App\Http\Controllers;

use App\Models\TicketPass;
use App\Services\TicketQrService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TicketPassController extends Controller
{
    public function download(
        TicketPass $ticketPass,
        TicketQrService $qrService
    ) {
        $ticketPass->loadMissing([
            'orderItem.order.user',
            'orderItem.ticket.event',
        ]);

        $orderItem = $ticketPass->orderItem;
        $order = $orderItem->order;

        // Pastikan tiket milik pengguna yang sedang login
        abort_unless($order->pengguna_id === Auth::id(), 403);

        // Hanya tiket event yang boleh diunduh
        abort_unless($orderItem->jenis === 'tiket_event', 404);

        // Tiket hanya diterbitkan setelah order dikonfirmasi
        abort_unless($order->status === 'dikonfirmasi', 403);

        $event = $orderItem->ticket?->event;

        abort_if(!$event, 404, 'Data event tidak ditemukan.');

        $qrPath = $qrService->generate($ticketPass);

        $pdf = Pdf::loadView('tickets.pdf', [
            'ticketPass' => $ticketPass,
            'orderItem'  => $orderItem,
            'order'      => $order,
            'event'      => $event,
            'user'       => $order->user,
            'qrPath' => $qrPath,
        ]);

        $pdf->setPaper('A5', 'portrait');

        $pdfContent = $pdf->output();

        // Hapus file QR sementara setelah PDF selesai dibuat.
        if (file_exists($qrPath)) {
            unlink($qrPath);
        }

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' =>
            'attachment; filename="e-ticket-' . $ticketPass->id . '.pdf"',
        ]);
    }
}
