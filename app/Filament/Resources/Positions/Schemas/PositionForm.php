<?php

namespace App\Filament\Resources\Positions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Jabatan')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Jabatan')
                            ->required()
                            ->maxLength(255),

                        Select::make('type')
                            ->label('Tipe Jabatan')
                            ->required()
                            ->options([
                                'ad_hoc' => 'Ad Hoc',
                                'structural' => 'Struktural',
                            ]),

                        Textarea::make('description')
                            ->label('Deskripsi Jabatan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
