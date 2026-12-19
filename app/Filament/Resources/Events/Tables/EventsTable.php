<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                ImageColumn::make('image')
                    ->label('Gambar')
                    ->disk('public'),
                TextColumn::make('date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('venue')
                    ->searchable(),
                TextColumn::make('banner')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),

                // A3 Jenis Tiket: Ahmad Afandi (2024503001)
                TextColumn::make('category')
                    ->label('Jenis')
                    ->badge(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // A3 Jenis Tiket: Ahmad Afandi (2024503001)
                SelectFilter::make('category')
                    ->label('Jenis tiket')
                    ->options([
                        'event'      => 'Tiket Event',
                        'pesawat'    => 'Tiket Pesawat',
                        'kereta_api' => 'Kereta Api',
                        'bus'        => 'Bus & Shuttle',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}