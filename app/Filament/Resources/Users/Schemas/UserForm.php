<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->maxLength(16),
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($set, $state) {
                        if (! in_array('leader', $state ?? [])) {
                            $set('venue_id', null);
                        }
                        if (! in_array('worker', $state ?? [])) {
                            $set('department_id', null);
                        }
                    }),
                Select::make('venue_id')
                    ->relationship('venue', 'name')
                    ->visible(fn (Get $get) => in_array('leader', $get('roles') ?? []))
                    ->required(fn (Get $get) => in_array('leader', $get('roles') ?? [])),
                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->visible(fn (Get $get) => in_array('worker', $get('roles') ?? []))
                    ->required(fn (Get $get) => in_array('worker', $get('roles') ?? [])),
            ]);
    }
}
