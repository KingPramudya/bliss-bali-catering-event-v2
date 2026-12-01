@extends('customer.layouts.app')

@section('title', 'Beranda - Bliss Bali Catering & Event')

@section('content')

<style>
    .customer-home {
        background: #FFF9F0;
        color: #29231C;
        font-family: 'Playfair Display', serif;
    }

    .home-hero {
        min-height: 490px;
        display: grid;
        grid-template-columns: 43% 57%;
        align-items: center;
        overflow: hidden;
        background: #FFF9F0;
    }

    .hero-content {
        padding: 65px 35px 65px 7%;
        position: relative;
        z-index: 2;
    }

    .hero-eyebrow {
        color: #AD7926;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .hero-content h1 {
        font-size: clamp(38px, 4vw, 58px);
        line-height: 1.15;
        font-weight: 700;
        color: #494136;
        margin-bottom: 20px;
    }

    .hero-content p {
        font-size: 16px;
        line-height: 1.8;
        color: #795C27;
        margin-bottom: 25px;
    }

    .hero-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-home-gold {
        display: inline-block;
        padding: 13px 23px;
        background: linear-gradient(100deg, #D99316, #A66A00);
        color: white;
        text-decoration: none;
        border-radius: 7px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-home-gold:hover {
        color: white;
        background: #8E5E0B;
    }

    .btn-home-outline {
        display: inline-block;
        padding: 12px 22px;
        border: 1px solid #AD7926;
        color: #59452B;
        text-decoration: none;
        border-radius: 7px;
        font-weight: 600;
    }

    .hero-image {
        height: 490px;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 0 100px;
        background: linear-gradient(135deg, #EBCB91, #9C6720);
    }

    .hero-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-image::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(255,249,240,.35),
            transparent 45%
        );
        pointer-events: none;
    }

    .hero-image-label {
        position: absolute;
        bottom: 30px;
        right: 35px;
        z-index: 2;
        color: white;
        font-size: 22px;
        font-weight: 700;
        text-align: right;
        text-shadow: 0 2px 8px rgba(0,0,0,.4);
    }

    .home-benefits {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        padding: 25px 5%;
        background: #FFF9F0;
    }

    .benefit-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        padding: 12px 20px;
        border-right: 1px solid #D6B77F;
    }

    .benefit-item:last-child {
        border-right: none;
    }

    .benefit-icon {
        color: #AD7926;
        font-size: 30px;
    }

    .benefit-item h5 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .benefit-item p {
        font-size: 12px;
        margin: 0;
        color: #75654F;
    }

    .home-products {
        padding: 75px 6% 85px;
        text-align: center;
        background: linear-gradient(120deg, #F3EBDD, #FFF9F0);
    }

    .section-eyebrow {
        color: #AD7926;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .section-heading {
        font-size: clamp(28px, 3vw, 40px);
        font-weight: 700;
        color: #494136;
        margin-bottom: 12px;
    }

    .section-description {
        color: #795C27;
        margin-bottom: 35px;
        font-size: 16px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
        text-align: left;
    }

    .product-card {
        background: white;
        border: 1px solid #E9C98D;
        border-radius: 13px;
        overflow: hidden;
        transition: transform .2s, box-shadow .2s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(87, 59, 20, .12);
    }

    .product-image {
        height: 220px;
        background: #EBD7B5;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-image-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9C742E;
        font-size: 45px;
    }

    .product-info {
        padding: 20px;
    }

    .product-info h3 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 9px;
        color: #29231C;
    }

    .product-info p {
        font-size: 14px;
        line-height: 1.7;
        color: #A17B42;
        min-height: 48px;
        margin-bottom: 18px;
    }

    .product-category {
        display: inline-block;
        color: #986717;
        background: #FFF1D8;
        padding: 5px 10px;
        font-size: 12px;
        border-radius: 20px;
        margin-bottom: 12px;
    }

    .product-button {
        display: block;
        width: 100%;
        padding: 11px;
        border: 1px solid #AD7926;
        border-radius: 6px;
        text-decoration: none;
        color: #8E641E;
        text-align: center;
        font-weight: 600;
        transition: .2s;
    }

    .product-button:hover {
        background: #AD7926;
        color: white;
    }

    .empty-products {
        grid-column: 1 / -1;
        background: white;
        padding: 45px 20px;
        border: 1px dashed #C18A36;
        border-radius: 12px;
        color: #795C27;
    }

    .home-testimonials {
        padding: 75px 6%;
        background: #F0E5D4;
    }

    .testimonial-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .testimonial-card {
        background: white;
        border: 1px solid #E9C98D;
        border-radius: 13px;
        padding: 25px;
    }

    .testimonial-stars {
        color: #B47C20;
        letter-spacing: 3px;
        margin-bottom: 15px;
    }

    .testimonial-text {
        font-size: 15px;
        line-height: 1.8;
        color: #594F43;
        min-height: 90px;
    }

    .testimonial-name {
        font-weight: 700;
        margin-top: 20px;
        margin-bottom: 4px;
    }

    .testimonial-label {
        font-size: 12px;
        color: #917B5B;
    }

    .empty-comments {
        grid-column: 1 / -1;
        text-align: center;
        color: #795C27;
        padding: 30px;
    }

    @media(max-width: 900px) {
        .home-hero {
            grid-template-columns: 1fr;
        }

        .hero-content {
            padding: 55px 7%;
        }

        .hero-image {
            height: 350px;
            border-radius: 0;
        }

        .product-grid,
        .testimonial-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .home-benefits {
            grid-template-columns: 1fr;
        }

        .benefit-item {
            justify-content: flex-start;
            border-right: none;
            border-bottom: 1px solid #D6B77F;
        }

        .benefit-item:last-child {
            border-bottom: none;
        }
    }

    @media(max-width: 600px) {
        .product-grid,
        .testimonial-grid {
            grid-template-columns: 1fr;
        }

        .home-products,
        .home-testimonials {
            padding: 50px 5%;
        }

        .hero-image {
            height: 270px;
        }

        .product-image {
            height: 200px;
        }
    }
</style>

<div class="customer-home">

    {{-- HERO SECTION --}}
    <section class="home-hero">

        <div class="hero-content">

            <div class="hero-eyebrow">
                Merayakan Setiap Rasa
            </div>

            <h1>
                Hadirkan Cita Rasa Istimewa di Setiap Momen.
            </h1>

            <p>
                Sajian premium khas Bali, diracik dengan bahan terbaik
                untuk melengkapi perayaan dan momen istimewa Anda.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('customer.katalog') }}" class="btn-home-gold">
                    Lihat Katalog &nbsp; →
                </a>

                <a href="https://wa.me/" target="_blank"
                   class="btn-home-outline">
                    Hubungi Kami
                </a>
            </div>

        </div>

        <div class="hero-image">

            @php
                $fotoHero = $paketUnggulan->first()?->kategori?->foto;
            @endphp

            @if($fotoHero)
                <img
                    src="{{ asset('storage/' . $fotoHero) }}"
                    alt="Catering Bliss Bali">
            @else
                <div class="product-image-placeholder">
                    Bliss Bali
                </div>
            @endif

            <div class="hero-image-label">
                Rasa Bali,<br>
                untuk momen istimewa
            </div>

        </div>

    </section>


    {{-- KEUNGGULAN LAYANAN --}}
    <section class="home-benefits">

        <div class="benefit-item">
            <div class="benefit-icon">♨</div>
            <div>
                <h5>Cita Rasa Autentik</h5>
                <p>Hidangan lezat dengan sentuhan khas Bali.</p>
            </div>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">▦</div>
            <div>
                <h5>Untuk Berbagai Acara</h5>
                <p>Pernikahan, seminar, gathering, hingga keluarga.</p>
            </div>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">✿</div>
            <div>
                <h5>Bahan Berkualitas</h5>
                <p>Mengutamakan kualitas, kesegaran dan kebersihan.</p>
            </div>
        </div>

    </section>


    {{-- PRODUK UNGGULAN --}}
    <section class="home-products" id="produk-unggulan">

        <div class="section-eyebrow">
            Pilihan Terbaik
        </div>

        <h2 class="section-heading">
            Produk Unggulan Kami
        </h2>

        <p class="section-description">
            Pilihan paket catering terbaik untuk berbagai kebutuhan acara Anda.
        </p>

        <div class="product-grid">

            @forelse($paketUnggulan as $paket)

                <article class="product-card">

                    <div class="product-image">

                        @if($paket->kategori && $paket->kategori->foto)
                            <img
                                src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                alt="{{ $paket->nama_paket }}">
                        @else
                            <div class="product-image-placeholder">
                                ✿
                            </div>
                        @endif

                    </div>

                    <div class="product-info">

                        @if($paket->kategori)
                            <span class="product-category">
                                {{ $paket->kategori->nama_kategori }}
                            </span>
                        @endif

                        <h3>
                            {{ $paket->nama_paket }}
                        </h3>

                        <p>
                            {{ $paket->deskripsi_singkat ?: 'Pilihan paket catering untuk melengkapi acara istimewa Anda.' }}
                        </p>

                        <a href="{{ route('customer.paket.detail', $paket->id) }}"
                           class="product-button">
                            Lihat Paket &nbsp; →
                        </a>

                    </div>

                </article>

            @empty

                <div class="empty-products">
                    <h4>Belum Ada Paket Catering</h4>
                    <p>
                        Paket catering akan ditampilkan di sini setelah
                        Admin menambahkan produk melalui halaman pengelolaan.
                    </p>
                </div>

            @endforelse

        </div>

    </section>


    {{-- KOMENTAR PELANGGAN --}}
    <section class="home-testimonials">

        <div class="testimonial-heading">

            <div class="section-eyebrow">
                Cerita Pelanggan
            </div>

            <h2 class="section-heading">
                Kesan Manis di Setiap Perayaan
            </h2>

            <p class="section-description">
                Kepercayaan pelanggan adalah bagian terbaik dari perjalanan kami.
            </p>

        </div>

        <div class="testimonial-grid">

            @forelse($komentarPelanggan as $komentar)

                <article class="testimonial-card">

                    <div class="testimonial-stars">
                        ★★★★★
                    </div>

                    <p class="testimonial-text">
                        “{{ $komentar->isi_komentar }}”
                    </p>

                    <div class="testimonial-name">
                        {{ $komentar->nama_pelanggan }}
                    </div>

                    <div class="testimonial-label">
                        Pelanggan Bliss Bali
                    </div>

                </article>

            @empty

                <div class="empty-comments">
                    Belum ada komentar pelanggan yang ditampilkan.
                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
