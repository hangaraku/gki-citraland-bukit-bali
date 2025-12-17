<?php

namespace App\Filament\Pages;

use App\Models\Congregation;
use App\Models\WorshipAttendance;
use App\Models\WorshipSession;
use Carbon\Carbon;
use Filament\Pages\Page;
use BackedEnum;

class StatistikJemaat extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected string $view = 'filament.pages.statistik-jemaat';

    protected static ?string $navigationLabel = 'Statistik Jemaat';

    protected static ?string $title = 'Statistik Jemaat';

    protected static ?int $navigationSort = 10;

    public function getHeading(): string
    {
        return 'Statistik Jemaat';
    }

    public function getSubheading(): ?string
    {
        return 'Analisis ketidakhadiran jemaat dalam ibadah';
    }

    

    public function getContinuousAbsenceCongregations()
    {
        $startDate = Carbon::today()->subWeeks(4)->startOfWeek(Carbon::SUNDAY);
        $endDate = Carbon::today()->endOfDay();

        $sessionIds = WorshipSession::whereBetween('date', [$startDate, $endDate])
            ->pluck('id');

        if ($sessionIds->isEmpty()) {
            return collect([]);
        }

        $congregationsWithAttendance = WorshipAttendance::whereIn('worship_session_id', $sessionIds)
            ->distinct()
            ->pluck('congregation_id');

        return Congregation::query()
            ->whereNotIn('id', $congregationsWithAttendance)
            ->where(function ($query) {
                $query->whereNotNull('id_card_name')
                    ->orWhereNotNull('birth_certificate_name');
            })
            ->with(['city', 'sector'])
            ->get()
            ->map(function ($congregation) use ($startDate) {
                $congregation->weeks_absent = $this->calculateWeeksAbsent($congregation, $startDate);
                return $congregation;
            })
            ->sortByDesc('weeks_absent');
    }

    public function getPotentialAbsenceCongregations()
    {
        $minWeeks = 2;
        $maxWeeks = 3;
        $startDate = Carbon::today()->subWeeks($maxWeeks)->startOfWeek(Carbon::SUNDAY);
        $endDate = Carbon::today()->endOfDay();

        $sessionIds = WorshipSession::whereBetween('date', [$startDate, $endDate])
            ->pluck('id');

        if ($sessionIds->isEmpty()) {
            return collect([]);
        }

        $recentStartDate = Carbon::today()->subWeeks($minWeeks)->startOfWeek(Carbon::SUNDAY);
        $recentSessionIds = WorshipSession::whereBetween('date', [$recentStartDate, $endDate])
            ->pluck('id');

        $congregationsWithRecentAttendance = WorshipAttendance::whereIn('worship_session_id', $recentSessionIds)
            ->distinct()
            ->pluck('congregation_id');

        $earlierStartDate = Carbon::today()->subWeeks($maxWeeks)->startOfWeek(Carbon::SUNDAY);
        $earlierEndDate = Carbon::today()->subWeeks($minWeeks)->startOfWeek(Carbon::SUNDAY)->subDay();
        $earlierSessionIds = WorshipSession::whereBetween('date', [$earlierStartDate, $earlierEndDate])
            ->pluck('id');

        $congregationsWithEarlierAttendance = WorshipAttendance::whereIn('worship_session_id', $earlierSessionIds)
            ->distinct()
            ->pluck('congregation_id');

        return Congregation::query()
            ->whereNotIn('id', $congregationsWithRecentAttendance)
            ->whereIn('id', $congregationsWithEarlierAttendance)
            ->where(function ($query) {
                $query->whereNotNull('id_card_name')
                    ->orWhereNotNull('birth_certificate_name');
            })
            ->with(['city', 'sector'])
            ->get()
            ->map(function ($congregation) use ($recentStartDate) {
                $congregation->weeks_absent = $this->calculateWeeksAbsent($congregation, $recentStartDate);
                return $congregation;
            })
            ->sortByDesc('weeks_absent');
    }

    private function calculateWeeksAbsent(Congregation $congregation, Carbon $startDate): int
    {
        $endDate = Carbon::today()->endOfDay();

        $sessionIds = WorshipSession::whereBetween('date', [$startDate, $endDate])
            ->pluck('id');

        if ($sessionIds->isEmpty()) {
            return 0;
        }

        $sessionsByWeek = WorshipSession::whereIn('id', $sessionIds)
            ->get()
            ->groupBy(function ($session) {
                return $session->date->format('Y-W');
            });

        $weeksAbsent = 0;
        foreach ($sessionsByWeek as $week => $sessions) {
            $weekSessionIds = $sessions->pluck('id');
            $hasAttendance = WorshipAttendance::where('congregation_id', $congregation->id)
                ->whereIn('worship_session_id', $weekSessionIds)
                ->exists();

            if (!$hasAttendance) {
                $weeksAbsent++;
            }
        }

        return $weeksAbsent;
    }
}
