<?php

namespace App\Filament\App\Pages;

use App\Filament\App\Widgets\MissionStatsWidget;
use App\Filament\App\Widgets\UpcomingMissionsWidget;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Dashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected string $view = 'filament.app.pages.dashboard';

    public function getWidgets(): array
    {
        return [
            MissionStatsWidget::class,
            UpcomingMissionsWidget::class,
        ];
    }
}
