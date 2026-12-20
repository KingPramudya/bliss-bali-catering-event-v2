
@extends('customer.layouts.app')

@section('title', $paket->nama_paket . ' - Bliss Bali Catering & Event')

@section('content')

<style>
    .bliss-detail {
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
        padding: 35px 6% 100px;
        font-family: 'DM Sans', sans-serif;
    }

    .bliss-detail *,
    .bliss-detail *::before,
    .bliss-detail *::after {
        box-sizing: border-box;
    }

    .bliss-detail a {
        text-decoration: none;
    }

    .detail-container {
        max-width: 1280px;
        margin: auto;
    }

    /* BACK NAVIGATION */

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 35px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
        transition: color .25s ease;
    }

    .detail-back span {
        font-size: 20px;
        transition: transform .25s ease;
    }

    .detail-back:hover {
        color: var(--terracotta);
    }

    .detail-back:hover span {
        transform: translateX(-5px);
    }

    /* SUCCESS MESSAGE */

    .detail-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: 1px solid #C9DDC8;
        border-radius: 12px;
        background: #EDF5EA;
        color: #386343;
        font-size: 13px;
    }

    /* MAIN LAYOUT */

    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
        gap: clamp(35px, 5vw, 75px);
        align-items: start;
    }

    /* LEFT SIDE */

    .detail-visual {
        position: sticky;
        top: 30px;
    }

    .detail-image {
        position: relative;
        width: 100%;
        height: 570px;
        overflow: hidden;
        border-radius: 4px 4px 85px 4px;
        background: var(--cream);
    }

    .detail-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .8s ease;
    }

    .detail-image:hover img {
        transform: scale(1.035);
    }

    .detail-image-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: var(--terracotta);
        font-size: 75px;
        background:
            radial-gradient(circle, rgba(197,164,109,.17), transparent 65%),
            var(--cream);
    }

    .detail-photo-caption {
        position: absolute;
        left: 25px;
        bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 17px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 3px;
        background: rgba(57,70,56,.82);
        color: #FFFFFF;
        font-size: 10px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
    }

    .detail-photo-caption span {
        color: #E0C18D;
    }

    .detail-visual-note {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 5px 0;
        color: var(--muted);
        font-size: 11px;
    }

    .detail-visual-note strong {
        color: var(--olive);
        font-weight: 600;
    }

    /* RIGHT SIDE */

    .detail-information {
        padding-top: 12px;
        min-width: 0;
    }

    .detail-eyebrow {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--terracotta);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .detail-eyebrow::before {
        content: "";
        width: 30px;
        height: 1px;
        background: var(--gold);
    }

    .detail-category {
        display: inline-block;
        margin-bottom: 17px;
        padding: 8px 16px;
        border-radius: 50px;
        background: #EFE5D5;
        color: var(--terracotta);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .3px;
    }

    .detail-information h1 {
        color: var(--olive);
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(42px, 4.3vw, 61px);
        font-weight: 600;
        line-height: 1.02;
        letter-spacing: -.5px;
        margin: 0 0 20px;
    }

    .detail-title-decoration {
        width: 58px;
        height: 2px;
        background: var(--gold);
        margin-bottom: 22px;
    }

    .detail-description {
        color: var(--muted);
        font-size: 13px;
        line-height: 2;
        margin: 0 0 36px;
        max-width: 520px;
    }

    /* MENU AREA */

    .menu-section {
        padding: 0;
        margin-bottom: 34px;
    }

    .menu-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 15px;
        padding-bottom: 17px;
        border-bottom: 1px solid rgba(130,118,102,.25);
    }

    .menu-heading small {
        display: block;
        color: var(--terracotta);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .menu-heading h2 {
        color: var(--olive);
        font-family: 'Cormorant Garamond', serif;
        font-size: 31px;
        font-weight: 600;
        margin: 0;
    }

    .menu-count {
        color: var(--muted);
        font-size: 10px;
        white-space: nowrap;
        padding-bottom: 6px;
    }

    .menu-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu-list li {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 16px 2px;
        border-bottom: 1px solid rgba(130,118,102,.13);
        color: var(--brown);
        font-size: 13px;
        transition: padding .25s ease, color .25s ease;
    }

    .menu-list li:hover {
        padding-left: 8px;
        color: var(--terracotta);
    }

    .menu-number {
        color: var(--gold);
        font-family: 'Cormorant Garamond', serif;
        font-size: 17px;
        font-weight: 600;
    }

    .empty-menu {
        padding: 20px 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.8;
    }

    /* BOOKING AREA */

    .booking-section {
        position: relative;
        padding: 27px 27px 25px;
        overflow: hidden;
        background: #EFE8DA;
        border-radius: 4px 25px 4px 25px;
    }

    .booking-section::after {
        content: "✿";
        position: absolute;
        right: 15px;
        top: 5px;
        color: rgba(197,164,109,.20);
        font-size: 75px;
        pointer-events: none;
    }

    .booking-heading {
        position: relative;
        z-index: 1;
        margin-bottom: 23px;
    }

    .booking-heading small {
        display: block;
        color: var(--terracotta);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .booking-heading h2 {
        color: var(--olive);
        font-family: 'Cormorant Garamond', serif;
        font-size: 30px;
        font-weight: 600;
        margin: 0 0 5px;
    }

    .booking-heading p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .cart-form {
        position: relative;
        z-index: 1;
    }

    .cart-form label {
        display: block;
        color: var(--brown);
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .cart-input-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cart-form input {
        width: 115px;
        height: 46px;
        padding: 10px 13px;
        border: 1px solid #D8C9B1;
        border-radius: 8px;
        outline: none;
        background: #FFFCF6;
        color: var(--olive);
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        transition: border-color .25s ease, box-shadow .25s ease;
    }

    .cart-form input:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 4px rgba(197,164,109,.15);
    }

    .cart-input-row span {
        color: var(--muted);
        font-size: 11px;
    }

    .detail-error {
        color: #B54436;
        font-size: 11px;
        margin-top: 8px;
    }

    .btn-add-cart {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-height: 53px;
        margin-top: 20px;
        padding: 14px 19px;
        border: 1px solid var(--olive);
        border-radius: 4px 13px 4px 13px;
        background: var(--olive);
        color: #FFFFFF;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background .3s ease, border-color .3s ease;
    }

    .btn-add-cart:hover {
        background: var(--terracotta);
        border-color: var(--terracotta);
    }

    .btn-add-cart span:last-child {
        font-size: 19px;
        transition: transform .25s ease;
    }

    .btn-add-cart:hover span:last-child {
        transform: translateX(5px);
    }

    /* CONTACT NOTE */

    .detail-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 19px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.8;
    }

    .detail-note-icon {
        color: var(--terracotta);
        font-size: 17px;
        flex-shrink: 0;
    }

    .detail-note p {
        margin: 0;
    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {
        .detail-layout {
            gap: 35px;
        }

        .detail-image {
            height: 480px;
        }

        .detail-information h1 {
            font-size: 45px;
        }
    }

    @media (max-width: 768px) {
        .bliss-detail {
            padding: 30px 5% 75px;
        }

        .detail-layout {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .detail-visual {
            position: static;
        }

        .detail-image {
            height: 430px;
            border-radius: 4px 4px 65px 4px;
        }

        .detail-information {
            padding-top: 0;
        }

        .detail-information h1 {
            font-size: 48px;
        }
    }

    @media (max-width: 480px) {
        .detail-image {
            height: 300px;
            border-radius: 4px 4px 45px 4px;
        }

        .detail-photo-caption {
            left: 14px;
            bottom: 14px;
            padding: 10px 13px;
            font-size: 8px;
        }

        .detail-information h1 {
            font-size: 40px;
        }

        .menu-heading h2 {
            font-size: 27px;
        }

        .booking-section {
            padding: 22px 19px;
        }

        .booking-heading h2 {
            font-size: 27px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .detail-image img,
        .detail-back,
        .detail-back span,
        .menu-list li,
        .btn-add-cart,
        .btn-add-cart span:last-child {
            transition: none;
        }
    }
</style>

<div class="bliss-detail">

    <div class="detail-container">

        {{-- NAVIGASI KEMBALI --}}
        <a href="{{ route('customer.katalog') }}" class="detail-back">
            <span>←</span>
            Kembali ke Katalog
        </a>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="detail-alert">
                <span>✓</span>
                {{ session('success') }}
            </div>
        @endif

        <div class="detail-layout">

            {{-- KOLOM FOTO --}}
            <div class="detail-visual">

                <div class="detail-image">

                    @if($paket->kategori && $paket->kategori->foto)

                        <img
                            src="{{ asset('storage/' . $paket->kategori->foto) }}"
                            alt="{{ $paket->nama_paket }}"
                        >

                    @else

                        <div class="detail-image-placeholder">
                            ✿
                        </div>

                    @endif

                    <div class="detail-photo-caption">
                        <span>✦</span>
                        Bliss Bali Catering & Event
                    </div>

                </div>

                <div class="detail-visual-note">
                    <span>Dirancang untuk momen istimewa</span>
                    <strong>Bliss Bali</strong>
                </div>

            </div>

            {{-- KOLOM INFORMASI --}}
            <div class="detail-information">

                <div class="detail-eyebrow">
                    Pilihan Catering
                </div>

                @if($paket->kategori)
                    <span class="detail-category">
                        {{ $paket->kategori->nama_kategori }}
                    </span>
                @endif

                <h1>{{ $paket->nama_paket }}</h1>

                <div class="detail-title-decoration"></div>

                <p class="detail-description">
                    {{ $paket->deskripsi ?: ($paket->deskripsi_singkat ?: 'Paket catering pilihan Bliss Bali untuk melengkapi momen istimewa Anda.') }}
                </p>

                {{-- DAFTAR MENU --}}
                <section class="menu-section">

                    <div class="menu-heading">

                        <div>
                            <small>Komposisi Sajian</small>
                            <h2>Isi Menu Paket</h2>
                        </div>

                        <span class="menu-count">
                            {{ $paket->itemMenu->count() }} Menu
                        </span>

                    </div>

                    @if($paket->itemMenu->count() > 0)

                        <ul class="menu-list">

                            @foreach($paket->itemMenu as $menu)

                                <li>
                                    <span class="menu-number">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <span>{{ $menu->nama_menu }}</span>
                                </li>

                            @endforeach

                        </ul>

                    @else

                        <p class="empty-menu">
                            Informasi menu untuk paket ini belum tersedia.
                        </p>

                    @endif

                </section>

                {{-- AREA PEMESANAN --}}
                <section class="booking-section">

                    <div class="booking-heading">
                        <small>Mulai Pemesanan</small>
                        <h2>Pesan Paket Ini</h2>
                        <p>Tentukan jumlah paket sesuai kebutuhan acara Anda.</p>
                    </div>

                    <form
                        action="{{ route('customer.keranjang.tambah', $paket->id) }}"
                        method="POST"
                        class="cart-form"
                    >

                        @csrf

                        <label for="jumlah">
                            Jumlah Paket
                        </label>

                        <div class="cart-input-row">

                            <input
                                type="number"
                                id="jumlah"
                                name="jumlah"
                                value="{{ old('jumlah', 1) }}"
                                min="1"
                                max="100"
                                required
                            >

                            <span>Paket</span>

                        </div>

                        @error('jumlah')
                            <div class="detail-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <button type="submit" class="btn-add-cart">
                            <span>Tambah ke Keranjang</span>
                            <span>→</span>
                        </button>

                    </form>

                </section>

                {{-- INFORMASI TAMBAHAN --}}
                <div class="detail-note">
                    <span class="detail-note-icon">✦</span>

                    <p>
                        Untuk informasi lebih lanjut mengenai paket catering,
                        silakan hubungi tim Bliss Bali Catering & Event.
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
