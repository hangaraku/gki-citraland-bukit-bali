<?php

namespace App\Filament\Resources\CommissionBoards\Schemas;

use App\Models\CommissionBoardMember;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommissionBoardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kepengurusan')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('commission_id')
                            ->label('Komisi')
                            ->relationship('commission', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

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
                            ->itemLabel(fn (array $state): ?string => isset($state['role']) ? CommissionBoardMember::ROLES[$state['role']] ?? null : null
                            ),
                    ]),
            ]);
    }
}
