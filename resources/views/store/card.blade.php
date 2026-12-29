<article class="catalog-product-card">

    {{-- FOTO PRODUK --}}
    <div class="catalog-product-image">

        <a href="{{ route('store.show', $product) }}">

            @if($product->photo)

                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->photo) }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                >

            @else

                <div class="catalog-image-placeholder">

                    <span>Foto belum tersedia</span>

                </div>

            @endif

        </a>

        {{-- STATUS STOK --}}
        @if($product->stock <= 0)

            <span class="catalog-stock-badge">

                Stok Habis

            </span>

        @endif

    </div>

    {{-- INFORMASI PRODUK --}}
    <div class="catalog-product-content">

        <p class="catalog-product-category">

            {{ $product->category?->name ?? 'Bawang Goreng' }}

        </p>

        <a href="{{ route('store.show', $product) }}"
           class="catalog-product-name">

            {{ $product->name }}

        </a>

        <div class="catalog-product-bottom">

            <div>

                {{-- HARGA --}}
                <p class="catalog-product-price">

                    Rp{{ number_format($product->price, 0, ',', '.') }}

                </p>

                {{-- JUMLAH STOK --}}
                @if($product->stock > 0)

                    <p class="catalog-stock-available">

                        Tersedia {{ $product->stock }} pcs

                    </p>

                @else

                    <p class="catalog-stock-empty">

                        Stok sedang kosong

                    </p>

                @endif

            </div>

            {{-- TOMBOL KERANJANG --}}
            <form action="{{ route('store.add', $product) }}"
                  method="POST">

                @csrf

                <input type="hidden"
                       name="quantity"
                       value="1">

                <button
                    type="submit"
                    class="catalog-add-button"
                    title="Tambah ke keranjang"
                    aria-label="Tambah ke keranjang"
                    @disabled($product->stock <= 0)
                >

                    +

                </button>

            </form>

        </div>

    </div>

</article>