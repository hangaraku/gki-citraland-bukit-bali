<?php

namespace App\Filament\Resources\WorshipServices\RelationManagers;

use App\Filament\Resources\WorshipSessions\WorshipSessionResource;
use App\Models\WorshipSession;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class SessionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sessions';

    protected static ?string $title = 'Sesi Ibadah';

    protected static ?string $relatedResource = WorshipSessionResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('date')
            ->columns([
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('time')
                    ->label('Waktu')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('location')
                    ->label('Lokasi')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'scheduled' => 'info',
                        'ongoing' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'scheduled' => 'Terjadwal',
                        'ongoing' => 'Sedang Berlangsung',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    }),

                TextColumn::make('attendances_count')
                    ->label('Jumlah Hadir')
                    ->counts('attendances')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('generateSessions')
                    ->label('Generate 10 Sesi')
                    ->icon('heroicon-o-calendar')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Generate 10 Sesi Ibadah')
                    ->modalDescription('Akan membuat 10 sesi ibadah ke depan berdasarkan hari dan jam default yang sudah ditentukan.')
                    ->action(function () {
                        $worshipService = $this->getOwnerRecord();

                        if (!$worshipService->day_of_week || !$worshipService->default_time) {
                            Notification::make()
                                ->title('Error')
                                ->body('Harap isi Hari Ibadah dan Jam Ibadah terlebih dahulu.')
                                ->danger()
                                ->send();

                            return;
                        }

                        $dayMap = [
                            'Monday' => Carbon::MONDAY,
                            'Tuesday' => Carbon::TUESDAY,
                            'Wednesday' => Carbon::WEDNESDAY,
                            'Thursday' => Carbon::THURSDAY,
                            'Friday' => Carbon::FRIDAY,
                            'Saturday' => Carbon::SATURDAY,
                            'Sunday' => Carbon::SUNDAY,
                        ];

                        $targetDay = $dayMap[$worshipService->day_of_week];
                        $time = Carbon::parse($worshipService->default_time)->format('H:i');

                        // Find next occurrence of the day
                        $nextDate = Carbon::now();
                        while ($nextDate->dayOfWeek !== $targetDay) {
                            $nextDate->addDay();
                        }

                        // If today is the target day but time has passed, go to next week
                        if ($nextDate->isToday() && Carbon::now()->format('H:i') >= $time) {
                            $nextDate->addWeek();
                        }

                        $created = 0;
                        for ($i = 0; $i < 10; $i++) {
                            // Check if session already exists for this date
                            $exists = WorshipSession::where('worship_service_id', $worshipService->id)
                                ->where('date', $nextDate->format('Y-m-d'))
                                ->exists();

                            if (!$exists) {
                                WorshipSession::create([
                                    'worship_service_id' => $worshipService->id,
                                    'date' => $nextDate->format('Y-m-d'),
                                    'time' => $time,
                                    'status' => 'scheduled',
                                ]);
                                $created++;
                            }

                            $nextDate->addWeek();
                        }

                        Notification::make()
                            ->title('Berhasil')
                            ->body("{$created} sesi ibadah berhasil dibuat.")
                            ->success()
                            ->send();

                        $this->dispatch('$refresh');
                    }),
                CreateAction::make(),
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date', 'desc');
    }
}
