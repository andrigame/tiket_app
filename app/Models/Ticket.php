<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A3 Tiket, A4 Stok & Lock
 * edit by : Arwani (2024503010)
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Ticket extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'price',
        'quota',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function locks(): HasMany
    {
        return $this->hasMany(StockLock::class);
    }

    // Sisa stok = kuota dikurangi lock yang masih berlaku.
    public function availableStock(): int
    {
        $locked = (int) $this->locks()->active()->sum('quantity');

        return max(0, $this->quota - $locked);
    }

    // Tahan stok. Mengembalikan StockLock, atau null kalau stok tidak cukup.
    public function lock(int $quantity, ?int $userId = null, int $minutes = 15): ?StockLock
    {
        return DB::transaction(function () use ($quantity, $userId, $minutes) {
            // Kunci baris tiket supaya dua permintaan bersamaan antre (anti-oversold).
            $ticket = static::whereKey($this->id)->lockForUpdate()->first();

            if ($ticket->availableStock() < $quantity) {
                return null;
            }

            return $ticket->locks()->create([
                'user_id'    => $userId,
                'quantity'   => $quantity,
                'expires_at' => now()->addMinutes($minutes),
            ]);
        });
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isAvailable(int $qty = 1): bool
    {
        return $this->quota >= $qty;
    }
}
