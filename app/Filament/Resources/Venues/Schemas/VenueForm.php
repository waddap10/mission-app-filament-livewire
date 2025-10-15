<?php

namespace App\Filament\Resources\Venues\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VenueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                TextInput::make('capacity')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('length')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('width')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('height')
                    ->numeric()
                    ->minValue(1),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('venues')
                    ->maxSize(2048),
            ]);
    }
}
