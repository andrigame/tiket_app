<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: D3 Mitra (admin), data mitra hotel_app dan bank_app
 */

namespace App\Filament\Resources\Mitras\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MitraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode')
                    ->label('Kode mitra')
                    ->helperText('Contoh: hotel_a, bank_a. Harus unik.')
                    ->required()
                    ->maxLength(20)
                    ->unique(ignoreRecord: true),
                Select::make('jenis')
                    ->label('Jenis')
                    ->options([
                        'hotel' => 'Hotel (hotel_app)',
                        'bank'  => 'Bank (bank_app)',
                    ])
                    ->required(),
                TextInput::make('base_url')
                    ->label('Base URL')
                    ->helperText('Alamat dasar API mitra, contoh: http://127.0.0.1:9000/api')
                    ->url()
                    ->required()
                    ->maxLength(255),
                TextInput::make('api_key')
                    ->label('API key')
                    ->password()
                    ->revealable()
                    ->required()
                    ->maxLength(255),
                Select::make('status')
                    ->options([
                        'aktif'    => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
