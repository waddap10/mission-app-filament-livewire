<?php

namespace App\Filament\App\Resources\Missions\Pages;

use App\Filament\App\Resources\Missions\MissionResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewMission extends ViewRecord
{
    protected static string $resource = MissionResource::class;

    protected function getHeaderActions(): array
    {
        $mission = $this->record;
        $user = auth()->user();

        $actions = [];
        // Only workers can start/end their own missions
        if ($user->hasRole('worker') && $mission->worker_id === $user->id) {

            // Start button - only show if pending
            if ($mission->status === 'pending') {
                $actions[] = Action::make('start')
                    ->label('Start Mission')
                    ->icon('heroicon-o-play')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function () use ($mission) {
                        $mission->update([
                            'status' => 'in_progress',
                            'started_at' => now(),
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Mission Started')
                            ->body('The mission has been started successfully.')
                            ->send();
                    });
            }

            // End button - only show if in progress
            if ($mission->status === 'in_progress') {
                $actions[] = Action::make('end')
                    ->label('End Mission')
                    ->icon('heroicon-o-check-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function () use ($mission) {
                        $mission->update([
                            'status' => 'completed',
                            'ended_at' => now(),
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Mission Completed')
                            ->body('The mission has been completed successfully.')
                            ->send();
                    });
            }
        }

        return $actions;
    }
}
