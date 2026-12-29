@extends('store.layout')

@section('title', 'Keranjang | Bawang Goreng Bu Enny')

@section('content')

<section class="shell section">

    <header class="section-header">

        <p class="eyebrow">Belanja</p>

        <h1>Keranjang Belanja</h1>

        <p>
            Periksa kembali produk dan jumlah yang
            ingin kamu pesan.
        </p>

    </header>

    @if(!$rows)

        <div class="empty-state">

            <h3>Keranjang Masih Kosong</h3>

            <p>
                Pilih produk dari katalog untuk memulai belanja.
            </p>

            <a href="{{ route('store.catalog') }}"
               class="button button-primary">

                Jelajahi Katalog →

            </a>

        </div>

    @else

        <div class="checkout-grid">

            <div class="panel">

                @foreach($rows as $row)

                    @php($item = $row['product'])

                    <article class="cart-item">

                        {{-- FOTO PRODUK --}}
                        <a class="mini-photo"
                           href="{{ route('store.show', $item) }}">

                            @if($item->photo)

                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo) }}"
                                     alt="{{ $item->name }}">

                            @else

                                <div class="image-placeholder">
                                    BE
                                </div>

                            @endif

                        </a>

                        {{-- INFORMASI PRODUK --}}
                        <div>

                            <h3>{{ $item->name }}</h3>

                            <p class="muted">

                                Rp {{ number_format($item->price, 2, ',', '.') }}
                                / pcs

                            </p>

                            @unless($row['valid'])

                                <p class="stock-no">

                                    Jumlah melebihi stok tersedia
                                    ({{ $item->stock }}).

                                </p>

                            @endunless

                            <div class="cart-controls">

                                {{-- UBAH JUMLAH --}}
                                @if($item->stock > 0)

                                    <form method="POST"
                                          class="quantity-row"
                                          action="{{ route('store.update', $item) }}">

                                        @csrf
                                        @method('PATCH')

                                        <label>

                                            Jumlah

                                            <input type="number"
                                                   name="quantity"
                                                   min="1"
                                                   max="{{ min(999, $item->stock) }}"
                                                   value="{{ min($row['quantity'], $item->stock) }}"
                                                   required>

                                        </label>

                                        <button type="submit"
                                                class="button button-outline small">

                                            Ubah

                                        </button>

                                    </form>

                                @endif

                                {{-- HAPUS PRODUK --}}
                                <form method="POST"
                                      action="{{ route('store.remove', $item) }}">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="button button-text">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                        {{-- SUBTOTAL --}}
                        <strong class="item-subtotal">

                            Rp {{ number_format($row['subtotal'], 2, ',', '.') }}

                        </strong>

                    </article>

                @endforeach

            </div>

            {{-- RINGKASAN BELANJA --}}
            <aside class="panel summary">

                <h2>Ringkasan Belanja</h2>

                <div class="line">

                    <span>Total Produk</span>

                    <strong>

                        Rp {{ number_format($total, 2, ',', '.') }}

                    </strong>

                </div>

                <p class="muted">

                    Ongkos kirim dikonfirmasi oleh admin apabila
                    menggunakan pengiriman kurir.

                </p>

                @if(in_array(false, array_column($rows, 'valid'), true))

                    <p class="stock-no">

                        Sesuaikan jumlah produk dengan stok.

                    </p>

                    <button class="button button-primary full"
                            disabled>

                        Lanjutkan Checkout

                    </button>

                @else

                    <a class="button button-primary full"
                       href="{{ route('store.checkout') }}">

                        Lanjutkan Checkout →

                    </a>

                @endif

                <a class="text-link summary-link"
                   href="{{ route('store.catalog') }}">

                    ← Lanjut Belanja

                </a>

            </aside>

        </div>

    @endif

</section>

@endsection