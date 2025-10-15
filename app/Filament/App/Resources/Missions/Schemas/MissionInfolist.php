<?php

namespace App\Filament\App\Resources\Missions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MissionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Mission Details')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('venue.name')
                            ->label('Venue'),
                        TextEntry::make('department.name')
                            ->label('Department'),
                        TextEntry::make('worker.name')
                            ->label('Worker'),
                        TextEntry::make('description')
                            ->columnSpanFull(),
                    ]),
                Section::make('Schedule & Status')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('scheduled_at')
                            ->dateTime(),
                        TextEntry::make('started_at')
                            ->dateTime()
                            ->placeholder('Not started yet'),
                        TextEntry::make('ended_at')
                            ->dateTime()
                            ->placeholder('Not completed yet'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'in_progress' => 'info',
                                'completed' => 'success',
                                default => 'gray',
                            }),
                    ]),
            ]);
    }
}
