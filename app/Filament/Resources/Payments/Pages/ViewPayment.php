<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Resources\Payments\Tables\PaymentsTable;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewPayment extends ViewRecord
{
    protected static string $resource = PaymentResource::class;

    public function getTitle(): string
    {
        return 'Detail Pembayaran';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali ke Pembayaran')
                ->icon('heroicon-o-arrow-left')
                ->url(fn (): string =>
                    PaymentResource::getUrl('index'))
                ->color('gray'),

            PaymentsTable::downloadProofAction()
                ->record(fn () => $this->getRecord()),
        ];
    }
}