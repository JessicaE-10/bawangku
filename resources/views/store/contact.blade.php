@extends('store.layout')

@section('title', 'Kontak | Bawang Goreng Bu Enny')

@section('content')

<section class="shell section">

    <header class="section-header">

        <p class="eyebrow">Kontak Kami</p>

        <h1>Hubungi Bu Enny</h1>

        <p>
            Tanyakan informasi produk, pemesanan,
            maupun pengiriman melalui kontak dibawah ini.
        </p>

    </header>

    <div class="contact-grid">

        {{-- INFORMASI USAHA --}}
        <div class="panel form-stack">

            <h2>Informasi Usaha</h2>

            <div>

                <h3>Alamat</h3>

                <p class="multiline">

                    {{ $profile['address'] ?: 'Mansion Blok B, Jl. Villa Krista No.14, Gedawang, Kec. Banyumanik, Kota Semarang, Jawa Tengah.' }}

                </p>

            </div>

            <div>

                <h3>Jam Operasional</h3>

                <p>

                    {{ $profile['hours'] ?: 'Senin - Sabtu : 07.00-17.00 WIB' }}

                </p>

            </div>

        </div>

        {{-- WHATSAPP --}}
        <div class="panel contact-action form-stack">

            <h2>WhatsApp</h2>

            @php
                $phone = preg_replace(
                    '/[^0-9]/',
                    '',
                    $profile['phone'] ?? ''
                );
            @endphp

            @if($phone)

                <p>+{{ $phone }}</p>

                <a class="button button-green"
                   href="https://wa.me/{{ $phone }}"
                   target="_blank"
                   rel="noopener noreferrer">

                    Chat via WhatsApp ↗

                </a>

            @else

                <p>
                    087731056442
                </p>

            @endif

            <a class="text-link"
               href="{{ route('store.catalog') }}">

                Kembali ke Katalog →

            </a>

        </div>

    </div>

</section>

@endsection