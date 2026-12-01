@extends('customer.layouts.app')

@section('title', $paket->nama_paket . ' - Bliss Bali Catering & Event')

@section('content')

<style>
    .detail-page {
        background: #FFF9F0;
        color: #494136;
        padding: 55px 7%;
        min-height: 650px;
        font-family: 'Poppins', sans-serif;
    }

    .detail-container {
        max-width: 1150px;
        margin: auto;
    }

    .detail-back {
        display: inline-block;
        color: #986717;
        text-decoration: none;
        margin-bottom: 30px;
        font-weight: 500;
    }

    .detail-back:hover {
        color: #6F4A0C;
    }

    .detail-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 45px;
        align-items: start;
    }

    .detail-image {
        height: 430px;
        background: #EBD7B5;
        border-radius: 15px;
        overflow: hidden;
    }

    .detail-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-image-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #AD7926;
        font-size: 65px;
    }

    .detail-category {
        display: inline-block;
        background: #FFF0D5;
        color: #986717;
        padding: 7px 15px;
        border-radius: 30px;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .detail-info h1 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #494136;
    }

    .detail-description {
        color: #75654F;
        font-size: 15px;
        line-height: 1.9;
        margin-bottom: 30px;
    }

    .menu-section {
        background: white;
        border: 1px solid #E9C98D;
        border-radius: 12px;
        padding: 25px;
        margin-top: 25px;
    }

    .menu-section h3 {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        margin-bottom: 20px;
    }

    .menu-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu-list li {
        padding: 12px 0;
        border-bottom: 1px solid #F0E5D4;
        color: #594F43;
        font-size: 14px;
    }

    .menu-list li:last-child {
        border-bottom: none;
    }

    .menu-list li::before {
        content: "✿";
        color: #AD7926;
        margin-right: 12px;
    }

    .empty-menu {
        color: #917B5B;
        font-size: 14px;
    }

    .detail-note {
        background: #F3EBDD;
        border-left: 4px solid #AD7926;
        padding: 18px;
        margin-top: 25px;
        border-radius: 5px;
        color: #75654F;
        font-size: 13px;
        line-height: 1.7;
    }

    /* FORM KERANJANG */
    .cart-form {
        margin-top: 25px;
        padding: 22px;
        background: white;
        border: 1px solid #E9C98D;
        border-radius: 12px;
    }

    .cart-form label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .cart-form input {
        width: 100%;
        max-width: 120px;
        padding: 11px;
        border: 1px solid #D6B77F;
        border-radius: 6px;
        outline: none;
        font-family: 'Poppins', sans-serif;
    }

    .cart-form input:focus {
        border-color: #AD7926;
        box-shadow: 0 0 0 3px rgba(173, 121, 38, .12);
    }

    .btn-add-cart {
        display: block;
        width: 100%;
        margin-top: 18px;
        padding: 13px 20px;
        border: none;
        border-radius: 7px;
        background: linear-gradient(100deg, #D99316, #A66A00);
        color: white;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .btn-add-cart:hover {
        background: #8E5E0B;
    }

    .detail-alert {
        padding: 13px 16px;
        margin-bottom: 20px;
        border-radius: 7px;
        background: #E8F5E9;
        color: #28643A;
        font-size: 13px;
    }

    .detail-error {
        color: #B54436;
        font-size: 12px;
        margin-top: 7px;
    }

    @media(max-width: 768px) {
        .detail-content {
            grid-template-columns: 1fr;
            gap: 25px;
        }

        .detail-image {
            height: 300px;
        }

        .detail-info h1 {
            font-size: 30px;
        }

        .detail-page {
            padding: 35px 5%;
        }
    }
</style>

<div class="detail-page">
    <div class="detail-container">

        <a href="{{ route('customer.katalog') }}" class="detail-back">
            ← Kembali ke Katalog
        </a>

        @if(session('success'))
            <div class="detail-alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="detail-content">

            <div class="detail-image">
                @if($paket->kategori && $paket->kategori->foto)
                    <img
                        src="{{ asset('storage/' . $paket->kategori->foto) }}"
                        alt="{{ $paket->nama_paket }}">
                @else
                    <div class="detail-image-placeholder">
                        ✿
                    </div>
                @endif
            </div>

            <div class="detail-info">

                @if($paket->kategori)
                    <span class="detail-category">
                        {{ $paket->kategori->nama_kategori }}
                    </span>
                @endif

                <h1>{{ $paket->nama_paket }}</h1>

                <div class="detail-description">
                    {{ $paket->deskripsi ?: ($paket->deskripsi_singkat ?: 'Paket catering pilihan Bliss Bali untuk melengkapi momen istimewa Anda.') }}
                </div>

                <div class="menu-section">
                    <h3>Isi Menu Paket</h3>

                    @if($paket->itemMenu->count() > 0)
                        <ul class="menu-list">
                            @foreach($paket->itemMenu as $menu)
                                <li>{{ $menu->nama_menu }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="empty-menu">
                            Informasi menu untuk paket ini belum tersedia.
                        </p>
                    @endif
                </div>

                <!-- FORM TAMBAH KERANJANG -->
                <form
                    action="{{ route('customer.keranjang.tambah', $paket->id) }}"
                    method="POST"
                    class="cart-form">

                    @csrf

                    <label for="jumlah">
                        Jumlah Paket
                    </label>

                    <input
                        type="number"
                        id="jumlah"
                        name="jumlah"
                        value="{{ old('jumlah', 1) }}"
                        min="1"
                        max="100"
                        required>

                    @error('jumlah')
                        <div class="detail-error">
                            {{ $message }}
                        </div>
                    @enderror

                    <button type="submit" class="btn-add-cart">
                        + Tambah ke Keranjang
                    </button>

                </form>

                <div class="detail-note">
                    Untuk informasi lebih lanjut mengenai paket catering,
                    silakan hubungi tim Bliss Bali Catering & Event.
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
