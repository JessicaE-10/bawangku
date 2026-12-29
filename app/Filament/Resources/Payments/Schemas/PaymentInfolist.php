<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Resources\Payments\Tables\PaymentsTable;
use App\Models\Payment;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Transaksi')
                ->icon('heroicon-o-receipt-percent')
                ->schema([
                    TextEntry::make('order.order_number')
                        ->label('Nomor Pesanan')
                        ->weight('bold')
                        ->color('primary')
                        ->copyable(),

                    TextEntry::make('order.customer_name')
                        ->label('Nama Pelanggan'),

                    TextEntry::make('order.total_price')
                        ->label('Total Tagihan')
                        ->money('IDR', locale: 'id'),

                    TextEntry::make('amount')
                        ->label('Nominal Pembayaran yang Diajukan')
                        ->money('IDR', locale: 'id')
                        ->weight('bold')
                        ->color('primary'),

                    TextEntry::make('payment_method')
                        ->label('Metode Pembayaran'),

                    TextEntry::make('paid_at')
                        ->label('Waktu Unggah Bukti')
                        ->dateTime('d M Y, H:i')
                        ->placeholder('Belum diunggah'),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Bukti dan Status Pembayaran')
                ->icon('heroicon-o-shield-check')
                ->schema([
                    TextEntry::make('proof_image')
                        ->label('Nama Berkas Bukti')
                        ->formatStateUsing(fn ($state): string =>
                            basename((string) $state))
                        ->placeholder('Belum diunggah'),

                    TextEntry::make('proof_availability')
                        ->label('Ketersediaan Bukti Privat')
                        ->state(fn (Payment $record): string =>
                            PaymentsTable::hasPrivateProof($record)
                                ? 'Tersedia'
                                : 'Tidak tersedia')
                        ->badge()
                        ->color(fn ($state): string =>
                            $state === 'Tersedia'
                                ? 'success'
                                : 'gray'),

                    TextEntry::make('status')
                        ->label('Status Pembayaran')
                        ->badge()
                        ->formatStateUsing(fn ($state) =>
                            PaymentResource::STATUSES[$state] ?? $state)
                        ->color(fn ($state): string =>
                            PaymentResource::statusColor($state)),

                    TextEntry::make('rejection_reason')
                        ->label('Alasan Penolakan')
                        ->placeholder('—')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}