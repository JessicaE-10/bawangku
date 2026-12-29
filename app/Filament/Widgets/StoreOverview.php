<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $verifiedAmount = Payment::query()
            ->where('status', 'verified')
            ->sum('amount');

        $lowStock = Product::query()
            ->where('status', 'active')
            ->where('stock', '<', 5)
            ->count();

        return [

            // PRODUK AKTIF
            Stat::make(
                'Produk Aktif',
                Product::where('status', 'active')->count()
            )
                ->description(
                    $lowStock . ' stok menipis atau habis'
                )
                ->descriptionIcon('heroicon-o-cube')
                ->color($lowStock > 0 ? 'warning' : 'primary'),

            // TOTAL KATEGORI
            Stat::make(
                'Total Kategori',
                Category::count()
            )
                ->description('Kelompok produk')
                ->descriptionIcon('heroicon-o-tag')
                ->color('primary'),

            // TOTAL PESANAN
            Stat::make(
                'Total Pesanan',
                Order::count()
            )
                ->description('Semua status pesanan')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('info'),

            // PESANAN MENUNGGU
            Stat::make(
                'Pesanan Menunggu',
                Order::where('status', 'pending')->count()
            )
                ->description('Memerlukan tindak lanjut')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),

            // PEMBAYARAN MENUNGGU VERIFIKASI
            Stat::make(
                'Menunggu Verifikasi',
                Payment::where('status', 'pending')->count()
            )
                ->description('Bukti pembayaran masuk')
                ->descriptionIcon('heroicon-o-credit-card')
                ->color('danger'),

            // TOTAL PEMBAYARAN TERVERIFIKASI
            Stat::make(
                'Pembayaran Terverifikasi',
                'Rp ' . number_format(
                    (float) $verifiedAmount,
                    0,
                    ',',
                    '.'
                )
            )
                ->description('Total diterima termasuk ongkir')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),

        ];
    }
}