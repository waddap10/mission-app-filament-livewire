<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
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
                    ->live()
                    ->afterStateUpdated(function ($set, $state) {
                        if ($state != 2) { // Assuming 'leader' role ID is 2
                            $set('venue_id', null);
                        }
                        if ($state != 3) { // Assuming 'worker' role ID is 3
                            $set('department_id', null);
                        }
                    }),
                Select::make('venue_id')
                    ->relationship('venue', 'name')
                    ->visible(fn ($get) => $get('roles') == 2) // leader role ID
                    ->required(fn ($get) => $get('roles') == 2),

                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->visible(fn ($get) => $get('roles') == 3) // worker role ID
                    ->required(fn ($get) => $get('roles') == 3),
            ]);
    }
}
