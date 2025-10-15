<?php

namespace App\Filament\App\Resources\Missions;

use App\Filament\App\Resources\Missions\Pages\ListMissions;
use App\Filament\App\Resources\Missions\Pages\ViewMission;
use App\Filament\App\Resources\Missions\Schemas\MissionForm;
use App\Filament\App\Resources\Missions\Schemas\MissionInfolist;
use App\Filament\App\Resources\Missions\Tables\MissionsTable;
use App\Models\Mission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MissionResource extends Resource
{
    protected static ?string $model = Mission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'My Missions';

    public static function form(Schema $schema): Schema
    {
        return MissionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MissionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MissionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMissions::route('/'),
            'view' => ViewMission::route('/{record}'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function canCreate(): bool
    {
        return false; // Workers/Leaders cannot create missions
    }
}
