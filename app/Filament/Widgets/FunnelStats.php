<?php

namespace App\Filament\Widgets;

use App\Models\Analytic;
use App\Services\Analytics;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FunnelStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Embudo de compra';

    protected int|array|null $columns = 5;

    protected function getStats(): array
    {
        $counts = Analytic::query()
            ->whereIn('key', array_keys(Analytics::FUNNEL))
            ->selectRaw('key, count(*) as total')
            ->groupBy('key')
            ->pluck('total', 'key');

        $views = (int) ($counts[Analytics::PRODUCT_VIEWED] ?? 0);
        $carts = (int) ($counts[Analytics::CART_ADDED] ?? 0);
        $checkouts = (int) ($counts[Analytics::CHECKOUT_STARTED] ?? 0);
        $orders = (int) ($counts[Analytics::ORDER_PLACED] ?? 0);

        $rate = fn (int $part, int $whole) => $whole > 0 ? number_format($part / $whole * 100, 1, ',', '.').'%' : '0%';

        return [
            Stat::make('Productos vistos', $views)->color('gray'),
            Stat::make('Añadidos al carrito', $carts)->description($rate($carts, $views).' de las vistas')->color('info'),
            Stat::make('Checkout iniciado', $checkouts)->description($rate($checkouts, $carts).' de los carritos')->color('warning'),
            Stat::make('Pedidos realizados', $orders)->description($rate($orders, $checkouts).' de los checkouts')->color('success'),
            Stat::make('Conversión global', $rate($orders, $views))->description('pedidos / productos vistos')->color('primary'),
        ];
    }
}
