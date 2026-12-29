@extends('store.layout')

@section('title', $product->name.' | Bu Enny')

@section('content')

<section class="shell section">

    <a class="text-link"
       href="{{ route('store.catalog') }}">

        ← Kembali ke Katalog

    </a>

    <div class="detail-grid">

        {{-- FOTO PRODUK --}}
        <div class="detail-photo">

            @if($product->photo)

                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->photo) }}"
                     alt="{{ $product->name }}">

            @else

                <div class="image-placeholder">

                    <strong>Bu Enny</strong>

                    <small>Foto produk belum tersedia</small>

                </div>

            @endif

        </div>

        {{-- INFORMASI PRODUK --}}
        <div class="detail-copy">

            <p class="eyebrow">

                {{ $product->category?->name ?? 'Produk' }}

            </p>

            <h1>{{ $product->name }}</h1>

            @if($product->weight_grams)

                <p class="muted">

                    Berat bersih:
                    {{ $product->weight_grams }} gram

                </p>

            @endif

            <strong class="price big-price">

                Rp {{ number_format($product->price, 2, ',', '.') }}

            </strong>

            <p class="multiline">

                {{ $product->description
                    ?: 'Informasi produk akan diperbarui.'
                }}

            </p>

            <p class="{{ $product->stock > 0 ? 'stock-ok' : 'stock-no' }}">

                {{ $product->stock > 0
                    ? 'Stok tersedia: '.$product->stock.' pcs'
                    : 'Stok Habis'
                }}

            </p>

            @if($product->stock > 0)

                <form method="POST"
                      class="quantity-row"
                      action="{{ route('store.add', $product) }}">

                    @csrf

                    <label>

                        Jumlah

                        <input type="number"
                               name="quantity"
                               min="1"
                               max="{{ min(999, $product->stock) }}"
                               value="1"
                               required>

                    </label>

                    <button type="submit"
                            class="button button-primary">

                        Tambah ke Keranjang

                    </button>

                </form>

            @else

                <button class="button button-outline"
                        disabled>

                    Stok Habis

                </button>

            @endif

        </div>

    </div>

</section>

{{-- REKOMENDASI PRODUK --}}
@if($related->isNotEmpty())

    <section class="shell section">

        <div class="heading-row">

            <h2>Produk Lainnya</h2>

        </div>

        <div class="product-grid">

            @foreach($related as $item)

                @include('store.card', ['product' => $item])

            @endforeach

        </div>

    </section>

@endif

@endsection