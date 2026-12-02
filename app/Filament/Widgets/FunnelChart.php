<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Services\Analytics;
use Filament\Widgets\ChartWidget;

class FunnelChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Embudo: vistas → carrito → checkout → pedidos';

    protected function getData(): array
    {
        $counts = Analytic::query()
            ->whereIn('key', array_keys(Analytics::FUNNEL))
            ->selectRaw('key, count(*) as total')
            ->groupBy('key')
            ->pluck('total', 'key');

        return [
            'datasets' => [
                [
                    'label' => 'Eventos',
                    'data' => collect(Analytics::FUNNEL)->map(fn ($label, $key) => (int) ($counts[$key] ?? 0))->values()->all(),
                    'backgroundColor' => ['#94a3b8', '#38bdf8', '#fbbf24', '#34d399'],
                ],
            ],
            'labels' => array_values(Analytics::FUNNEL),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
