<?php

namespace App\Filament\Resources\CommissionActivities\Tables;

use App\Models\CommissionActivity;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CommissionActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('commissionBoard.commission.name')
                    ->label('Komisi')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => CommissionActivity::TYPES[$state] ?? '-')
                    ->color(fn (?string $state): string => match ($state) {
                        'rapat' => 'primary',
                        'gladi_kotor' => 'warning',
                        'gladi_bersih' => 'success',
                        'sosialisasi' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('activity_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('next_meeting_date')
                    ->label('Pertemuan Berikutnya')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('attendances_count')
                    ->label('Jumlah Hadir')
                    ->counts('attendances')
                    ->sortable(),

                TextColumn::make('commissionBoard.start_year')
                    ->label('Periode')
                    ->formatStateUsing(fn ($record) => $record->commissionBoard->start_year.'-'.($record->commissionBoard->end_year ?? 'sekarang'))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe Aktivitas')
                    ->options(CommissionActivity::TYPES),

                SelectFilter::make('commission_board_id')
                    ->label('Kepengurusan Komisi')
                    ->relationship('commissionBoard', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->commission->name.' ('.$record->start_year.')')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('activity_date', 'desc');
    }
}
