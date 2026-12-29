@extends('store.layout')

@section('title', 'Beranda | Bawang Goreng Bu Enny')

@section('content')

    {{-- BANNER UTAMA --}}
    <section class="shell hero">

        <div class="hero-copy">

            <p class="eyebrow">
                Bawang Goreng Bu Enny
            </p>

            <h1>
                Taburan Renyah,
                <em>Rasa yang Istimewa.</em>
            </h1>

            <p class="hero-description">

                {{ $profile['description'] ?? 'Nikmati bawang goreng pilihan dengan cita rasa gurih dan tekstur renyah, cocok menjadi pelengkap berbagai hidangan favorit keluarga.' }}

            </p>

            <div class="button-row">

                <a class="button button-primary"
                   href="{{ route('store.catalog') }}">

                    Jelajahi Produk →

                </a>

                <a class="button button-outline"
                   href="{{ route('store.about') }}">

                    Tentang Kami

                </a>

            </div>

            <a class="quiet-link"
               href="{{ route('store.contact') }}">

                Ada pertanyaan? Hubungi kami.

            </a>

        </div>

        {{-- GAMBAR BANNER --}}
        <figure class="hero-visual">

            @if(file_exists(public_path('images/bawang1.png')))

                <img src="{{ asset('images/bawang1.png') }}"
                     alt="Bawang Goreng Bu Enny"
                     fetchpriority="high">

            @elseif($featured->first()?->photo)

                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($featured->first()->photo) }}"
                     alt="{{ $featured->first()->name }}">

            @else

                <div class="image-placeholder hero-placeholder">

                    <strong>Bawang Goreng Bu Enny</strong>

                    <small>Renyah · Gurih · Harum</small>

                </div>

            @endif

        </figure>

    </section>

    {{-- INFORMASI BELANJA --}}
    <section class="shopping-info">

        <div class="shell info-grid">

            <div>

                <strong>Pilihan Produk</strong>

                <span>Pilih ukuran sesuai kebutuhan.</span>

            </div>

            <div>

                <strong>Pesan Tanpa Akun</strong>

                <span>Belanja lebih praktis.</span>

            </div>

            <div>

                <strong>Pembayaran Transfer</strong>

                <span>Konfirmasi pembayaran oleh admin.</span>

            </div>

        </div>

    </section>

    {{-- PRODUK PILIHAN --}}
    <section class="shell section">

        <div class="heading-row">

            <div>

                <p class="eyebrow">Katalog</p>

                <h2>Produk Pilihan</h2>

            </div>

            <a class="text-link"
               href="{{ route('store.catalog') }}">

                Lihat Semua Produk →

            </a>

        </div>

        <div class="product-grid">

            @forelse($featured as $product)

                @include('store.card', ['product' => $product])

            @empty

                <div class="empty-state full-span">

                    <h3>Produk Belum Tersedia</h3>

                    <p>
                        Produk akan ditampilkan setelah
                        ditambahkan melalui panel admin.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- TENTANG USAHA --}}
    <section class="shell section story-section">

        <div class="story-panel">

            <div>

                <p class="eyebrow">Tentang Kami</p>

                <h2>Teman Setiap Hidangan.</h2>

                <p>{{ $profile['description'] ?? '' }}</p>

            </div>

            <a class="button button-primary"
               href="{{ route('store.about') }}">

                Kenali Bu Enny →

            </a>

        </div>

    </section>

@endsection