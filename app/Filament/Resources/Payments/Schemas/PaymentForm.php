<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Filament\Resources\Payments\PaymentResource;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Pembayaran')
                ->icon('heroicon-o-credit-card')
                ->description(
                    'Data berasal dari unggahan bukti pelanggan.'
                )
                ->schema([
                    Select::make('order_id')
                        ->label('Nomor Pesanan')
                        ->relationship('order', 'order_number')
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('payment_method')
                        ->label('Metode Pembayaran')
                        ->disabled()
                        ->dehydrated(false),

                    TextInput::make('amount')
                        ->label('Nominal Pembayaran')
                        ->prefix('Rp')
                        ->disabled()
                        ->dehydrated(false),

                    DateTimePicker::make('paid_at')
                        ->label('Waktu Unggah Bukti')
                        ->disabled()
                        ->dehydrated(false),

                    Select::make('status')
                        ->label('Status Pembayaran')
                        ->options(PaymentResource::STATUSES)
                        ->disabled()
                        ->dehydrated(false),

                    Textarea::make('rejection_reason')
                        ->label('Alasan Penolakan')
                        ->disabled()
                        ->dehydrated(false)
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}