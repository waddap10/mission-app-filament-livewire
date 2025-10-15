<?php

namespace App\Filament\Resources\Missions\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('venue_id')
                    ->relationship('venue', 'name')
                    ->required()
                    ->live()
                    ->searchable()
                    ->preload(),
                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->required()
                    ->live()
                    ->searchable()
                    ->preload(),
                Select::make('worker_id')
                    ->label('Worker')
                    ->options(function ($get) {
                        $departmentId = $get('department_id');
                        if (! $departmentId) {
                            return [];
                        }

                        return User::role('worker')
                            ->where('department_id', $departmentId)
                            ->pluck('name', 'id');
                    })
                    ->required()
                    ->searchable()
                    ->live()
                    ->disabled(fn ($get) => ! $get('department_id'))
                    ->helperText('Select a department first'),
                Textarea::make('description')
                    ->required()
                    ->maxLength(65535)
                    ->columnSpanFull(),
                DateTimePicker::make('scheduled_at')
                    ->required()
                    ->native(false)
                    ->minDate(now())
                    ->seconds(false),
                DateTimePicker::make('started_at')
                    ->native(false)
                    ->disabled()
                    ->dehydrated(false)
                    ->seconds(false)
                    ->visibleOn('edit'),
                DateTimePicker::make('ended_at')
                    ->native(false)
                    ->disabled()
                    ->dehydrated(false)
                    ->seconds(false)
                    ->visibleOn('edit'),
            ]);
    }
}
