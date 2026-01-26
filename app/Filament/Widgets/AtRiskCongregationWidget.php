<?php

namespace App\Filament\Widgets;

use App\Models\Congregation;
use App\Models\WorshipAttendance;
use App\Models\WorshipSession;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class AtRiskCongregationWidget extends BaseWidget
{
    protected static ?string $heading = 'Jemaat Berisiko (Tidak Hadir >4 Minggu)';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $startDate = Carbon::today()->subWeeks(4)->startOfWeek(Carbon::SUNDAY);
        $endDate = Carbon::today()->endOfDay();

        $sessionIds = WorshipSession::whereBetween('date', [$startDate, $endDate])
            ->pluck('id');

        $congregationsWithAttendance = WorshipAttendance::whereIn('worship_session_id', $sessionIds)
            ->distinct()
            ->pluck('congregation_id');

        return $table
            ->query(
                Congregation::query()
                    ->whereNotIn('id', $congregationsWithAttendance)
                    ->where(function (Builder $query) {
                        $query->whereNotNull('id_card_name')
                            ->orWhereNotNull('birth_certificate_name')
                            ->orWhereNotNull('name');
                    })
                    ->with(['sector'])
            )
            ->columns([
                TextColumn::make('display_name')
                    ->label('Nama')
                    ->searchable(['name', 'id_card_name', 'birth_certificate_name'])
                    ->sortable()
                    ->state(fn (Congregation $record): string => $record->name ?? $record->id_card_name ?? $record->birth_certificate_name ?? '-'),
                TextColumn::make('sector.name')
                    ->label('Sektor')
                    ->sortable()
                    ->badge()
                    ->color('gray')
                    ->default('-'),
                TextColumn::make('display_phone')
                    ->label('Telepon')
                    ->state(fn (Congregation $record): string => $record->phone ?? $record->phone_number ?? $record->telephone_number ?? '-')
                    ->copyable()
                    ->icon('heroicon-o-phone'),
            ])
            ->actions([
                Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->url(function (Congregation $record): ?string {
                        $phone = $record->phone ?? $record->phone_number ?? $record->telephone_number;
                        if (! $phone) {
                            return null;
                        }
                        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62'.substr($cleanPhone, 1);
                        }

                        return 'https://wa.me/'.$cleanPhone;
                    })
                    ->openUrlInNewTab()
                    ->visible(fn (Congregation $record): bool => (bool) ($record->phone ?? $record->phone_number ?? $record->telephone_number)),
            ])
            ->defaultSort('display_name')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
