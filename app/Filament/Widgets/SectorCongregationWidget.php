<?php

namespace App\Filament\Widgets;

use App\Models\Sector;
use Filament\Widgets\ChartWidget;

class SectorCongregationWidget extends ChartWidget
{
    protected ?string $heading = 'Jemaat per Sektor';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $sectors = Sector::withCount('congregations')
            ->orderBy('name')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Jemaat',
                    'data' => $sectors->pluck('congregations_count')->toArray(),
                    'backgroundColor' => [
                        '#0ea5e9',
                        '#22c55e',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#ec4899',
                        '#14b8a6',
                        '#f97316',
                        '#6366f1',
                        '#84cc16',
                    ],
                ],
            ],
            'labels' => $sectors->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
