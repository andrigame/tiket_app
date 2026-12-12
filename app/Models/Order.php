<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $table = 'orders';
    public $timestamps = false;   // skema dosen tidak punya created_at/updated_at

    protected $fillable = [
        'kode_order',
        'pengguna_id',
        'total',
        'status',
        'batas_bayar',
    ];

    protected function casts(): array
    {
        return [
            'total'       => 'decimal:2',
            'batas_bayar' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
}