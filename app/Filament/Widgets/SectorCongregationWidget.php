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
                        '#7c9885', // sage green
                        '#9b8e7d', // taupe
                        '#8b9eb0', // dusty blue
                        '#a08d8e', // dusty rose
                        '#8c9a84', // moss green
                        '#9e8f8f', // mauve
                        '#7e94a3', // steel blue
                        '#9a8b78', // warm gray
                        '#859a8c', // seafoam
                        '#a3937d', // sand
                    ],
                    'borderWidth' => 0,
                    'borderRadius' => 4,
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
