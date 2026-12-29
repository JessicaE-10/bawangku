<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return OrderResource::canViewAny();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Pesanan Terbaru')

            ->query(
                OrderResource::getEloquentQuery()
                    ->with('payment')
            )

            ->columns([

                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable(),

                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('total_price')
                    ->label('Total Tagihan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status Pesanan')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state) =>
                            OrderResource::STATUSES[$state]
                            ?? $state
                    )
                    ->color(
                        fn ($state): string =>
                            OrderResource::statusColor($state)
                    ),

                TextColumn::make('payment.status')
                    ->label('Pembayaran')
                    ->badge()
                    ->placeholder('Belum ada bukti')
                    ->formatStateUsing(
                        fn ($state) =>
                            PaymentResource::STATUSES[$state]
                            ?? $state
                    )
                    ->color(
                        fn ($state): string =>
                            PaymentResource::statusColor($state)
                    ),

            ])

            ->recordActions([

                Action::make('viewOrder')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->visible(
                        fn (Order $record): bool =>
                            OrderResource::canView($record)
                    )
                    ->url(
                        fn (Order $record): string =>
                            OrderResource::getUrl('view', [
                                'record' => $record,
                            ])
                    ),

            ])

            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('Belum ada pesanan')
            ->emptyStateDescription(
                'Pesanan pelanggan akan ditampilkan di sini.'
            )
            ->emptyStateIcon('heroicon-o-shopping-bag');
    }
}