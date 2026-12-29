<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Pesanan')
                ->icon('heroicon-o-shopping-bag')
                ->schema([
                    TextEntry::make('order_number')
                        ->label('Nomor Pesanan')
                        ->weight('bold')
                        ->copyable()
                        ->color('primary'),

                    TextEntry::make('created_at')
                        ->label('Tanggal Pesanan')
                        ->dateTime('d M Y, H:i'),

                    TextEntry::make('status')
                        ->label('Status Pesanan')
                        ->badge()
                        ->formatStateUsing(fn ($state) =>
                            OrderResource::STATUSES[$state] ?? $state)
                        ->color(fn ($state): string =>
                            OrderResource::statusColor($state)),

                    TextEntry::make('payment.status')
                        ->label('Status Pembayaran')
                        ->placeholder('Belum diunggah')
                        ->badge()
                        ->formatStateUsing(fn ($state) =>
                            OrderResource::PAYMENTS[$state] ?? $state)
                        ->color(fn ($state): string =>
                            OrderResource::paymentColor($state)),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Informasi Pelanggan')
                ->icon('heroicon-o-user')
                ->schema([
                    TextEntry::make('customer_name')
                        ->label('Nama Pelanggan'),

                    TextEntry::make('phone')
                        ->label('Nomor WhatsApp')
                        ->copyable(),

                    TextEntry::make('address')
                        ->label('Alamat Pengiriman')
                        ->columnSpanFull(),

                    TextEntry::make('notes')
                        ->label('Catatan')
                        ->placeholder('Tidak ada catatan')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Produk yang Dipesan')
                ->icon('heroicon-o-cube')
                ->schema([
                    RepeatableEntry::make('orderDetails')
                        ->label('Rincian Produk')
                        ->schema([
                            TextEntry::make('product.name')
                                ->label('Produk')
                                ->placeholder('Produk tidak tersedia'),

                            TextEntry::make('quantity')
                                ->label('Jumlah'),

                            TextEntry::make('unit_price')
                                ->label('Harga Satuan')
                                ->money('IDR', locale: 'id'),

                            TextEntry::make('subtotal')
                                ->label('Subtotal')
                                ->money('IDR', locale: 'id'),
                        ])
                        ->columns(4)
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Section::make('Pengiriman dan Total Tagihan')
                ->icon('heroicon-o-truck')
                ->schema([
                    TextEntry::make('shipping_method')
                        ->label('Metode Pengiriman')
                        ->formatStateUsing(fn ($state) =>
                            OrderResource::SHIPPING[$state] ?? $state),

                    TextEntry::make('shipping_confirmed_at')
                        ->label('Konfirmasi Ongkir')
                        ->dateTime('d M Y, H:i')
                        ->placeholder('Belum dikonfirmasi'),

                    TextEntry::make('products_subtotal')
                        ->label('Total Produk')
                        ->state(fn (Order $record) =>
                            $record->orderDetails()->sum('subtotal'))
                        ->money('IDR', locale: 'id'),

                    TextEntry::make('shipping_cost')
                        ->label('Ongkos Kirim')
                        ->money('IDR', locale: 'id'),

                    TextEntry::make('total_price')
                        ->label('Total Tagihan (sementara jika ongkir belum dikonfirmasi)')
                        ->money('IDR', locale: 'id')
                        ->weight('bold')
                        ->color('primary')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}