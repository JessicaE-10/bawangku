@extends('store.layout')

@section('title', 'Tentang Kami | Bawang Goreng Bu Enny')

@section('content')

<section class="shell section">

    <div class="detail-grid about-grid">

        <figure class="about-photo">

            @if(file_exists(public_path('images/bawang.png')))

                <img src="{{ asset('images/bawang.png') }}"
                     alt="Bawang Goreng Bu Enny">

            @else

                <div class="image-placeholder hero-placeholder">

                    <strong>Bawang Goreng Bu Enny</strong>

                </div>

            @endif

        </figure>

        <div class="detail-copy">

            <p class="eyebrow">Tentang Kami</p>

            <h1>

                {{ $profile['name'] ?? 'Bawang Goreng Bu Enny' }}

            </h1>

            <p class="multiline">

                {{ $profile['description'] ?? '' }}

            </p>

            @if(filled($profile['address'] ?? null))

                <p>

                    <strong>Alamat</strong>

                    <br>

                    {{ $profile['address'] }}

                </p>

            @endif

            @if(filled($profile['hours'] ?? null))

                <p>

                    <strong>Jam Operasional</strong>

                    <br>

                    {{ $profile['hours'] }}

                </p>

            @endif

            <div class="button-row">

                <a href="{{ route('store.catalog') }}"
                   class="button button-primary">

                    Lihat Produk

                </a>

                <a href="{{ route('store.contact') }}"
                   class="button button-outline">

                    Hubungi Kami

                </a>

            </div>

        </div>

    </div>

</section>

@endsection