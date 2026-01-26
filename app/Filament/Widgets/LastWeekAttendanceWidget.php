<?php

namespace App\Filament\Widgets;

use App\Models\WorshipSession;
use Carbon\Carbon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LastWeekAttendanceWidget extends BaseWidget
{
    protected static ?string $heading = 'Kehadiran Ibadah Minggu Lalu';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $lastWeekStart = Carbon::now()->subWeek()->startOfWeek(Carbon::SUNDAY);
        $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek(Carbon::SATURDAY);

        return $table
            ->query(
                WorshipSession::query()
                    ->whereBetween('date', [$lastWeekStart, $lastWeekEnd])
                    ->withCount('attendances')
                    ->with('worshipService')
                    ->orderBy('date')
                    ->orderBy('time')
            )
            ->columns([
                TextColumn::make('worshipService.name')
                    ->label('Kebaktian')
                    ->sortable(),
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('time')
                    ->label('Waktu')
                    ->time('H:i'),
                TextColumn::make('attendances_count')
                    ->label('Jumlah Hadir')
                    ->alignCenter()
                    ->badge()
                    ->color('success'),
            ])
            ->paginated(false);
    }
}
