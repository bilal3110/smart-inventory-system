<?php

namespace App\Filament\Widgets;

use App\Models\Orders;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        $currentMonthStart = now()->startOfMonth();
        $lastMonthStart = now()->subMonthNoOverflow()->startOfMonth();
        $lastMonthEnd = now()->subMonthNoOverflow()->endOfMonth();

        $revenueThisMonth = Orders::query()
            ->where('created_at', '>=', $currentMonthStart)
            ->sum('total_price');

        $ordersThisMonth = Orders::query()
            ->where('created_at', '>=', $currentMonthStart)
            ->count();

        $ordersLastMonth = Orders::query()
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->count();

        $profitThisMonth = Orders::query()
            ->where('created_at', '>=', $currentMonthStart)
            ->sum('profit');

        $ordersChange = $ordersLastMonth > 0
            ? round((($ordersThisMonth - $ordersLastMonth) / $ordersLastMonth) * 100, 1)
            : null;

        $pendingOrders = Orders::query()
            ->where('status', 'pending')
            ->count();

        return [
            Stat::make('Revenue', 'PKR ' . number_format((float) $revenueThisMonth, 2))
                ->description('This month')
                ->color('success'),
                
            Stat::make('Profit', 'PKR ' . number_format((float) $profitThisMonth, 2))
                ->description('This month')
                ->color('warning'),

            Stat::make('Total Orders', $ordersThisMonth)
                ->description(
                    $ordersChange === null
                        ? 'No orders last month'
                        : (($ordersChange >= 0 ? '+' : '') . $ordersChange . '% compared to last month')
                )
                ->color('primary'),

            Stat::make('Pending Orders', $pendingOrders)
                ->description('All Pending Orders')
                ->color('primary'),
        ];
    }
}
