<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A8 Manajemen Order (admin)
 */

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order')
                    ->schema([
                        TextEntry::make('kode_order')
                            ->label('Kode order'),
                        TextEntry::make('user.name')
                            ->label('Pembeli'),
                        TextEntry::make('total')
                            ->money('IDR'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('batas_bayar')
                            ->label('Batas bayar')
                            ->dateTime(),
                        TextEntry::make('dibuat_pada')
                            ->label('Dibuat pada')
                            ->dateTime(),
                    ])
                    ->columns(2),

                Section::make('Item tiket')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->hiddenLabel()
                            ->schema([
                                TextEntry::make('nama_item')
                                    ->label('Tiket'),
                                TextEntry::make('jumlah_tamu')
                                    ->label('Jumlah'),
                                TextEntry::make('harga')
                                    ->money('IDR'),
                                TextEntry::make('status')
                                    ->badge(),
                            ])
                            ->columns(4),
                    ]),

                Section::make('Pembayaran')
                    ->schema([
                        RepeatableEntry::make('pembayarans')
                            ->hiddenLabel()
                            ->placeholder('Belum ada pembayaran.')
                            ->schema([
                                TextEntry::make('jumlah')
                                    ->money('IDR'),
                                TextEntry::make('status')
                                    ->badge(),
                                TextEntry::make('waktu_bayar')
                                    ->label('Waktu bayar')
                                    ->dateTime(),
                            ])
                            ->columns(3),
                    ]),
            ]);
    }
}
