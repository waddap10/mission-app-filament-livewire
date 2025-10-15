<?php

namespace App\Filament\App\Widgets;

use App\Models\Mission;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class UpcomingMissionsWidget extends TableWidget
{
    protected static ?string $heading = 'Upcoming Missions';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $user = auth()->user();

        $query = Mission::query()
            ->where('status', 'pending')
            ->orderBy('scheduled_at', 'asc')
            ->limit(5);

        if ($user->hasRole('worker')) {
            $query->where('worker_id', $user->id);
        } elseif ($user->hasRole('leader')) {
            $query->where('venue_id', $user->venue_id);
        }

        return $table
            ->query(fn (): Builder => Mission::query())
            ->columns([
                TextColumn::make('venue.name')
                    ->label('Venue'),
                TextColumn::make('department.name')
                    ->label('Department')
                    ->visible(fn () => auth()->user()->hasRole('leader')),
                TextColumn::make('worker.name')
                    ->label('Worker')
                    ->visible(fn () => auth()->user()->hasRole('leader')),
                TextColumn::make('description')
                    ->limit(50),
                TextColumn::make('scheduled_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color('warning'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
