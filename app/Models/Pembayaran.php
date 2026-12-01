<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'rekening_sumber',
        'rekening_tujuan',
        'jumlah',
        'ref_bank_kode',
        'status',
        'waktu_bayar',
    ];

    protected function casts(): array
    {
        return [
            'jumlah'      => 'decimal:2',
            'waktu_bayar' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}