<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Payments\PaymentResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    public function getTitle(): string
    {
        return 'Data Pembayaran';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('orders')
                ->label('Lihat Pesanan')
                ->icon('heroicon-o-shopping-bag')
                ->url(fn (): string =>
                    OrderResource::getUrl('index'))
                ->color('primary'),
        ];
    }
}