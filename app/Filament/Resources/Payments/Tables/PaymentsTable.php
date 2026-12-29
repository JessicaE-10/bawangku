<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Payment;
use App\Services\OrderWorkflow;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order.order_number')
                    ->label('Nomor Pesanan')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable(),

                TextColumn::make('order.customer_name')
                    ->label('Pelanggan')
                    ->searchable(),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('proof_image')
                    ->label('Bukti Transfer')
                    ->formatStateUsing(fn ($state): string =>
                        basename((string) $state))
                    ->limit(24)
                    ->placeholder('Belum diunggah'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                        PaymentResource::STATUSES[$state] ?? $state)
                    ->color(fn ($state): string =>
                        PaymentResource::statusColor($state)),

                TextColumn::make('paid_at')
                    ->label('Waktu Unggah')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('rejection_reason')
                    ->label('Alasan Penolakan')
                    ->wrap()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pembayaran')
                    ->options(PaymentResource::STATUSES),
            ])

            ->recordActions([
                ViewAction::make()
                    ->label('Detail')
                    ->color('gray'),

                static::downloadProofAction(),

                Action::make('verifyPayment')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Payment $record): bool =>
                        static::canReview($record)
                        && static::hasPrivateProof($record))
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi pembayaran?')
                    ->modalDescription(
                        'Pastikan dana benar-benar masuk ke rekening usaha dan nominal sesuai tagihan sebelum verifikasi.'
                    )
                    ->action(function (
                        Payment $record,
                        Action $action
                    ): void {
                        abort_unless(
                            static::canReview($record),
                            403
                        );

                        abort_unless(
                            static::hasPrivateProof($record),
                            404
                        );

                        static::review(
                            $record,
                            true,
                            null,
                            $action
                        );
                    }),

                Action::make('rejectPayment')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Payment $record): bool =>
                        static::canReview($record))
                    ->schema([
                        Textarea::make('reason')
                            ->label('Alasan Penolakan')
                            ->placeholder(
                                'Contoh: nominal transfer belum sesuai'
                            )
                            ->required()
                            ->maxLength(500)
                            ->rows(3),
                    ])
                    ->action(function (
                        Payment $record,
                        array $data,
                        Action $action
                    ): void {
                        abort_unless(
                            static::canReview($record),
                            403
                        );

                        static::review(
                            $record,
                            false,
                            $data['reason'],
                            $action
                        );
                    }),
            ])

            ->defaultSort('id', 'desc')
            ->striped()
            ->paginated([10, 25, 50])
            ->emptyStateHeading('Belum ada pembayaran')
            ->emptyStateDescription(
                'Bukti transfer yang diunggah pelanggan akan muncul di sini.'
            )
            ->emptyStateIcon('heroicon-o-credit-card');
    }

    public static function hasPrivateProof(
        Payment $record
    ): bool {
        $path = (string) $record->proof_image;

        return preg_match(
            '~^bawangku-proofs/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp)$~i',
            $path
        ) === 1 && Storage::disk('local')->exists($path);
    }

    public static function downloadProofAction(): Action
    {
        return Action::make('downloadProof')
            ->label('Unduh Bukti')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('primary')
            ->visible(fn (Payment $record): bool =>
                PaymentResource::canView($record)
                && static::hasPrivateProof($record))
            ->action(function (Payment $record) {
                abort_unless(
                    PaymentResource::canView($record),
                    403
                );

                abort_unless(
                    static::hasPrivateProof($record),
                    404
                );

                return Storage::disk('local')->download(
                    $record->proof_image
                );
            });
    }

    private static function canReview(Payment $record): bool
    {
        return PaymentResource::canManagePayment($record)
            && $record->status === 'pending'
            && filled($record->proof_image)
            && $record->order?->status === 'pending'
            && filled($record->order?->shipping_confirmed_at);
    }

    private static function review(
        Payment $record,
        bool $approved,
        ?string $reason,
        Action $action
    ): void {
        try {
            app(OrderWorkflow::class)->verify(
                $record,
                $approved,
                $reason
            );
        } catch (ValidationException $e) {
            Notification::make()
                ->title('Pembayaran tidak dapat diproses')
                ->body($e->validator->errors()->first())
                ->danger()
                ->send();

            $action->halt();
            return;
        }

        Notification::make()
            ->title($approved
                ? 'Pembayaran berhasil diverifikasi'
                : 'Pembayaran ditolak; pelanggan dapat unggah ulang')
            ->success()
            ->send();
    }
}