<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Pelanggan')
                ->icon('heroicon-o-user')
                ->schema([
                    TextInput::make('customer_name')
                        ->label('Nama Pelanggan')
                        ->required()
                        ->maxLength(150),

                    TextInput::make('phone')
                        ->label('Nomor WhatsApp')
                        ->tel()
                        ->required()
                        ->maxLength(21),

                    Textarea::make('address')
                        ->label('Alamat Pelanggan')
                        ->required()
                        ->maxLength(1000)
                        ->rows(3)
                        ->columnSpanFull(),

                    Textarea::make('notes')
                        ->label('Catatan Pesanan')
                        ->maxLength(1000)
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Ringkasan Transaksi')
                ->description(
                    'Total dan status dikelola melalui checkout dan proses verifikasi.'
                )
                ->icon('heroicon-o-receipt-percent')
                ->schema([
                    TextInput::make('order_number')
                        ->label('Nomor Pesanan')
                        ->disabled()
                        ->dehydrated(false),

                    Select::make('shipping_method')
                        ->label('Metode Pengiriman')
                        ->options(OrderResource::SHIPPING)
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('shipping_cost')
                        ->label('Ongkos Kirim')
                        ->prefix('Rp')
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('total_price')
                        ->label('Total Harga')
                        ->prefix('Rp')
                        ->disabled()
                        ->dehydrated(false),

                    Select::make('status')
                        ->label('Status Pesanan')
                        ->options(OrderResource::STATUSES)
                        ->disabled()
                        ->dehydrated(false),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}