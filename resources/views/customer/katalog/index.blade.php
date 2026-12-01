@extends('customer.layouts.app')

@section('title', 'Katalog Catering - Bliss Bali')

@section('content')

<style>
    .catalog-page {
        background: #FFF9F0;
        min-height: 100vh;
        padding: 65px 6%;
        color: #382D20;
    }

    .catalog-heading {
        text-align: center;
        max-width: 750px;
        margin: 0 auto 45px;
    }

    .catalog-eyebrow {
        color: #AD7926;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .catalog-heading h1 {
        font-size: clamp(30px, 4vw, 43px);
        font-weight: 700;
        margin: 12px 0;
    }

    .catalog-heading p {
        color: #806B50;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        line-height: 1.8;
    }

    .catalog-filter {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 35px;
    }

    .catalog-filter a {
        text-decoration: none;
        color: #795B2C;
        border: 1px solid #D9B779;
        border-radius: 25px;
        padding: 9px 22px;
        font-size: 13px;
        transition: .2s;
    }

    .catalog-filter a.active,
    .catalog-filter a:hover {
        background: #AD7926;
        color: white;
        border-color: #AD7926;
    }

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 27px;
    }

    .catalog-card {
        background: #FFFFFF;
        border: 1px solid #E8D3AF;
        border-radius: 13px;
        overflow: hidden;
        transition: .25s;
    }

    .catalog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(80, 55, 20, .10);
    }

    .catalog-card-image {
        height: 235px;
        background: #F0E0C6;
        overflow: hidden;
    }

    .catalog-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .catalog-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #AD7926;
        font-size: 40px;
    }

    .catalog-card-body {
        padding: 23px;
    }

    .catalog-category {
        display: inline-block;
        padding: 6px 12px;
        background: #FFF0D8;
        color: #986A20;
        border-radius: 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        margin-bottom: 12px;
    }

    .catalog-card-body h2 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .catalog-description {
        font-family: 'Poppins', sans-serif;
        color: #806B50;
        font-size: 13px;
        line-height: 1.8;
        min-height: 47px;
        margin-bottom: 18px;
    }

    .catalog-menu-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .catalog-menu-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 22px;
    }

    .catalog-menu-item {
        background: #F8F2E8;
        color: #70552D;
        border-radius: 5px;
        padding: 6px 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
    }

    .catalog-button {
        display: block;
        width: 100%;
        padding: 12px;
        text-align: center;
        text-decoration: none;
        color: #FFFFFF;
        background: #AD7926;
        border-radius: 6px;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .catalog-button:hover {
        background: #895E1B;
        color: white;
    }

    .catalog-empty {
        grid-column: 1 / -1;
        padding: 65px 20px;
        text-align: center;
        border: 1px dashed #C9A66B;
        border-radius: 12px;
        background: white;
    }

    .catalog-empty h2 {
        font-size: 24px;
    }

    .catalog-empty p {
        color: #806B50;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
    }

    @media (max-width: 992px) {
        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .catalog-page {
            padding: 45px 5%;
        }

        .catalog-grid {
            grid-template-columns: 1fr;
        }

        .catalog-card-image {
            height: 210px;
        }
    }
</style>

<section class="catalog-page">

    <div class="catalog-heading">
        <span class="catalog-eyebrow">BLISS BALI CATERING & EVENT</span>

        <h1>Temukan Paket Catering Kami</h1>

        <p>
            Beragam pilihan paket catering untuk melengkapi
            setiap momen istimewa Anda bersama Bliss Bali.
        </p>
    </div>

    <div class="catalog-grid">

        @forelse ($paketCatering as $paket)

            <article class="catalog-card">

                <div class="catalog-card-image">

                    @if ($paket->kategori && $paket->kategori->foto)
                        <img
                            src="{{ asset('storage/' . $paket->kategori->foto) }}"
                            alt="{{ $paket->nama_paket }}"
                        >
                    @else
                        <div class="catalog-placeholder">
                            ✿
                        </div>
                    @endif

                </div>

                <div class="catalog-card-body">

                    @if ($paket->kategori)
                        <span class="catalog-category">
                            {{ $paket->kategori->nama_kategori }}
                        </span>
                    @endif

                    <h2>{{ $paket->nama_paket }}</h2>

                    <p class="catalog-description">
                        {{ $paket->deskripsi_singkat ?: ($paket->deskripsi ?: 'Pilihan paket catering untuk acara istimewa Anda.') }}
                    </p>

                    <div class="catalog-menu-title">
                        Isi Paket
                    </div>

                    <div class="catalog-menu-list">

                        @forelse ($paket->itemMenu as $menu)
                            <span class="catalog-menu-item">
                                {{ $menu->nama_menu }}
                            </span>
                        @empty
                            <span class="catalog-menu-item">
                                Detail menu belum tersedia
                            </span>
                        @endforelse

                    </div>

                    <a
                        href="{{ route('customer.paket.detail', $paket->id) }}"
                        class="catalog-button"
                    >
                        Lihat Paket
                    </a>

                </div>

            </article>

        @empty

            <div class="catalog-empty">
                <h2>Belum Ada Paket Catering</h2>

                <p>
                    Paket catering akan muncul di sini setelah
                    Admin menambahkan produk yang aktif.
                </p>
            </div>

        @endforelse

    </div>

</section>

@endsection
