@extends('customer.layouts.app')

@section('title', 'Keranjang - Bliss Bali Catering & Event')

@section('content')

<style>
    .cart-page {
        background: #FFF9F0;
        min-height: 650px;
        padding: 55px 7%;
        color: #494136;
        font-family: 'Poppins', sans-serif;
    }

    .cart-container {
        max-width: 1100px;
        margin: auto;
    }

    .cart-title {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .cart-subtitle {
        color: #917B5B;
        margin-bottom: 35px;
    }

    .cart-alert {
        background: #E8F5E9;
        color: #28643A;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .cart-error {
        background: #FCE8E6;
        color: #B54436;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 22px;
    }

    .cart-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 180px 1fr auto;
        gap: 25px;
        align-items: center;
        background: white;
        border: 1px solid #E9C98D;
        border-radius: 12px;
        padding: 18px;
    }

    .cart-image {
        width: 180px;
        height: 135px;
        border-radius: 8px;
        overflow: hidden;
        background: #EBD7B5;
    }

    .cart-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-image-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #AD7926;
        font-size: 40px;
    }

    .cart-category {
        display: inline-block;
        background: #FFF0D5;
        color: #986717;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .cart-item h3 {
        font-family: 'Playfair Display', serif;
        font-size: 22px;
        margin-bottom: 8px;
    }

    .cart-menu {
        color: #917B5B;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    .cart-quantity {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .cart-quantity input {
        width: 80px;
        padding: 8px;
        border: 1px solid #D6B77F;
        border-radius: 6px;
        text-align: center;
    }

    .btn-update {
        border: none;
        background: #AD7926;
        color: white;
        border-radius: 6px;
        padding: 9px 13px;
        cursor: pointer;
    }

    .btn-update:hover {
        background: #8E5E0B;
    }

    .cart-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
    }

    .btn-delete {
        border: 1px solid #C85C4A;
        color: #B54436;
        background: white;
        padding: 8px 13px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #B54436;
        color: white;
    }

    .cart-empty {
        background: white;
        border: 1px dashed #C18A36;
        border-radius: 12px;
        text-align: center;
        padding: 65px 20px;
    }

    .cart-empty-icon {
        font-size: 55px;
        color: #AD7926;
        margin-bottom: 15px;
    }

    .cart-empty h3 {
        font-family: 'Playfair Display', serif;
        font-size: 25px;
        margin-bottom: 10px;
    }

    .cart-empty p {
        color: #917B5B;
        margin-bottom: 22px;
    }

    .btn-gold {
        display: inline-block;
        background: linear-gradient(100deg, #D99316, #A66A00);
        color: white;
        text-decoration: none;
        padding: 12px 22px;
        border-radius: 7px;
        font-weight: 600;
        font-size: 14px;
        transition: .2s;
    }

    .btn-gold:hover {
        background: #8E5E0B;
        color: white;
    }

    .cart-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .cart-total {
        color: #75654F;
        font-size: 15px;
    }

    .cart-total strong {
        color: #494136;
        font-size: 20px;
    }

    .cart-footer-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media(max-width: 750px) {
        .cart-item {
            grid-template-columns: 1fr;
        }

        .cart-image {
            width: 100%;
            height: 220px;
        }

        .cart-actions {
            align-items: flex-start;
        }

        .cart-title {
            font-size: 30px;
        }

        .cart-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="cart-page">
    <div class="cart-container">

        <h1 class="cart-title">Keranjang Anda</h1>

        <p class="cart-subtitle">
            Periksa kembali pilihan paket catering Anda sebelum melanjutkan.
        </p>

        @if(session('success'))
            <div class="cart-alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="cart-error">
                {{ session('error') }}
            </div>
        @endif

        @if($paketCatering->isEmpty())

            <div class="cart-empty">
                <div class="cart-empty-icon">🛒</div>

                <h3>Keranjang Anda Masih Kosong</h3>

                <p>
                    Silakan pilih paket catering yang sesuai dengan kebutuhan acara Anda.
                </p>

                <a href="{{ route('customer.katalog') }}" class="btn-gold">
                    Lihat Katalog Catering →
                </a>
            </div>

        @else

            <div class="cart-list">

                @foreach($paketCatering as $paket)

                    <article class="cart-item">

                        <div class="cart-image">
                            @if($paket->kategori && $paket->kategori->foto)
                                <img
                                    src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                    alt="{{ $paket->nama_paket }}">
                            @else
                                <div class="cart-image-placeholder">✿</div>
                            @endif
                        </div>

                        <div class="cart-info">

                            @if($paket->kategori)
                                <span class="cart-category">
                                    {{ $paket->kategori->nama_kategori }}
                                </span>
                            @endif

                            <h3>{{ $paket->nama_paket }}</h3>

                            <p class="cart-menu">
                                Isi menu:
                                {{ $paket->itemMenu->pluck('nama_menu')->join(', ') ?: 'Belum tersedia' }}
                            </p>

                            <form
                                action="{{ route('customer.keranjang.update', $paket->id) }}"
                                method="POST"
                                class="cart-quantity">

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
                                    required>

                                <button type="submit" class="btn-update">
                                    Perbarui
                                </button>

                            </form>

                        </div>

                        <div class="cart-actions">

                            <form
                                action="{{ route('customer.keranjang.hapus', $paket->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus paket ini dari keranjang?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus Paket
                                </button>

                            </form>

                        </div>

                    </article>

                @endforeach

            </div>

            <div class="cart-footer">

                <div class="cart-total">
                    Total pilihan:
                    <strong>{{ $paketCatering->count() }} jenis paket</strong>
                </div>

                <div class="cart-footer-actions">

                    <a href="{{ route('customer.katalog') }}" class="btn-gold">
                        + Tambah Paket Lain
                    </a>

                    <a href="{{ route('customer.booking.form') }}" class="btn-gold">
                        Lanjutkan ke Booking →
                    </a>

                </div>

            </div>

        @endif

    </div>
</div>

@endsection
