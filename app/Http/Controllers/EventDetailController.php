<?php

/**
 * Fitur: A6 Detail Event + Rekomendasi Hotel
 * Dibuat oleh: (isi nama dan NIM-mu)
 */

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\HotelService;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventDetailController extends Controller
{
    public function show(Event $event, HotelService $hotelService): View
    {
        // Event draft belum boleh dilihat pengunjung.
        abort_if($event->status === 'draft', 404);

        $event->load('tickets');

        [$hotels, $dekatVenue] = $this->rekomendasiHotel($event, $hotelService);

        return view('events.show', compact('event', 'hotels', 'dekatVenue'));
    }

    // Hotel yang kotanya disebut di venue. Kalau tidak ada, tampilkan semua hotel.
    private function rekomendasiHotel(Event $event, HotelService $hotelService): array
    {
        $semua = $hotelService->daftar();
        $venue = Str::lower($event->venue);

        $cocok = array_values(array_filter(
            $semua,
            fn ($hotel) => Str::contains($venue, Str::lower($hotel['kota']))
        ));

        return $cocok ? [$cocok, true] : [$semua, false];
    }
}