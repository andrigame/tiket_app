<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A4 Stok & Lock (POST /tickets/{ticket}/lock)
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketLockController extends Controller
{
    public function store(Request $request, Ticket $ticket): JsonResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $lock = $ticket->lock($data['qty'], $request->user()?->id);

        if (! $lock) {
            return response()->json([
                'message'   => 'Stok tidak cukup.',
                'available' => $ticket->availableStock(),
            ], 409);
        }

        return response()->json([
            'lock_id' => $lock->id,
            'expired' => $lock->expires_at->toIso8601String(),
        ], 201);
    }
}
