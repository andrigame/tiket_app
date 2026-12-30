<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $table = 'order_items';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'mitra_id',
        'ticket_id',      // ← TAMBAH
        'jenis',
        'nama_item',
        'ref_hotel_kode',
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah_tamu',
        'harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'   => 'date',
            'tanggal_selesai' => 'date',
            'harga'           => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    // ← TAMBAH
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    /**
     * Relasi ke tiket individual yang diterbitkan.
     */
    public function ticketPasses(): HasMany
    {
        return $this->hasMany(TicketPass::class, 'order_item_id');
    }

    // ← TAMBAH ini akan dipakai ketika sudah ada mitra
    // public function mitra(): BelongsTo
    // {
    //     return $this->belongsTo(Mitra::class, 'mitra_id');
    // }
}
