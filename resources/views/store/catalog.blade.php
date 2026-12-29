@extends('store.layout')

@section('title', 'Katalog Produk | Bawang Goreng Bu Enny')

@section('content')

<section class="shell section">

    <header class="section-header">

        <p class="eyebrow">Belanja</p>

        <h1>Katalog Produk</h1>

        <p>
            Temukan bawang goreng dalam ukuran dan
            harga yang sesuai dengan kebutuhanmu.
        </p>

    </header>

    {{-- FILTER PRODUK --}}
    <form method="GET"
          action="{{ route('store.catalog') }}"
          class="panel filters">

        <label>

            Cari Produk

            <input type="search"
                   name="q"
                   maxlength="100"
                   value="{{ request('q') }}"
                   placeholder="Cari produk...">

        </label>

        <label>

            Kategori

            <select name="category">

                <option value="">Semua Kategori</option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        @selected(
                            (string) request('category') ===
                            (string) $category->id
                        )>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </label>

        <label>

            Harga

            <select name="price">

                <option value="">Semua Harga</option>

                <option value="low"
                    @selected(request('price') === 'low')>

                    Di bawah Rp30.000

                </option>

                <option value="mid"
                    @selected(request('price') === 'mid')>

                    Rp30.000 - Rp50.000

                </option>

                <option value="high"
                    @selected(request('price') === 'high')>

                    Di atas Rp50.000

                </option>

            </select>

        </label>

        <label>

            Urutkan

            <select name="sort">

                <option value="new"
                    @selected(request('sort', 'new') === 'new')>

                    Terbaru

                </option>

                <option value="asc"
                    @selected(request('sort') === 'asc')>

                    Harga Terendah

                </option>

                <option value="desc"
                    @selected(request('sort') === 'desc')>

                    Harga Tertinggi

                </option>

            </select>

        </label>

        <div class="button-row filter-actions">

            <button type="submit"
                    class="button button-primary">

                Terapkan

            </button>

            <a class="text-link"
               href="{{ route('store.catalog') }}">

                Reset

            </a>

        </div>

    </form>

    <p class="result-count">

        {{ $products->total() }} produk ditemukan

    </p>

    {{-- DAFTAR PRODUK --}}
        <div class="catalog-product-grid">

            @forelse($products as $product)

                @include('store.card', ['product' => $product])

            @empty

                <div class="empty-state full-span"
                    style="grid-column: 1 / -1;">

                    <h3>Produk Tidak Ditemukan</h3>

                    <p>
                        Coba kata pencarian atau kategori lainnya.
                    </p>

                    <a href="{{ route('store.catalog') }}"
                    class="button button-outline">

                        Lihat Semua Produk

                    </a>

                </div>

            @endforelse

        </div>

    {{-- PAGINATION --}}
    @if($products->hasPages())

        <div class="pagination">

            @if($products->previousPageUrl())

                <a class="button button-outline small"
                   href="{{ $products->previousPageUrl() }}">

                    ← Sebelumnya

                </a>

            @endif

            <span>

                Halaman {{ $products->currentPage() }}
                / {{ $products->lastPage() }}

            </span>

            @if($products->nextPageUrl())

                <a class="button button-outline small"
                   href="{{ $products->nextPageUrl() }}">

                    Berikutnya →

                </a>

            @endif

        </div>

    @endif

</section>

@endsection 