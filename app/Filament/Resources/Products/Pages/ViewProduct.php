<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProduct extends ViewRecord
{
    protected static string $resource = ProductResource::class;

    public function getTitle(): string
    {
        return 'Detail Produk';
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->label('Edit Produk')
                ->icon('heroicon-o-pencil-square')
                ->color('primary'),
        ];
    }
}   