<?php

namespace App\Filament\Resources\WorshipSessions\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendancesRelationManager extends RelationManager
{
    protected static string $relationship = 'attendances';

    protected static ?string $title = 'Daftar Kehadiran';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('congregation_id')
                    ->label('Jemaat')
                    ->relationship('congregation', 'id_card_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('scanned_by')
                    ->label('Di-scan oleh')
                    ->maxLength(255),

                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('congregation.id_card_name')
            ->columns([
                TextColumn::make('congregation.id_card_name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('congregation.phone_number')
                    ->label('Nomor HP')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('scanned_at')
                    ->label('Waktu Scan')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('scanned_by')
                    ->label('Di-scan oleh')
                    ->toggleable(),

                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['scanned_at'] = now();
                        return $data;
                    }),
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('scanned_at', 'desc');
    }
}
