<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A3 Tiket (model Event dari A2)
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'name',
        'image',
        'date',
        'venue',
        'description',
        'banner',
        'status',
        'category',
        'origin',
        'destination',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
