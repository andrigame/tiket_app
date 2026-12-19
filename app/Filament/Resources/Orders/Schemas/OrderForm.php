<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A8 Manajemen Order (admin)
 */

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_order')
                    ->label('Kode order')
                    ->disabled(),
                Select::make('pengguna_id')
                    ->label('Pembeli')
                    ->relationship('user', 'name')
                    ->disabled(),
                TextInput::make('total')
                    ->label('Total')
                    ->prefix('Rp')
                    ->disabled(),
                DateTimePicker::make('batas_bayar')
                    ->label('Batas bayar')
                    ->disabled(),
                Select::make('status')
                    ->options([
                        'dibuat'         => 'Dibuat',
                        'menunggu_bayar' => 'Menunggu bayar',
                        'dibayar'        => 'Dibayar',
                        'dikonfirmasi'   => 'Dikonfirmasi',
                        'gagal'          => 'Gagal',
                        'dibatalkan'     => 'Dibatalkan',
                    ])
                    ->required(),
            ]);
    }
}
