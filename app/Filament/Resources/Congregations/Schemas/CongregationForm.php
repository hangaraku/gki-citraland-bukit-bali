<?php

namespace App\Filament\Resources\Congregations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CongregationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pribadi')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('birth_certificate_name')
                            ->label('Nama di Akta Kelahiran')
                            ->maxLength(255),

                        TextInput::make('id_card_name')
                            ->label('Nama di KTP')
                            ->maxLength(255),

                        Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->options([
                                'Male' => 'Laki-laki',
                                'Female' => 'Perempuan',
                            ]),

                        DatePicker::make('birthdate')
                            ->label('Tanggal Lahir')
                            ->displayFormat('d/m/Y'),

                        Select::make('ethnic_id')
                            ->label('Suku')
                            ->relationship('ethnic', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('birthplace_id')
                            ->label('Tempat Lahir')
                            ->relationship('birthplace', 'name')
                            ->searchable()
                            ->preload(),

                        Select::make('blood_type')
                            ->label('Golongan Darah')
                            ->options([
                                'A' => 'A',
                                'B' => 'B',
                                'AB' => 'AB',
                                'O' => 'O',
                            ]),

                        TextInput::make('interest')
                            ->label('Minat')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Kontak')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('phone_number')
                            ->label('Nomor HP')
                            ->tel()
                            ->maxLength(255),

                        TextInput::make('telephone_number')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Lokasi')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('city_id')
                            ->label('Kota')
                            ->relationship('city', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('district')
                            ->label('Kecamatan')
                            ->maxLength(255),

                        Textarea::make('address')
                            ->label('Alamat')
                            ->rows(3)
                            ->columnSpanFull(),

                        Select::make('sector_id')
                            ->label('Sektor')
                            ->relationship('sector', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('type')
                            ->label('Tipe')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Data Akademik')
                    ->columnSpanFull()
                    ->schema([
                Select::make('congregation_academic_faculty_major_id')
                    ->label('Jurusan Akademik')
                    ->relationship(
                        'congregationAcademicFacultyMajor',
                        'id',
                        fn ($query) => $query->with('academicFacultyMajor')
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->academicFacultyMajor?->name ?? "ID: {$record->id}")
                    ->searchable()
                    ->preload(),
                    ]),

                Section::make('Data Kematian')
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('deceased_date')
                            ->label('Tanggal Meninggal')
                            ->displayFormat('d/m/Y'),

                        Select::make('deceased_place_id')
                            ->label('Tempat Meninggal')
                            ->relationship('deceasedPlace', 'name')
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
