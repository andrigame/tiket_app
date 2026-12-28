<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: D3 Mitra (admin), data mitra hotel_app dan bank_app
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $table = 'mitras';

    // Skema dosen tidak punya created_at/updated_at.
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'jenis',
        'base_url',
        'api_key',
        'status',
    ];
}
