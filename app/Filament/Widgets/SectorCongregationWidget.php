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
                        '#94a3b8',
                        '#a1a1aa',
                        '#9ca3af',
                        '#a3a3a3',
                        '#a8a29e',
                        '#a1a1aa',
                        '#94a3b8',
                        '#9ca3af',
                        '#a3a3a3',
                        '#a8a29e',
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
