<?php

namespace App\Filament\Pages;

use App\Models\OrderDetail;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReport extends Page
{
    protected static ?string $navigationLabel = 'Laporan Penjualan';

    protected static ?string $title = 'Laporan Penjualan';

    protected static string|BackedEnum|null $navigationIcon =
        'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.pages.sales-report';

    public string $period = '30';

    private function dates(): array
    {
        $end = now()->endOfDay();

        $start = match ($this->period) {
            '7' => $end->copy()->subDays(6)->startOfDay(),
            'month' => $end->copy()->startOfMonth(),
            default => $end->copy()->subDays(29)->startOfDay(),
        };

        return [$start, $end];
    }

    private function paymentQuery(): Builder
    {
        return Payment::query()
            ->where('status', 'verified')
            ->whereBetween('paid_at', $this->dates());
    }

    public function report(): array
    {
        [$start, $end] = $this->dates();

        $payments = $this->paymentQuery();

        $lines = OrderDetail::query()->whereIn(
            'order_id',
            (clone $payments)->select('order_id'),
        );

        $top = (clone $lines)
            ->selectRaw('product_id, SUM(quantity) as units')
            ->groupBy('product_id')
            ->orderByDesc('units')
            ->orderBy('product_id')
            ->with('product')
            ->first();

        return [
            'start' => $start->format('d/m/Y'),

            'end' => $end->format('d/m/Y'),

            'orders' => (clone $payments)
                ->distinct()
                ->count('order_id'),

            'transactions' => (clone $payments)->count(),

            'revenue' => (clone $payments)->sum('amount'),

            'units' => (clone $lines)->sum('quantity'),

            'best' => $top?->product?->name ?? '—',

            'best_units' => $top ? (int) $top->units : 0,

            'rows' => $payments
                ->with('order')
                ->orderByDesc('paid_at')
                ->orderByDesc('id')
                ->limit(100)
                ->get(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Unduh CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn () => $this->downloadCsv()),
        ];
    }

    private function downloadCsv(): StreamedResponse
    {
        [$start, $end] = $this->dates();

        $filename = 'laporan-penjualan-'
            . $start->toDateString() . '-'
            . $end->toDateString() . '.csv';

        return response()->streamDownload(
            function () use ($start, $end) {

                $out = fopen('php://output', 'w');

                fwrite($out, "\xEF\xBB\xBF");

                fputcsv($out, [
                    'Nomor pesanan',
                    'Tanggal unggah bukti',
                    'Nominal (Rp)',
                    'Status pembayaran',
                ], ',', '"', '');

                $payments = Payment::query()
                    ->where('status', 'verified')
                    ->whereBetween('paid_at', [$start, $end])
                    ->with('order');

                foreach ($payments->lazyById(500) as $payment) {

                    $number = (string) $payment->order?->order_number;

                    // Mencegah formula berbahaya pada CSV.
                    if (preg_match(
                        '/^[\x00-\x20]*[=+\-@]|^[\t\r\n]/',
                        $number
                    )) {
                        $number = "'" . $number;
                    }

                    fputcsv($out, [
                        $number,
                        $payment->paid_at?->format('Y-m-d H:i:s'),
                        $payment->amount,
                        'Terverifikasi',
                    ], ',', '"', '');
                }

                fclose($out);

            },
            $filename,
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }
}