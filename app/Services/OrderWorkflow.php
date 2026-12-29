<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class OrderWorkflow
{
    // KONFIRMASI ONGKOS KIRIM
    public function quote(Order $order, int $fee): void
    {
        DB::transaction(function () use ($order, $fee) {

            $fresh = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            $payment = $fresh->payment()->first();

            if (
                $fresh->status !== 'pending'
                || $fresh->shipping_method !== 'courier'
                || $fee < 0
                || $fee > 100000000
                || ($payment && $payment->status !== 'rejected')
            ) {
                $this->reject('Ongkos kirim tidak dapat diubah.');
            }

            $details = $fresh->orderDetails()->get();

            if ($details->isEmpty()) {
                $this->reject('Pesanan belum memiliki detail produk.');
            }

            $subtotal = $details->sum(
                fn ($detail): int =>
                    $this->toCents($detail->subtotal)
            );

            $total = $subtotal + ($fee * 100);

            $fresh->forceFill([
                'shipping_cost' => $fee,
                'total_price' => $this->fromCents($total),
                'shipping_confirmed_at' => now(),
            ])->save();

        });
    }

    // UBAH STATUS ATAU BATALKAN PESANAN
    public function changeStatus(
        Order $order,
        string $next
    ): void {
        DB::transaction(function () use ($order, $next) {

            $fresh = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            $payment = $fresh->payment()->first();

            if ($next === 'cancelled') {

                if (
                    $fresh->status !== 'pending'
                    || ($payment && $payment->status !== 'rejected')
                ) {
                    $this->reject(
                        'Pesanan tidak dapat dibatalkan pada status ini.'
                    );
                }

                $details = $fresh->orderDetails()->get();

                if ($details->isEmpty()) {
                    $this->reject(
                        'Pesanan belum memiliki detail produk.'
                    );
                }

                // Mencegah pembatalan ganda.
                $changed = Order::query()
                    ->whereKey($fresh->id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'cancelled',
                    ]);

                if (!$changed) {
                    $this->reject('Status pesanan telah berubah.');
                }

                // MENGEMBALIKAN STOK PRODUK
                // Khusus pesanan checkout yang sudah mengurangi stok.

                foreach ($details as $detail) {

                    if ((int) $detail->quantity < 1) {
                        $this->reject('Jumlah produk tidak valid.');
                    }

                    $restored = Product::query()
                        ->whereKey($detail->product_id)
                        ->increment(
                            'stock',
                            (int) $detail->quantity
                        );

                    if (!$restored) {
                        $this->reject(
                            'Stok produk gagal dikembalikan.'
                        );
                    }
                }

                return;
            }

            // MENENTUKAN STATUS BERIKUTNYA
            $allowed = match ($fresh->status) {

                'processing' =>
                    $fresh->shipping_method === 'pickup'
                        ? ['completed']
                        : ['shipped'],

                'shipped' => ['completed'],

                default => [],
            };

            if (
                !in_array($next, $allowed, true)
                || $payment?->status !== 'verified'
            ) {
                $this->reject(
                    'Perubahan status tidak sesuai alur pesanan.'
                );
            }

            $changed = Order::query()
                ->whereKey($fresh->id)
                ->where('status', $fresh->status)
                ->update([
                    'status' => $next,
                ]);

            if (!$changed) {
                $this->reject('Status pesanan telah berubah.');
            }

        });
    }

    // VERIFIKASI ATAU TOLAK PEMBAYARAN
    public function verify(
        Payment $payment,
        bool $approved,
        ?string $reason = null
    ): void {

        DB::transaction(function () use (
            $payment,
            $approved,
            $reason
        ) {

            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($payment->order_id);

            $fresh = Payment::query()
                ->where('order_id', $order->id)
                ->lockForUpdate()
                ->findOrFail($payment->id);

            // VALIDASI PEMBAYARAN
            if (
                $order->status !== 'pending'
                || !$order->shipping_confirmed_at
                || $fresh->status !== 'pending'
                || !$fresh->proof_image
            ) {
                $this->reject(
                    'Pembayaran tidak dapat diproses.'
                );
            }

            if ($approved) {

                if (
                    $this->toCents($fresh->amount)
                    !== $this->toCents($order->total_price)
                ) {
                    $this->reject(
                        'Nominal pembayaran tidak sesuai total tagihan.'
                    );
                }

                $path = (string) $fresh->proof_image;

                // PASTIKAN FILE BUKTI TERSEDIA
                if (
                    !preg_match(
                        '~^bawangku-proofs/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp)$~i',
                        $path
                    )
                    || !Storage::disk('local')->exists($path)
                ) {
                    $this->reject(
                        'Bukti pembayaran tidak tersedia.'
                    );
                }

            } elseif (!trim((string) $reason)) {

                $this->reject(
                    'Alasan penolakan wajib diisi.'
                );
            }

            // UPDATE STATUS PEMBAYARAN
            $changed = Payment::query()
                ->whereKey($fresh->id)
                ->where('status', 'pending')
                ->update([

                    'status' => $approved
                        ? 'verified'
                        : 'rejected',

                    'rejection_reason' => $approved
                        ? null
                        : trim((string) $reason),

                ]);

            if (!$changed) {
                $this->reject(
                    'Status pembayaran telah berubah.'
                );
            }

            // UPDATE STATUS PESANAN JIKA PEMBAYARAN DISETUJUI
            if ($approved) {

                $changed = Order::query()
                    ->whereKey($order->id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'processing',
                    ]);

                if (!$changed) {
                    $this->reject(
                        'Status pesanan telah berubah.'
                    );
                }
            }

        });
    }

    // KONVERSI NOMINAL KE SATUAN 1/100 RUPIAH
    private function toCents(string $amount): int
    {
        if (
            !preg_match(
                '/^\d+(?:\.\d{1,2})?$/',
                $amount
            )
        ) {
            $this->reject('Nominal transaksi tidak valid.');
        }

        [$whole, $fraction] = array_pad(
            explode('.', $amount, 2),
            2,
            ''
        );

        return ((int) $whole * 100)
            + (int) str_pad($fraction, 2, '0');
    }

    // KONVERSI KEMBALI KE FORMAT DECIMAL
    private function fromCents(int $amount): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($amount, 100),
            $amount % 100
        );
    }

    // MENANGANI KESALAHAN TRANSAKSI
    private function reject(string $message): never
    {
        throw ValidationException::withMessages([
            'status' => $message,
        ]);
    }
}