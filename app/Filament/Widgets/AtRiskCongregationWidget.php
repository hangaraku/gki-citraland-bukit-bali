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
                            ->orWhereNotNull('birth_certificate_name');
                    })
                    ->with(['sector'])
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Congregation $record): ?string => $record->id_card_name),
                TextColumn::make('sector.name')
                    ->label('Sektor')
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('phone')
                    ->label('Telepon')
                    ->copyable()
                    ->icon('heroicon-o-phone'),
                TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(30)
                    ->tooltip(fn (Congregation $record): ?string => $record->address),
            ])
            ->actions([
                Action::make('edit')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Congregation $record): string => route('filament.admin.resources.congregations.edit', $record)),
            ])
            ->defaultSort('name')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
