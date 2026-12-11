<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A5 Katalog & Search (GET /events)
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventCatalogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q'     => ['nullable', 'string', 'max:100'],
            'venue' => ['nullable', 'string', 'max:100'],
            'date'  => ['nullable', 'date'],
        ]);

        $events = Event::query()
            ->where('status', 'published')
            ->with('tickets:id,event_id,name,price')
            ->when($filters['q'] ?? null, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('venue', 'like', "%{$q}%");
                });
            })
            ->when($filters['venue'] ?? null, fn ($query, $venue) => $query->where('venue', 'like', "%{$venue}%"))
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('date', $date))
            ->orderBy('date')
            ->get();

        return response()->json(['data' => $events]);
    }
}
