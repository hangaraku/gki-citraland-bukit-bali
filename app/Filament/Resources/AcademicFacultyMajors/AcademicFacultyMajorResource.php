<?php

namespace App\Filament\Resources\AcademicFacultyMajors;

use App\Filament\Resources\AcademicFacultyMajors\Pages\ManageAcademicFacultyMajors;
use App\Models\AcademicFacultyMajor;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AcademicFacultyMajorResource extends Resource
{
    protected static ?string $model = AcademicFacultyMajor::class;

    protected static ?string $navigationLabel = 'Jurusan';

    protected static ?string $modelLabel = 'Jurusan';

    protected static ?string $pluralModelLabel = 'Jurusan';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('academic_faculty_id')
                    ->label('Fakultas')
                    ->relationship('academicFaculty', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('academic_degree_id')
                    ->label('Tingkat Pendidikan')
                    ->relationship('academicDegree', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('title')
                    ->label('Gelar')
                    ->maxLength(255),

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
                TextColumn::make('academicFaculty.name')
                    ->label('Fakultas')
                    ->sortable(),

                TextColumn::make('academicDegree.name')
                    ->label('Tingkat Pendidikan')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Gelar')
                    ->toggleable(),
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
            'index' => ManageAcademicFacultyMajors::route('/'),
        ];
    }
}
