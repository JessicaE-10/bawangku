<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading =
        'Grafik Pembayaran Terverifikasi';

    protected ?string $maxHeight = '280px';

    protected int|string|array $columnSpan = 1;

    protected ?string $pollingInterval = '30s';

    public ?string $filter = '7';

    public function getDescription(): ?string
    {
        return 'Berdasarkan tanggal unggah bukti (termasuk ongkir).';
    }

    protected function getFilters(): ?array
    {
        return [
            '7' => '7 hari terakhir',
            '30' => '30 hari terakhir',
        ];
    }

    protected function getData(): array
    {
        $days = $this->filter === '30' ? 30 : 7;

        $end = now()->endOfDay();

        $start = $end->copy()
            ->subDays($days - 1)
            ->startOfDay();

        $totals = Payment::query()
            ->where('status', 'verified')
            ->whereBetween('paid_at', [$start, $end])
            ->selectRaw(
                'DATE(paid_at) as payment_date, SUM(amount) as total'
            )
            ->groupByRaw('DATE(paid_at)')
            ->pluck('total', 'payment_date');

        $labels = [];
        $values = [];

        for ($i = 0; $i < $days; $i++) {

            $date = $start->copy()->addDays($i);

            $labels[] = $date->format('d/m');

            $values[] = (float) (
                $totals[$date->toDateString()] ?? 0
            );
        }

        return [

            'datasets' => [
                [
                    'label' => 'Nominal pembayaran (Rp)',
                    'data' => $values,
                    'backgroundColor' => '#E9AA32',
                    'borderRadius' => 6,
                    'maxBarThickness' => 40,
                ],
            ],

            'labels' => $labels,

        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [

            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],

            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],

        ];
    }
}