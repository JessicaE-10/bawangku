@extends('store.layout')

@section('title', 'Detail Pesanan | Bawang Goreng Bu Enny')

@section('content')

@php

    $status = [
        'pending' => 'Menunggu Proses',
        'processing' => 'Sedang Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ][$order->status] ?? $order->status;

@endphp

<section class="shell section">

    <header class="section-header">

        <p class="eyebrow">Detail Pesanan</p>

        <h1 class="order-number">

            {{ $order->order_number }}

        </h1>

        <p>

            Status Pesanan:

            <span class="status-pill">

                {{ $status }}

            </span>

        </p>

    </header>

    <div class="checkout-grid">

        <div class="form-stack">

            {{-- PRODUK DIPESAN --}}
            <div class="panel">

                <h2>Produk Dipesan</h2>

                @foreach($order->orderDetails as $line)

                    <div class="line">

                        <span>

                            {{ $line->product?->name ?? 'Produk' }}
                            × {{ $line->quantity }}

                        </span>

                        <strong>

                            Rp {{ number_format($line->subtotal, 2, ',', '.') }}

                        </strong>

                    </div>

                @endforeach

                <div class="line">

                    <span>Ongkos Kirim</span>

                    <strong>

                        @if($order->shipping_confirmed_at)

                            Rp {{ number_format($order->shipping_cost, 2, ',', '.') }}

                        @else

                            Menunggu Konfirmasi

                        @endif

                    </strong>

                </div>

                <div class="total-line">

                    <span>

                        {{ $order->shipping_confirmed_at
                            ? 'Total Akhir'
                            : 'Total Sementara'
                        }}

                    </span>

                    <strong>

                        Rp {{ number_format($order->total_price, 2, ',', '.') }}

                    </strong>

                </div>

            </div>

            {{-- INFORMASI PEMESAN --}}
            <div class="panel form-stack">

                <h2>Informasi Pemesan</h2>

                <div>

                    <h3>Nama Pelanggan</h3>

                    <p>{{ $order->customer_name }}</p>

                </div>

                <div>

                    <h3>Metode Pengiriman</h3>

                    <p>

                        {{ $order->shipping_method === 'pickup'
                            ? 'Ambil di Tempat'
                            : 'Kurir / Ekspedisi'
                        }}

                    </p>

                </div>

                @if($order->shipping_method !== 'pickup')

                    <div>

                        <h3>Alamat</h3>

                        <p class="multiline">

                            {{ $order->address }}

                        </p>

                    </div>

                @endif

                <p class="muted">

                    Simpan tautan halaman ini dan buka menggunakan
                    browser yang sama dengan sesi pemesananmu.

                </p>

            </div>

        </div>

        {{-- PEMBAYARAN --}}
        <aside class="panel summary form-stack">

            <h2>Pembayaran</h2>

            @if($order->status === 'cancelled')

                <div class="notice error">

                    Pesanan telah dibatalkan.

                </div>

            @elseif(!$order->shipping_confirmed_at)

                <div class="notice">

                    Menunggu konfirmasi ongkos kirim.

                </div>

                <p>

                    Jangan transfer sebelum admin menetapkan
                    total akhir pesanan.

                </p>

            @elseif($order->payment?->status === 'verified')

                <div class="notice success">

                    Pembayaran Terverifikasi.

                </div>

                <p>

                    Terima kasih! Silakan pantau status pesananmu.

                </p>

            @elseif($order->payment?->status === 'pending')

                <div class="notice">

                    Bukti pembayaran diterima.
                    Menunggu verifikasi admin.

                </div>

            @elseif($order->status === 'pending')

                @if($order->payment?->status === 'rejected')

                    <div class="notice error">

                        Bukti pembayaran ditolak:

                        {{ $order->payment->rejection_reason
                            ?: 'Silakan unggah ulang bukti transfer.'
                        }}

                    </div>

                @endif

                @if(
                    filled($profile['bank'] ?? null) &&
                    filled($profile['account_name'] ?? null) &&
                    filled($profile['account_number'] ?? null)
                )

                    <div class="bank-details">

                        <span>{{ $profile['bank'] }}</span>

                        <strong>

                            {{ $profile['account_number'] }}

                        </strong>

                        <span>

                            a.n. {{ $profile['account_name'] }}

                        </span>

                    </div>

                    <p>

                        Transfer sesuai total akhir,
                        kemudian unggah bukti pembayaran.

                    </p>

                    <form method="POST"
                          enctype="multipart/form-data"
                          class="form-stack"
                          action="{{ route('store.proof', $order) }}">

                        @csrf

                        <label>

                            Bukti Pembayaran

                            <input type="file"
                                   name="proof_image"
                                   accept="image/jpeg,image/png,image/webp"
                                   required>

                            <small class="muted">

                                JPG, PNG atau WebP.
                                Maksimal 4 MB.

                            </small>

                        </label>

                        <button type="submit"
                                class="button button-primary full">

                            Kirim Bukti Pembayaran

                        </button>

                    </form>

                @else

                    <p>

                        Informasi rekening belum diatur.
                        Silakan hubungi admin.

                    </p>

                @endif

            @else

                <p>

                    Hubungi admin untuk informasi
                    pembayaran pesanan ini.

                </p>

            @endif

            <a href="{{ route('store.receipt', $order) }}"
               class="button button-outline full">

                Perbarui Status

            </a>

            <a href="{{ route('store.contact') }}"
               class="text-link">

                Hubungi Kami →

            </a>

        </aside>

    </div>

</section>

@endsection 