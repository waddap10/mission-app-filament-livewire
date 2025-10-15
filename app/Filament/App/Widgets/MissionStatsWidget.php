<?php

namespace App\Filament\App\Widgets;

use App\Models\Mission;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MissionStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();

        if ($user->hasRole('worker')) {
            $query = Mission::where('worker_id', $user->id);
        } elseif ($user->hasRole('leader')) {
            $query = Mission::where('venue_id', $user->venue_id);
        } else {
            $query = Mission::query();
        }

        return [
            Stat::make('Pending Missions', $query->clone()->where('status', 'pending')->count())
                ->description('Waiting to start')
                ->color('warning')
                ->icon('heroicon-o-clock'),

            Stat::make('In Progress', $query->clone()->where('status', 'in_progress')->count())
                ->description('Currently active')
                ->color('info')
                ->icon('heroicon-o-arrow-path'),

            Stat::make('Completed', $query->clone()->where('status', 'completed')->count())
                ->description('Finished missions')
                ->color('success')
                ->icon('heroicon-o-check-circle'),
        ];
    }
}
