<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return 'Detail Pesanan';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali ke Pesanan')
                ->icon('heroicon-o-arrow-left')
                ->url(fn (): string =>
                    OrderResource::getUrl('index'))
                ->color('gray'),

            EditAction::make()
                ->label('Edit Informasi')
                ->color('primary')
                ->visible(fn (): bool =>
                    OrderResource::canEdit($this->getRecord())),
        ];
    }
}