
@extends('customer.layouts.app')

@section('title', 'Keranjang - Bliss Bali Catering & Event')

@section('content')

<style>
    .bliss-cart {
        --ivory: #F8F5EC;
        --cream: #EFE7D8;
        --olive: #394638;
        --olive-light: #596A50;
        --terracotta: #B66E4D;
        --gold: #C5A46D;
        --brown: #514437;
        --muted: #827666;

        background: var(--ivory);
        min-height: 75vh;
        padding: 75px 7% 100px;
        color: var(--brown);
        font-family: 'DM Sans', sans-serif;
    }

    .bliss-cart * {
        box-sizing: border-box;
    }

    .cart-container {
        max-width: 1180px;
        margin: 0 auto;
    }

    /* HEADER */

    .cart-header {
        margin-bottom: 45px;
        text-align: center;
    }

    .cart-eyebrow {
        display: inline-block;
        color: var(--terracotta);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .cart-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(38px, 5vw, 58px);
        line-height: 1.05;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 15px;
    }

    .cart-subtitle {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.8;
        max-width: 520px;
        margin: 0 auto;
    }

    .cart-title-decoration {
        width: 55px;
        height: 2px;
        background: var(--gold);
        margin: 22px auto 0;
    }

    /* ALERT */

    .cart-alert,
    .cart-error {
        padding: 16px 20px;
        margin-bottom: 22px;
        border-radius: 8px;
        font-size: 13px;
    }

    .cart-alert {
        background: #E8EFE4;
        color: #3D6340;
        border-left: 3px solid #63835F;
    }

    .cart-error {
        background: #F9E9E4;
        color: #A34C3C;
        border-left: 3px solid var(--terracotta);
    }

    /* CART LIST */

    .cart-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 210px minmax(0, 1fr) auto;
        gap: 30px;
        align-items: center;
        background: #FFFEFB;
        border: 1px solid #E9E1D3;
        border-radius: 16px;
        padding: 22px;
        transition: border-color .25s, transform .25s;
    }

    .cart-item:hover {
        border-color: #C8B58F;
        transform: translateY(-2px);
    }

    /* IMAGE */

    .cart-image {
        width: 100%;
        height: 155px;
        overflow: hidden;
        border-radius: 11px 11px 40px 11px;
        background: var(--cream);
    }

    .cart-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .5s ease;
    }

    .cart-item:hover .cart-image img {
        transform: scale(1.05);
    }

    .cart-image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 43px;
    }

    /* INFORMATION */

    .cart-info {
        min-width: 0;
    }

    .cart-category {
        display: inline-block;
        color: var(--terracotta);
        background: #F5EAE1;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .cart-item h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 29px;
        line-height: 1.15;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 10px;
    }

    .cart-menu {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.8;
        margin: 0 0 17px;
    }

    .cart-menu strong {
        color: var(--brown);
        font-weight: 600;
    }

    /* QUANTITY */

    .cart-quantity {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .cart-quantity label {
        font-size: 12px;
        font-weight: 600;
        color: var(--brown);
    }

    .cart-quantity input {
        width: 75px;
        height: 38px;
        padding: 5px 8px;
        border: 1px solid #D8CBB5;
        border-radius: 6px;
        background: #FFFEFB;
        color: var(--olive);
        text-align: center;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        outline: none;
    }

    .cart-quantity input:focus {
        border-color: var(--olive-light);
        box-shadow: 0 0 0 3px rgba(57, 70, 56, .08);
    }

    .btn-update {
        border: none;
        background: var(--olive);
        color: white;
        padding: 10px 17px;
        border-radius: 6px;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-update:hover {
        background: var(--olive-light);
    }

    /* ACTIONS */

    .cart-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: center;
    }

    .btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: 1px solid #E7CFC5;
        background: transparent;
        color: #A85E4C;
        padding: 10px 13px;
        border-radius: 6px;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
    }

    .btn-delete:hover {
        background: #A85E4C;
        border-color: #A85E4C;
        color: white;
    }

    /* EMPTY CART */

    .cart-empty {
        background: #FFFEFB;
        border: 1px solid #E9E1D3;
        border-radius: 18px;
        text-align: center;
        padding: 75px 25px;
    }

    .cart-empty-icon {
        width: 90px;
        height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--cream);
        border-radius: 50%;
        margin: 0 auto 25px;
        font-size: 38px;
    }

    .cart-empty h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 34px;
        color: var(--olive);
        font-weight: 600;
        margin: 0 0 12px;
    }

    .cart-empty p {
        max-width: 440px;
        margin: 0 auto 25px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.8;
    }

    /* BUTTONS */

    .btn-primary-cart,
    .btn-secondary-cart {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        text-decoration: none;
        padding: 13px 23px;
        border-radius: 5px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 600;
        transition: all .25s;
    }

    .btn-primary-cart {
        background: var(--olive);
        color: white;
        border: 1px solid var(--olive);
    }

    .btn-primary-cart:hover {
        background: var(--olive-light);
        border-color: var(--olive-light);
        color: white;
        transform: translateY(-2px);
    }

    .btn-secondary-cart {
        background: transparent;
        color: var(--olive);
        border: 1px solid #B8B5A2;
    }

    .btn-secondary-cart:hover {
        background: var(--cream);
        border-color: var(--olive);
        color: var(--olive);
    }

    /* CART FOOTER */

    .cart-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-top: 30px;
        padding: 25px 0;
        border-top: 1px solid #DED5C5;
    }

    .cart-total {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .cart-total strong {
        display: block;
        color: var(--olive);
        font-family: 'Cormorant Garamond', serif;
        font-size: 27px;
        font-weight: 600;
    }

    .cart-footer-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .cart-item {
            grid-template-columns: 160px minmax(0, 1fr);
            gap: 22px;
        }

        .cart-image {
            height: 145px;
        }

        .cart-actions {
            grid-column: 2;
            align-items: flex-start;
            margin-top: -5px;
        }
    }

    @media (max-width: 600px) {
        .bliss-cart {
            padding: 55px 5% 75px;
        }

        .cart-header {
            margin-bottom: 32px;
        }

        .cart-subtitle {
            font-size: 12px;
        }

        .cart-item {
            grid-template-columns: 1fr;
            gap: 17px;
            padding: 15px;
            border-radius: 13px;
        }

        .cart-image {
            height: 210px;
            border-radius: 9px 9px 35px 9px;
        }

        .cart-item h3 {
            font-size: 27px;
        }

        .cart-actions {
            grid-column: auto;
            margin-top: 0;
            align-items: flex-start;
        }

        .cart-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .cart-footer-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .cart-footer-actions a {
            width: 100%;
        }

        .cart-total strong {
            font-size: 25px;
        }

        .cart-empty {
            padding: 55px 18px;
        }
    }
</style>

<div class="bliss-cart">
    <div class="cart-container">

        {{-- HEADER --}}
        <header class="cart-header">
            <span class="cart-eyebrow">Bliss Bali Catering & Event</span>

            <h1 class="cart-title">Keranjang Anda</h1>

            <p class="cart-subtitle">
                Periksa kembali pilihan paket catering Anda
                sebelum melanjutkan ke tahap pemesanan.
            </p>

            <div class="cart-title-decoration"></div>
        </header>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="cart-alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if(session('error'))
            <div class="cart-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- EMPTY CART --}}
        @if($paketCatering->isEmpty())

            <div class="cart-empty">

                <div class="cart-empty-icon">🛒</div>

                <h3>Keranjang Anda Masih Kosong</h3>

                <p>
                    Sepertinya Anda belum memilih paket catering.
                    Temukan pilihan menu terbaik untuk melengkapi
                    momen spesial Anda bersama Bliss Bali.
                </p>

                <a href="{{ route('customer.katalog') }}"
                   class="btn-primary-cart">
                    Jelajahi Katalog
                    <span>→</span>
                </a>

            </div>

        @else

            {{-- CART ITEMS --}}
            <div class="cart-list">

                @foreach($paketCatering as $paket)

                    <article class="cart-item">

                        {{-- PACKAGE IMAGE --}}
                        <div class="cart-image">

                            @if($paket->kategori && $paket->kategori->foto)

                                <img
                                    src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                    alt="{{ $paket->nama_paket }}"
                                >

                            @else

                                <div class="cart-image-placeholder">
                                    ✿
                                </div>

                            @endif

                        </div>

                        {{-- PACKAGE INFORMATION --}}
                        <div class="cart-info">

                            @if($paket->kategori)

                                <span class="cart-category">
                                    {{ $paket->kategori->nama_kategori }}
                                </span>

                            @endif

                            <h3>{{ $paket->nama_paket }}</h3>

                            <p class="cart-menu">
                                <strong>Isi menu:</strong>
                                {{ $paket->itemMenu->pluck('nama_menu')->join(', ') ?: 'Belum tersedia' }}
                            </p>

                            {{-- UPDATE QUANTITY --}}
                            <form
                                action="{{ route('customer.keranjang.update', $paket->id) }}"
                                method="POST"
                                class="cart-quantity"
                            >

                                @csrf
                                @method('PATCH')

                                <label for="jumlah-{{ $paket->id }}">
                                    Jumlah:
                                </label>

                                <input
                                    type="number"
                                    id="jumlah-{{ $paket->id }}"
                                    name="jumlah"
                                    value="{{ $keranjang[$paket->id] }}"
                                    min="1"
                                    max="100"
                                    required
                                >

                                <button type="submit" class="btn-update">
                                    Perbarui
                                </button>

                            </form>

                        </div>

                        {{-- DELETE PACKAGE --}}
                        <div class="cart-actions">

                            <form
                                action="{{ route('customer.keranjang.hapus', $paket->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus paket ini dari keranjang?')"
                            >

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    <span>×</span>
                                    Hapus Paket
                                </button>

                            </form>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- CART FOOTER --}}
            <div class="cart-footer">

                <div class="cart-total">
                    Total pilihan:

                    <strong>
                        {{ $paketCatering->count() }} Jenis Paket
                    </strong>
                </div>

                <div class="cart-footer-actions">

                    <a href="{{ route('customer.katalog') }}"
                       class="btn-secondary-cart">
                        <span>+</span>
                        Tambah Paket Lain
                    </a>

                    <a href="{{ route('customer.booking.form') }}"
                       class="btn-primary-cart">
                        Lanjutkan ke Booking
                        <span>→</span>
                    </a>

                </div>

            </div>

        @endif

    </div>
</div>

@endsection
