<?php

namespace App\Filament\Resources\ChurchOfficials;

use App\Filament\Resources\ChurchOfficials\Pages\CreateChurchOfficial;
use App\Filament\Resources\ChurchOfficials\Pages\EditChurchOfficial;
use App\Filament\Resources\ChurchOfficials\Pages\ListChurchOfficials;
use App\Filament\Resources\ChurchOfficials\Schemas\ChurchOfficialForm;
use App\Filament\Resources\ChurchOfficials\Tables\ChurchOfficialsTable;
use App\Models\ChurchOfficial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ChurchOfficialResource extends Resource
{
    protected static ?string $model = ChurchOfficial::class;

    protected static ?string $navigationLabel = 'Pengurus Gereja';

    protected static ?string $modelLabel = 'Pengurus Gereja';

    protected static ?string $pluralModelLabel = 'Pengurus Gereja';

    protected static string|\UnitEnum|null $navigationGroup = 'Kepengurusan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function form(Schema $schema): Schema
    {
        return ChurchOfficialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChurchOfficialsTable::configure($table);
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
            'index' => ListChurchOfficials::route('/'),
            'create' => CreateChurchOfficial::route('/create'),
            'edit' => EditChurchOfficial::route('/{record}/edit'),
        ];
    }
}
