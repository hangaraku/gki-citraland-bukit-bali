<?php

namespace App\Filament\Widgets;

use App\Models\Congregation;
use App\Models\Sector;
use App\Models\WorshipAttendance;
use App\Models\WorshipSession;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalCongregation = Congregation::count();
        $activeCongregation = Congregation::where('member_status', true)->count();
        $totalSectors = Sector::count();

        $lastWeekStart = Carbon::now()->subWeek()->startOfWeek(Carbon::SUNDAY);
        $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek(Carbon::SATURDAY);

        $lastWeekSessions = WorshipSession::whereBetween('date', [$lastWeekStart, $lastWeekEnd])->pluck('id');
        $lastWeekAttendance = WorshipAttendance::whereIn('worship_session_id', $lastWeekSessions)
            ->distinct('congregation_id')
            ->count('congregation_id');

        return [
            Stat::make('Total Jemaat', $totalCongregation)
                ->description('Seluruh data jemaat terdaftar')
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make('Jemaat Aktif', $activeCongregation)
                ->description('Status keanggotaan aktif')
                ->icon('heroicon-o-user-group')
                ->color('success'),
            Stat::make('Total Sektor', $totalSectors)
                ->description('Jumlah sektor wilayah')
                ->icon('heroicon-o-map')
                ->color('info'),
            Stat::make('Kehadiran Minggu Lalu', $lastWeekAttendance)
                ->description($lastWeekStart->translatedFormat('d M').' - '.$lastWeekEnd->translatedFormat('d M Y'))
                ->icon('heroicon-o-calendar')
                ->color('warning'),
        ];
    }
}
