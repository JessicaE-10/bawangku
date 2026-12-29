<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\OrderWorkflow;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Validation\ValidationException;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Nomor Pesanan')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->description(fn (Order $record): string =>
                        (string) $record->phone)
                    ->wrap(),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('total_price')
                    ->label('Total Tagihan')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->sortable()
                    ->description(fn (Order $record): ?string =>
                        $record->shipping_confirmed_at
                            ? null
                            : 'Total sementara'),

                TextColumn::make('shipping_method')
                    ->label('Pengiriman')
                    ->formatStateUsing(fn ($state) =>
                        OrderResource::SHIPPING[$state] ?? $state)
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                        OrderResource::STATUSES[$state] ?? $state)
                    ->color(fn ($state): string =>
                        OrderResource::statusColor($state)),

                TextColumn::make('payment.status')
                    ->label('Pembayaran')
                    ->badge()
                    ->placeholder('Belum diunggah')
                    ->formatStateUsing(fn ($state) =>
                        OrderResource::PAYMENTS[$state] ?? $state)
                    ->color(fn ($state): string =>
                        OrderResource::paymentColor($state)),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesanan')
                    ->options(OrderResource::STATUSES),

                SelectFilter::make('shipping_method')
                    ->label('Metode Pengiriman')
                    ->options(OrderResource::SHIPPING),
            ])

            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->color('gray'),

                EditAction::make()
                    ->label('Edit')
                    ->color('primary')
                    ->visible(fn (Order $record): bool =>
                        OrderResource::canEdit($record)),

                Action::make('quote')
                    ->label('Ongkir')
                    ->icon('heroicon-o-truck')
                    ->color('primary')
                    ->visible(fn (Order $record): bool =>
                        OrderResource::canManageOrder($record)
                        && $record->status === 'pending'
                        && $record->shipping_method === 'courier'
                        && (!$record->payment
                            || $record->payment->status === 'rejected'))
                    ->fillForm(fn (Order $record): array => [
                        'shipping_cost' => $record->shipping_cost,
                    ])
                    ->schema([
                        TextInput::make('shipping_cost')
                            ->label('Ongkos Kirim')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100000000)
                            ->prefix('Rp')
                            ->required(),
                    ])
                    ->action(function (
                        Order $record,
                        array $data,
                        Action $action
                    ): void {
                        abort_unless(
                            OrderResource::canManageOrder($record),
                            403
                        );

                        try {
                            app(OrderWorkflow::class)->quote(
                                $record,
                                (int) $data['shipping_cost']
                            );
                        } catch (ValidationException $e) {
                            Notification::make()
                                ->title('Ongkir tidak dapat diperbarui')
                                ->body($e->validator->errors()->first())
                                ->danger()
                                ->send();

                            $action->halt();
                            return;
                        }

                        Notification::make()
                            ->title('Ongkos kirim dikonfirmasi')
                            ->success()
                            ->send();
                    }),

                Action::make('advanceStatus')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn (Order $record): bool =>
                        OrderResource::canManageOrder($record)
                        && $record->payment?->status === 'verified'
                        && in_array(
                            $record->status,
                            ['processing', 'shipped'],
                            true
                        ))
                    ->schema([
                        Select::make('status')
                            ->label('Status Berikutnya')
                            ->options(fn (Order $record): array =>
                                $record->status === 'shipped'
                                || $record->shipping_method === 'pickup'
                                    ? ['completed' => 'Selesai']
                                    : ['shipped' => 'Dikirim'])
                            ->required(),
                    ])
                    ->action(function (
                        Order $record,
                        array $data,
                        Action $action
                    ): void {
                        abort_unless(
                            OrderResource::canManageOrder($record),
                            403
                        );

                        static::changeStatus(
                            $record,
                            $data['status'],
                            $action
                        );
                    }),

                Action::make('cancelOrder')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Order $record): bool =>
                        OrderResource::canManageOrder($record)
                        && $record->status === 'pending'
                        && (!$record->payment
                            || $record->payment->status === 'rejected')
                        && $record->orderDetails()->exists())
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan pesanan?')
                    ->modalDescription(
                        'Hanya batalkan pesanan checkout yang stok produknya sudah dikurangi. Stok akan dikembalikan.'
                    )
                    ->action(function (
                        Order $record,
                        Action $action
                    ): void {
                        abort_unless(
                            OrderResource::canManageOrder($record),
                            403
                        );

                        static::changeStatus(
                            $record,
                            'cancelled',
                            $action
                        );
                    }),
            ])

            ->defaultSort('id', 'desc')
            ->striped()
            ->paginated([10, 25, 50])
            ->emptyStateHeading('Belum ada pesanan')
            ->emptyStateDescription(
                'Pesanan yang masuk melalui checkout akan ditampilkan di sini.'
            )
            ->emptyStateIcon('heroicon-o-shopping-bag');
    }

    private static function changeStatus(
        Order $record,
        string $status,
        Action $action
    ): void {
        try {
            app(OrderWorkflow::class)->changeStatus(
                $record,
                $status
            );
        } catch (ValidationException $e) {
            Notification::make()
                ->title('Status tidak dapat diperbarui')
                ->body($e->validator->errors()->first())
                ->danger()
                ->send();

            $action->halt();
            return;
        }

        Notification::make()
            ->title('Status pesanan berhasil diperbarui')
            ->success()
            ->send();
    }
}