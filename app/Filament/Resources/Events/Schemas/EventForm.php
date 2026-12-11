<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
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
            ]);
    }
}
