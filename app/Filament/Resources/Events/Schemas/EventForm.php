<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                FileUpload::make('image')
                ->label('Gambar')
                ->image() // Validasi khusus file gambar
                ->directory('products') // Folder penyimpanan di storage/app/public/products
                ->disk('public')
                ->nullable(),
                DateTimePicker::make('date')
                    ->required(),
                TextInput::make('venue')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('banner'),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published', 'sold_out' => 'Sold out', 'closed' => 'Closed'])
                    ->default('draft')
                    ->required(),

                // A3 Jenis Tiket: Ahmad Afandi (2024503001)
                Select::make('category')
                    ->label('Jenis tiket')
                    ->options([
                        'event'      => 'Tiket Event',
                        'pesawat'    => 'Tiket Pesawat',
                        'kereta_api' => 'Kereta Api',
                        'bus'        => 'Bus & Shuttle',
                    ])
                    ->default('event')
                    ->required(),
                TextInput::make('origin')
                    ->label('Asal')
                    ->helperText('Diisi untuk pesawat, kereta, dan bus. Kosongkan untuk event.'),
                TextInput::make('destination')
                    ->label('Tujuan'),
            ]);
    }
}
