<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        @yield('title', $profile['name'] ?? 'Bawang Goreng Bu Enny')
    </title>

    <link rel="stylesheet"
          href="{{ asset('css/bawangku.css') }}">
</head>

<body>

    @php
        $storeName = $profile['name'] ?? 'Bawang Goreng Bu Enny';

        $lastOrderId = collect(
            session('bawangku.orders', [])
        )->last();

        $wa = preg_replace(
            '/[^0-9]/',
            '',
            $profile['phone'] ?? ''
        );
    @endphp

    {{-- NAVBAR --}}
    <header class="topbar">

        <div class="shell topbar-inner">

            <a class="brand" href="{{ route('store.home') }}">

                @if(file_exists(public_path('images/logo bawang.png')))

                    <img class="brand-logo"
                         src="{{ asset('images/logo bawang.png') }}"
                         alt="Logo Bu Enny">

                @else

                    <span class="brand-mark">BE</span>

                @endif

                <span class="brand-text">
                    <strong>{{ $storeName }}</strong>
                    <small>Renyah · Gurih · Harum</small>
                </span>

            </a>

            <nav class="main-nav" aria-label="Navigasi utama">

                @foreach([
                    'home' => 'Beranda',
                    'catalog' => 'Katalog',
                    'about' => 'Tentang Kami',
                    'contact' => 'Kontak'
                ] as $key => $label)

                    <a class="{{ request()->routeIs('store.'.$key) ? 'current' : '' }}"
                       href="{{ route('store.'.$key) }}">

                        {{ $label }}

                    </a>

                @endforeach

            </nav>

            <a href="{{ route('store.cart') }}"
               class="button button-outline cart-link">

                Keranjang

                <span class="cart-count">
                    {{ array_sum(session('bawangku.cart', [])) }}
                </span>

            </a>

        </div>

    </header>

    {{-- KONTEN HALAMAN --}}
    <main>

        @if(session('success'))

            <div class="shell flash-area">

                <div class="notice success" role="status">
                    {{ session('success') }}
                </div>

            </div>

        @endif

        @if($errors->any())

            <div class="shell flash-area">

                <div class="notice error" role="alert">

                    <strong>Periksa kembali informasi berikut:</strong>

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif

        @yield('content')

    </main>

    {{-- FOOTER --}}
    <footer class="footer">

        <div class="shell footer-grid">

            <div>

                <a class="footer-brand"
                   href="{{ route('store.home') }}">

                    {{ $storeName }}

                </a>

                <p>{{ $profile['description'] ?? '' }}</p>

            </div>

            <div>

                <h2>Belanja</h2>

                <a href="{{ route('store.catalog') }}">
                    Katalog Produk
                </a>

                <a href="{{ route('store.cart') }}">
                    Keranjang
                </a>

                @if($lastOrderId)

                    <a href="{{ route('store.receipt', $lastOrderId) }}">
                        Pesanan Terakhir
                    </a>

                @endif

            </div>

            <div>

                <h2>Hubungi Kami</h2>

                <p>{{ $profile['address'] ?? '' }}</p>

                <p>{{ $profile['hours'] ?? '' }}</p>

                @if($wa)

                    <a href="https://wa.me/{{ $wa }}"
                       target="_blank"
                       rel="noopener noreferrer">

                        WhatsApp

                    </a>

                @endif

                <a href="{{ route('store.contact') }}">
                    Informasi Kontak
                </a>

            </div>

        </div>

        <div class="shell footer-bottom">

            <small>
                © {{ date('Y') }} {{ $storeName }}
            </small>

            <a href="{{ url('/admin') }}">
                Masuk Admin
            </a>

        </div>

    </footer>

    @stack('scripts')

</body>
</html>