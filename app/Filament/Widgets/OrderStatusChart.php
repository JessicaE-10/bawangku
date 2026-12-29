<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading =
        'Distribusi Status Pesanan';

    protected ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = 1;

    protected ?string $pollingInterval = '30s';

    public function getDescription(): ?string
    {
        return 'Seluruh pesanan berdasarkan status saat ini.';
    }

    protected function getData(): array
    {
        $statuses = OrderResource::STATUSES;

        $counts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [

            'labels' => array_values($statuses),

            'datasets' => [
                [
                    'data' => array_map(
                        fn (string $status): int =>
                            (int) ($counts[$status] ?? 0),
                        array_keys($statuses)
                    ),

                    'backgroundColor' => [
                        '#D89427',
                        '#527D8D',
                        '#E9AA32',
                        '#52865A',
                        '#BA456C',
                    ],

                    'borderColor' => '#FFFFFF',
                    'borderWidth' => 2,
                ],
            ],

        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '66%',

            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}