<?php

namespace App\Filament\Resources\CommissionBoards;

use App\Filament\Resources\CommissionBoards\Pages\CreateCommissionBoard;
use App\Filament\Resources\CommissionBoards\Pages\EditCommissionBoard;
use App\Filament\Resources\CommissionBoards\Pages\ListCommissionBoards;
use App\Filament\Resources\CommissionBoards\Schemas\CommissionBoardForm;
use App\Filament\Resources\CommissionBoards\Tables\CommissionBoardsTable;
use App\Models\CommissionBoard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommissionBoardResource extends Resource
{
    protected static ?string $model = CommissionBoard::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Kepengurusan Komisi';

    protected static ?string $modelLabel = 'Kepengurusan Komisi';

    protected static ?string $pluralModelLabel = 'Kepengurusan Komisi';

    protected static string|\UnitEnum|null $navigationGroup = 'Komisi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function form(Schema $schema): Schema
    {
        return CommissionBoardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommissionBoardsTable::configure($table);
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
            'index' => ListCommissionBoards::route('/'),
            'create' => CreateCommissionBoard::route('/create'),
            'edit' => EditCommissionBoard::route('/{record}/edit'),
        ];
    }
}
