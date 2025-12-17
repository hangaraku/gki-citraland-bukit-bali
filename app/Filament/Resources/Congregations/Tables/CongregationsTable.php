<?php

namespace App\Filament\Resources\Congregations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CongregationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_card_name')
                    ->label('Nama di KTP')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('birth_certificate_name')
                    ->label('Nama di Akta Kelahiran')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('gender')
                    ->label('Jenis Kelamin')
                    ->formatStateUsing(fn (?string $state): string => $state === 'Male' ? 'Laki-laki' : ($state === 'Female' ? 'Perempuan' : '-'))
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Male' => 'info',
                        'Female' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('birthdate')
                    ->label('Tanggal Lahir')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('phone_number')
                    ->label('Nomor HP')
                    ->searchable()
                    ->icon('heroicon-o-phone')
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('city.name')
                    ->label('Kota')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('sector.name')
                    ->label('Sektor')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->address)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
