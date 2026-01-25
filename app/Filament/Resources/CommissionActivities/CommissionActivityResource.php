<?php

namespace App\Filament\Resources\CommissionActivities;

use App\Filament\Resources\CommissionActivities\Pages\CreateCommissionActivity;
use App\Filament\Resources\CommissionActivities\Pages\EditCommissionActivity;
use App\Filament\Resources\CommissionActivities\Pages\ListCommissionActivities;
use App\Filament\Resources\CommissionActivities\Schemas\CommissionActivityForm;
use App\Filament\Resources\CommissionActivities\Tables\CommissionActivitiesTable;
use App\Models\CommissionActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommissionActivityResource extends Resource
{
    protected static ?string $model = CommissionActivity::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Aktivitas Komisi';

    protected static ?string $modelLabel = 'Aktivitas Komisi';

    protected static ?string $pluralModelLabel = 'Aktivitas Komisi';

    protected static string|\UnitEnum|null $navigationGroup = 'Komisi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    public static function form(Schema $schema): Schema
    {
        return CommissionActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommissionActivitiesTable::configure($table);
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
            'index' => ListCommissionActivities::route('/'),
            'create' => CreateCommissionActivity::route('/create'),
            'edit' => EditCommissionActivity::route('/{record}/edit'),
        ];
    }
}
