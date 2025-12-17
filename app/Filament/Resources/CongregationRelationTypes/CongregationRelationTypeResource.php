<?php

namespace App\Filament\Resources\CongregationRelationTypes;

use App\Filament\Resources\CongregationRelationTypes\Pages\ManageCongregationRelationTypes;
use App\Models\CongregationRelationType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CongregationRelationTypeResource extends Resource
{
    protected static ?string $model = CongregationRelationType::class;

    protected static ?string $navigationLabel = 'Tipe Hubungan';

    protected static ?string $modelLabel = 'Tipe Hubungan';

    protected static ?string $pluralModelLabel = 'Tipe Hubungan';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCongregationRelationTypes::route('/'),
        ];
    }
}
