<?php

namespace App\Filament\Widgets;

use App\Models\Orders;
use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected ?string $heading = 'Sales Chart';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $monthLabels = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];

        $salesByMonth = Orders::query()
            ->selectRaw('MONTH(created_at) as month, COALESCE(SUM(total_price), 0) as total_sales')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total_sales', 'month');

        $salesData = collect($monthLabels)
            ->mapWithKeys(fn (string $label, int $month) => [
                $label => (float) ($salesByMonth[$month] ?? 0),
            ])
            ->all();

        return [
            'datasets' => [
                [
                    'label' => 'Sales',
                    'data' => array_values($salesData),
                ],
            ],
            'labels' => array_keys($salesData),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
