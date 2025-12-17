<?php

namespace App\Filament\Resources\WorshipSessions;

use App\Filament\Resources\WorshipServices\WorshipServiceResource;
use App\Filament\Resources\WorshipSessions\Pages\CreateWorshipSession;
use App\Filament\Resources\WorshipSessions\Pages\EditWorshipSession;
use App\Filament\Resources\WorshipSessions\Pages\ListWorshipSessions;
use App\Filament\Resources\WorshipSessions\RelationManagers;
use App\Filament\Resources\WorshipSessions\Schemas\WorshipSessionForm;
use App\Filament\Resources\WorshipSessions\Tables\WorshipSessionsTable;
use App\Models\WorshipSession;
use BackedEnum;
use Filament\Resources\ParentResourceRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WorshipSessionResource extends Resource
{
    protected static ?string $model = WorshipSession::class;

    public static function getParentResourceRegistration(): ?ParentResourceRegistration
    {
        return WorshipServiceResource::asParent()
            ->relationship('sessions')
            ->inverseRelationship('worshipService');
    }

    protected static ?string $navigationLabel = 'Sesi Ibadah';

    protected static ?string $modelLabel = 'Sesi Ibadah';

    protected static ?string $pluralModelLabel = 'Sesi Ibadah';

    protected static bool $shouldRegisterNavigation = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    public static function form(Schema $schema): Schema
    {
        return WorshipSessionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorshipSessionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AttendancesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorshipSessions::route('/'),
            'create' => CreateWorshipSession::route('/create'),
            'edit' => EditWorshipSession::route('/{record}/edit'),
        ];
    }
}
