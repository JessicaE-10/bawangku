<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string
    {
        return 'Edit Informasi Pesanan';
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()
                ->label('Lihat Detail')
                ->color('gray'),
        ];
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        return DB::transaction(function () use ($record, $data): Model {
            $fresh = Order::query()
                ->lockForUpdate()
                ->findOrFail($record->getKey());

            abort_unless(OrderResource::canEdit($fresh), 403);

            $fresh->fill(Arr::only($data, [
                'customer_name',
                'phone',
                'address',
                'notes',
            ]))->save();

            return $fresh;
        });
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Informasi pesanan berhasil diperbarui.';
    }

    protected function getRedirectUrl(): string
    {
        return OrderResource::getUrl('view', [
            'record' => $this->getRecord(),
        ]);
    }
}