<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return 'Data Pesanan';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('store')
                ->label('Lihat Toko')
                ->icon('heroicon-o-shopping-bag')
                ->url(fn (): string => route('store.catalog'))
                ->color('primary')
                ->openUrlInNewTab(),
        ];
    }
}