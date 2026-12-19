<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A8 Manajemen Order (admin)
 */

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_order')
                    ->label('Kode order')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Pembeli')
                    ->searchable(),
                TextColumn::make('total')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu_bayar' => 'warning',
                        'dibayar'        => 'info',
                        'dikonfirmasi'   => 'success',
                        'gagal', 'dibatalkan' => 'danger',
                        default          => 'gray',
                    }),
                TextColumn::make('batas_bayar')
                    ->label('Batas bayar')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('dibuat_pada')
                    ->label('Dibuat pada')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('dibuat_pada', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'dibuat'         => 'Dibuat',
                        'menunggu_bayar' => 'Menunggu bayar',
                        'dibayar'        => 'Dibayar',
                        'dikonfirmasi'   => 'Dikonfirmasi',
                        'gagal'          => 'Gagal',
                        'dibatalkan'     => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
