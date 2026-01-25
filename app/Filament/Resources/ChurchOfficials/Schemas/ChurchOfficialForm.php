<?php

namespace App\Filament\Resources\ChurchOfficials\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ChurchOfficialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pengurus')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('congregation_id')
                            ->label('Jemaat')
                            ->relationship('congregation', 'id_card_name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->id_card_name ?? $record->name ?? $record->birth_certificate_name ?? 'ID: '.$record->id)
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('position_id')
                            ->label('Jabatan')
                            ->relationship('position', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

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
                            ->required()
                            ->displayFormat('d/m/Y'),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->columns(2),
            ]);
    }
}
