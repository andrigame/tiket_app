<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: D3 Mitra (admin), data mitra hotel_app dan bank_app
 */

namespace App\Filament\Resources\Mitras\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MitrasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hotel' => 'info',
                        'bank'  => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('base_url')
                    ->label('Base URL')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('jenis')
                    ->options([
                        'hotel' => 'Hotel',
                        'bank'  => 'Bank',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'aktif'    => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
