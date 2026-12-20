@extends('customer.layouts.app')

@section('title', 'Katalog Catering - Bliss Bali')

@section('content')

<style>
    .bliss-catalog {
        --ivory: #F8F5EC;
        --cream: #EFE7D8;
        --olive: #394638;
        --olive-light: #596A50;
        --terracotta: #B66E4D;
        --gold: #C5A46D;
        --brown: #514437;
        --muted: #827666;

        background: var(--ivory);
        color: var(--brown);
        min-height: 100vh;
        padding-bottom: 100px;
        font-family: 'DM Sans', sans-serif;
    }

    .bliss-catalog *,
    .bliss-catalog *::before,
    .bliss-catalog *::after {
        box-sizing: border-box;
    }

    .bliss-catalog a {
        text-decoration: none;
    }

    /* HERO */

    .catalog-hero {
        position: relative;
        text-align: center;
        padding: 95px 20px 85px;
        overflow: hidden;
        background:
            radial-gradient(circle at 12% 20%, rgba(197,164,109,.15), transparent 28%),
            radial-gradient(circle at 88% 80%, rgba(182,110,77,.10), transparent 30%),
            var(--ivory);
    }

    .catalog-hero::before,
    .catalog-hero::after {
        content: "✿";
        position: absolute;
        color: rgba(197,164,109,.20);
        pointer-events: none;
        font-size: 110px;
        font-family: serif;
    }

    .catalog-hero::before {
        top: 20px;
        left: 8%;
        transform: rotate(-20deg);
    }

    .catalog-hero::after {
        bottom: 5px;
        right: 8%;
        transform: rotate(20deg);
    }

    .catalog-hero-inner {
        position: relative;
        z-index: 1;
        max-width: 780px;
        margin: auto;
    }

    .catalog-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: var(--terracotta);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .catalog-eyebrow::before,
    .catalog-eyebrow::after {
        content: "";
        width: 27px;
        height: 1px;
        background: var(--gold);
    }

    .catalog-hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(42px, 5vw, 65px);
        line-height: 1.12;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 20px;
    }

    .catalog-hero h1 span {
        color: var(--terracotta);
        font-style: italic;
        font-family: inherit;
    }

    .catalog-hero-description {
        max-width: 590px;
        margin: auto;
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
    }

    .catalog-count {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-top: 27px;
        padding: 10px 20px;
        background: rgba(239,231,216,.75);
        border: 1px solid rgba(197,164,109,.22);
        border-radius: 50px;
        color: var(--olive);
        font-size: 11px;
        font-weight: 600;
    }

    .catalog-count::before {
        content: "✦";
        color: var(--terracotta);
    }

    /* CONTENT */

    .catalog-content {
        max-width: 1320px;
        margin: auto;
        padding: 0 6%;
    }

    .catalog-toolbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 35px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(130,118,102,.17);
    }

    .catalog-toolbar h2 {
        color: var(--olive);
        font-family: 'Cormorant Garamond', serif;
        font-size: 31px;
        font-weight: 600;
        margin: 0;
    }

    .catalog-toolbar p {
        color: var(--muted);
        font-size: 12px;
        margin: 0 0 5px;
    }

    /* GRID */

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(
            auto-fit,
            minmax(min(100%, 310px), 370px)
        );
        justify-content: center;
        align-items: stretch;
        gap: 32px;
    }

    /* CARD */

    .catalog-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-width: 0;
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid rgba(197,164,109,.16);
        border-radius: 20px;
        box-shadow: 0 7px 25px rgba(57,70,56,.045);
        transition:
            transform .35s ease,
            box-shadow .35s ease,
            border-color .35s ease;
    }

    .catalog-card:hover {
        transform: translateY(-8px);
        border-color: rgba(197,164,109,.42);
        box-shadow: 0 20px 45px rgba(57,70,56,.12);
    }

    .catalog-card-image {
        height: 250px;
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
        background: var(--cream);
        border-radius: 20px 20px 0 0;
    }

    .catalog-card-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform .7s ease;
    }

    .catalog-card:hover .catalog-card-image img {
        transform: scale(1.07);
    }

    .catalog-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--terracotta);
        font-size: 48px;
        background: var(--cream);
    }

    .catalog-image-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(35,43,31,.20),
            transparent 55%
        );
        pointer-events: none;
    }

    /* CARD BODY */

    .catalog-card-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 27px 26px 25px;
    }

    .catalog-category {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        padding: 8px 15px;
        background: #F5EEE4;
        color: var(--terracotta);
        border-radius: 50px;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .4px;
        margin-bottom: 16px;
    }

    .catalog-card-body h2 {
        color: var(--olive);
        font-family: 'Cormorant Garamond', serif;
        font-size: 29px;
        font-weight: 700;
        line-height: 1.18;
        min-height: 68px;
        margin: 0 0 12px;
    }

    .catalog-description {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.9;
        min-height: 48px;
        margin: 0 0 20px;
    }

    /* MENU */

    .catalog-menu-section {
        border-top: 1px solid rgba(130,118,102,.15);
        padding-top: 19px;
        margin-top: 0;
    }

    .catalog-menu-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .catalog-menu-heading h3 {
        color: var(--olive);
        font-size: 12px;
        font-weight: 700;
        margin: 0;
    }

    .catalog-menu-heading span {
        color: var(--muted);
        font-size: 10px;
    }

    .catalog-menu-list {
        display: flex;
        flex-wrap: wrap;
        align-content: flex-start;
        gap: 8px;
        min-height: 42px;
        margin-bottom: 22px;
    }

    .catalog-menu-item {
        display: inline-block;
        background: #F8F5EF;
        color: #705D46;
        border: 1px solid #EEE7DA;
        border-radius: 50px;
        padding: 8px 13px;
        font-size: 10px;
        line-height: 1.4;
    }

    .catalog-menu-empty {
        color: var(--muted);
        font-size: 11px;
        font-style: italic;
        min-height: 42px;
        margin-bottom: 22px;
    }

    /* BUTTON */

    .catalog-button {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        margin-top: auto;
        padding: 15px 19px;
        color: #FFFFFF;
        background: var(--olive);
        border-radius: 11px;
        font-size: 11px;
        font-weight: 600;
        transition:
            background .3s ease,
            transform .3s ease,
            box-shadow .3s ease;
    }

    .catalog-button span:last-child {
        font-size: 18px;
        transition: transform .3s ease;
    }

    .catalog-button:hover {
        color: #FFFFFF;
        background: var(--terracotta);
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(182,110,77,.20);
    }

    .catalog-button:hover span:last-child {
        transform: translateX(5px);
    }

    /* EMPTY STATE */

    .catalog-empty {
        grid-column: 1 / -1;
        padding: 75px 25px;
        text-align: center;
        background: #FFFFFF;
        border: 1px solid rgba(197,164,109,.25);
        border-radius: 22px;
        box-shadow: 0 8px 25px rgba(57,70,56,.04);
    }

    .catalog-empty-icon {
        color: var(--terracotta);
        font-size: 42px;
        margin-bottom: 16px;
    }

    .catalog-empty h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 32px;
        color: var(--olive);
        margin: 0 0 10px;
    }

    .catalog-empty p {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .catalog-content {
            padding: 0 5%;
        }

        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .catalog-card-image {
            height: 220px;
        }

        .catalog-card-body {
            padding: 23px 20px;
        }

        .catalog-card-body h2 {
            font-size: 26px;
            min-height: 62px;
        }
    }

    @media (max-width: 650px) {
        .catalog-hero {
            padding: 65px 22px 60px;
        }

        .catalog-hero::before,
        .catalog-hero::after {
            font-size: 65px;
        }

        .catalog-hero::before {
            left: -15px;
        }

        .catalog-hero::after {
            right: -15px;
        }

        .catalog-hero h1 {
            font-size: 43px;
        }

        .catalog-hero-description {
            font-size: 12px;
        }

        .catalog-toolbar {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 25px;
        }

        .catalog-toolbar h2 {
            font-size: 27px;
        }

        .catalog-grid {
            grid-template-columns: minmax(0, 1fr);
            max-width: 430px;
            margin: auto;
            gap: 25px;
        }

        .catalog-card-image {
            height: 235px;
        }

        .catalog-card-body {
            padding: 24px;
        }

        .catalog-card-body h2 {
            font-size: 28px;
            min-height: auto;
        }

        .catalog-description {
            min-height: auto;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .catalog-card,
        .catalog-card-image img,
        .catalog-button,
        .catalog-button span:last-child {
            transition: none;
        }
    }
</style>

<div class="bliss-catalog">

    {{-- HEADER KATALOG --}}
    <section class="catalog-hero">
        <div class="catalog-hero-inner">

            <div class="catalog-eyebrow">
                Bliss Bali Catering & Event
            </div>

            <h1>
                Temukan Sajian <span>Istimewa</span> Anda.
            </h1>

            <p class="catalog-hero-description">
                Dari perayaan keluarga hingga acara istimewa,
                temukan pilihan paket catering yang dirancang
                untuk melengkapi setiap momen berharga Anda.
            </p>

            <div class="catalog-count">
                {{ $paketCatering->count() }} Pilihan Paket Catering
            </div>

        </div>
    </section>

    {{-- DAFTAR PAKET --}}
    <section class="catalog-content">

        <div class="catalog-toolbar">
            <h2>Jelajahi Pilihan Kami</h2>

            <p>
                Pilih paket yang sesuai dengan kebutuhan acara Anda.
            </p>
        </div>

        <div class="catalog-grid">

            @forelse ($paketCatering as $paket)

                <article class="catalog-card">

                    {{-- FOTO PAKET --}}
                    <div class="catalog-card-image">

                        @if ($paket->kategori && $paket->kategori->foto)

                            <img
                                src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                alt="{{ $paket->nama_paket }}"
                                loading="lazy"
                            >

                        @else

                            <div class="catalog-image-placeholder">
                                ✿
                            </div>

                        @endif

                        <div class="catalog-image-overlay"></div>

                    </div>

                    {{-- INFORMASI PAKET --}}
                    <div class="catalog-card-body">

                        @if ($paket->kategori)
                            <span class="catalog-category">
                                {{ $paket->kategori->nama_kategori }}
                            </span>
                        @endif

                        <h2>
                            {{ $paket->nama_paket }}
                        </h2>

                        <p class="catalog-description">
                            {{ $paket->deskripsi_singkat ?: ($paket->deskripsi ?: 'Pilihan paket catering untuk acara istimewa Anda.') }}
                        </p>

                        {{-- ISI MENU --}}
                        <div class="catalog-menu-section">

                            <div class="catalog-menu-heading">
                                <h3>Isi Paket</h3>

                                <span>
                                    {{ $paket->itemMenu->count() }} Menu
                                </span>
                            </div>

                            @if ($paket->itemMenu->isNotEmpty())

                                <div class="catalog-menu-list">

                                    @foreach ($paket->itemMenu as $menu)
                                        <span class="catalog-menu-item">
                                            {{ $menu->nama_menu }}
                                        </span>
                                    @endforeach

                                </div>

                            @else

                                <div class="catalog-menu-empty">
                                    Detail menu belum tersedia.
                                </div>

                            @endif

                        </div>

                        {{-- TOMBOL DETAIL --}}
                        <a
                            href="{{ route('customer.paket.detail', $paket->id) }}"
                            class="catalog-button"
                        >
                            <span>Lihat Detail Paket</span>
                            <span>→</span>
                        </a>

                    </div>

                </article>

            @empty

                <div class="catalog-empty">

                    <div class="catalog-empty-icon">✿</div>

                    <h2>Belum Ada Paket Catering</h2>

                    <p>
                        Paket catering akan ditampilkan di sini
                        setelah Admin menambahkan produk yang aktif.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
