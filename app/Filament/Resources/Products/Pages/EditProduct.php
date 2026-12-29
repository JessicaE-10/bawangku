<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    public function getTitle(): string
    {
        return 'Edit Produk';
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()
                ->label('Lihat Detail')
                ->color('gray'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['stock']);

        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Produk berhasil diperbarui.';
    }

    protected function getRedirectUrl(): string
    {
        return ProductResource::getUrl('index');
    }
}