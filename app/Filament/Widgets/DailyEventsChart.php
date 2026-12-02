<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Services\Analytics;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class DailyEventsChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Eventos del embudo por día (últimos 14 días)';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $days = collect(range(13, 0))->map(fn (int $i) => Carbon::today()->subDays($i));

        $rows = Analytic::query()
            ->whereIn('key', array_keys(Analytics::FUNNEL))
            ->where('created_at', '>=', $days->first()->startOfDay())
            ->get(['key', 'created_at'])
            ->groupBy(fn (Analytic $a) => $a->key)
            ->map(fn ($group) => $group->countBy(fn (Analytic $a) => $a->created_at->format('Y-m-d')));

        $colors = [
            Analytics::PRODUCT_VIEWED => '#94a3b8',
            Analytics::CART_ADDED => '#38bdf8',
            Analytics::CHECKOUT_STARTED => '#fbbf24',
            Analytics::ORDER_PLACED => '#34d399',
        ];

        $datasets = [];

        foreach (Analytics::FUNNEL as $key => $label) {
            $datasets[] = [
                'label' => $label,
                'data' => $days->map(fn (Carbon $day) => (int) ($rows[$key][$day->format('Y-m-d')] ?? 0))->all(),
                'borderColor' => $colors[$key],
                'backgroundColor' => $colors[$key],
                'tension' => 0.3,
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $days->map(fn (Carbon $day) => $day->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
