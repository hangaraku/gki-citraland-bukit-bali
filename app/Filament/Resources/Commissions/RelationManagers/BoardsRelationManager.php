<?php

namespace App\Filament\Resources\Commissions\RelationManagers;

use App\Filament\Resources\CommissionBoards\CommissionBoardResource;
use App\Models\CommissionBoardMember;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BoardsRelationManager extends RelationManager
{
    protected static string $relationship = 'boards';

    protected static ?string $title = 'Kepengurusan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kepengurusan')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('church_official_id')
                            ->label('Majelis Pendamping')
                            ->relationship(
                                name: 'churchOfficial',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->with(['congregation', 'position'])->where('is_active', true)
                            )
                            ->getOptionLabelFromRecordUsing(fn ($record) => ($record->congregation?->id_card_name ?? $record->congregation?->name ?? $record->congregation?->birth_certificate_name ?? 'Unknown').' - '.($record->position?->name ?? 'Unknown'))
                            ->searchable()
                            ->preload(),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2),

                Section::make('Periode')
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required(),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai'),
                    ])
                    ->columns(2),

                Section::make('Pengurus')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('members')
                            ->label('Daftar Pengurus')
                            ->relationship()
                            ->schema([
                                Select::make('congregation_id')
                                    ->label('Jemaat')
                                    ->relationship('congregation', 'id_card_name')
                                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->id_card_name ?? $record->name ?? $record->birth_certificate_name ?? 'ID: '.$record->id)
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Select::make('role')
                                    ->label('Jabatan')
                                    ->options(CommissionBoardMember::ROLES)
                                    ->required(),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Pengurus')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => isset($state['role']) ? CommissionBoardMember::ROLES[$state['role']] ?? null : null),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('start_date')
            ->recordUrl(fn ($record) => CommissionBoardResource::getUrl('edit', ['record' => $record]))
            ->columns([
                TextColumn::make('start_date')
                    ->label('Tanggal Mulai')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('Tanggal Selesai')
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('Sekarang'),

                TextColumn::make('churchOfficial.congregation.id_card_name')
                    ->label('Majelis Pendamping')
                    ->placeholder('-'),

                TextColumn::make('members_count')
                    ->label('Jumlah Pengurus')
                    ->counts('members'),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Kepengurusan'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
