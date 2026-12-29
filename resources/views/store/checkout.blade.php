@extends('store.layout')

@section('title', 'Checkout | Bawang Goreng Bu Enny')

@section('content')

<section class="shell section">

    <a class="text-link"
       href="{{ route('store.cart') }}">

        ← Kembali ke Keranjang

    </a>

    <header class="section-header checkout-header">

        <h1>Checkout</h1>

        <p>Isi informasi pemesanan di bawah ini.</p>

    </header>

    <form method="POST"
          action="{{ route('store.place') }}"
          class="checkout-grid"
          id="checkout-form">

        @csrf

        {{-- INFORMASI PELANGGAN --}}
        <div class="panel form-stack">

            <h2>Informasi Pemesan</h2>

            <div class="form-grid">

                <label>

                    Nama Pelanggan

                    <input type="text"
                           name="customer_name"
                           maxlength="150"
                           value="{{ old('customer_name') }}"
                           placeholder="Nama lengkap"
                           required>

                </label>

                <label>

                    Nomor WhatsApp

                    <input type="tel"
                           name="phone"
                           maxlength="20"
                           value="{{ old('phone') }}"
                           placeholder="08xxxxxxxxxx"
                           required>

                </label>

            </div>

            <label>

                Metode Pengiriman

                <select name="shipping_method"
                        id="shipping">

                    <option value="courier"
                        @selected(old('shipping_method', 'courier') === 'courier')>

                        Kurir / Ekspedisi

                    </option>

                    <option value="pickup"
                        @selected(old('shipping_method') === 'pickup')>

                        Ambil di Tempat

                    </option>

                </select>

            </label>

            <label>

                Alamat Lengkap

                <textarea name="address"
                          id="address"
                          rows="4"
                          maxlength="1000"
                          placeholder="Jalan, nomor rumah, kelurahan, kecamatan, kota">{{ old('address') }}</textarea>

                <small class="muted">
                    Wajib diisi untuk pengiriman kurir.
                </small>

            </label>

            <label>

                Catatan Tambahan (Opsional)

                <textarea name="notes"
                          rows="3"
                          maxlength="1000"
                          placeholder="Tambahkan catatan pesanan">{{ old('notes') }}</textarea>

            </label>

        </div>

        {{-- RINGKASAN PESANAN --}}
        <aside class="panel summary">

            <h2>Ringkasan Pesanan</h2>

            @foreach($rows as $row)

                <div class="line">

                    <span>

                        {{ $row['product']->name }}
                        × {{ $row['quantity'] }}

                    </span>

                    <strong>

                        Rp {{ number_format($row['subtotal'], 2, ',', '.') }}

                    </strong>

                </div>

            @endforeach

            <div class="total-line">

                <span>Total Produk</span>

                <strong>

                    Rp {{ number_format($total, 2, ',', '.') }}

                </strong>

            </div>

            <p class="muted">

                Pengambilan di tempat tidak dikenai ongkos kirim.
                Untuk kurir, admin akan mengonfirmasi total
                akhir sebelum pembayaran.

            </p>

            <button type="submit"
                    class="button button-primary full">

                Buat Pesanan →

            </button>

        </aside>

    </form>

</section>

@push('scripts')

<script>

    const shipping = document.getElementById('shipping');
    const address = document.getElementById('address');

    function syncAddress() {

        address.required = shipping.value === 'courier';

    }

    shipping.addEventListener('change', syncAddress);

    syncAddress();

</script>

@endpush

@endsection