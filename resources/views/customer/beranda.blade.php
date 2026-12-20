@extends('customer.layouts.app')

@section('title', 'Beranda - Bliss Bali Catering & Event')

@section('content')

@php
    $nomorWhatsApp = '6287851050781';
    $pesanWhatsApp = 'Halo Admin Bliss Bali, saya ingin berkonsultasi mengenai layanan catering dan event.';
@endphp

<style>
    .bliss-home {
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
        font-family: 'Poppins', sans-serif;
        overflow: hidden;
    }

    .bliss-home * {
        box-sizing: border-box;
    }

    .bliss-home a {
        text-decoration: none;
    }

    /* HERO */
    .bliss-hero {
        min-height: 590px;
        display: grid;
        grid-template-columns: 43% 57%;
        background: var(--ivory);
        align-items: stretch;
    }

    .bliss-hero-content {
        padding: 95px 35px 85px 11%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    .bliss-eyebrow {
        color: var(--terracotta);
        text-transform: uppercase;
        letter-spacing: 3px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .bliss-hero h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(40px, 4.3vw, 64px);
        line-height: 1.12;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 23px;
    }

    .bliss-hero h1 span {
        color: var(--terracotta);
        font-style: italic;
    }

    .bliss-hero-description {
        font-size: 14px;
        line-height: 1.95;
        color: var(--muted);
        max-width: 440px;
        margin-bottom: 30px;
    }

    .bliss-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .bliss-btn-primary,
    .bliss-btn-outline {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 14px 24px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 600;
        transition: .25s ease;
    }

    .bliss-btn-primary {
        background: var(--olive);
        color: white;
        border: 1px solid var(--olive);
    }

    .bliss-btn-primary:hover {
        background: var(--terracotta);
        border-color: var(--terracotta);
        color: white;
        transform: translateY(-2px);
    }

    .bliss-btn-outline {
        color: var(--olive);
        border: 1px solid var(--olive);
    }

    .bliss-btn-outline:hover {
        background: var(--olive);
        color: white;
    }

    .bliss-hero-image {
        position: relative;
        min-height: 590px;
        overflow: hidden;
    }

    .bliss-hero-image img {
        width: 100%;
        height: 100%;
        position: absolute;
        inset: 0;
        object-fit: cover;
        object-position: center;
    }

    .bliss-hero-image::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            90deg,
            rgba(35, 43, 31, .12),
            transparent 45%,
            rgba(35, 43, 31, .12)
        );
    }

    .bliss-image-caption {
        position: absolute;
        z-index: 2;
        bottom: 30px;
        right: 35px;
        color: white;
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 20px;
        text-shadow: 0 2px 10px rgba(0,0,0,.45);
    }

    /* INTRO STRIP */
    .bliss-intro-strip {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        background: var(--olive);
        color: white;
        padding: 27px 8%;
    }

    .bliss-intro-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 13px;
        padding: 8px 15px;
        border-right: 1px solid rgba(255,255,255,.2);
    }

    .bliss-intro-item:last-child {
        border-right: none;
    }

    .bliss-intro-symbol {
        color: #D8BD8B;
        font-size: 25px;
    }

    .bliss-intro-item strong {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .bliss-intro-item small {
        display: block;
        font-size: 10px;
        color: rgba(255,255,255,.7);
    }

    /* SECTION GLOBAL */
    .bliss-section {
        padding: 90px 8%;
    }

    .bliss-section-heading {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 45px;
    }

    .bliss-section-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(30px, 3vw, 43px);
        color: var(--olive);
        font-weight: 600;
        line-height: 1.2;
        margin: 0 0 15px;
    }

    .bliss-section-heading p {
        color: var(--muted);
        font-size: 13px;
        line-height: 1.9;
        margin: 0;
    }

    /* PACKAGES */
    .bliss-packages {
        background: var(--ivory);
    }

    .bliss-package-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .bliss-package-card {
        background: #fff;
        border: 1px solid #E8E0D1;
        transition: .3s ease;
        overflow: hidden;
    }

    .bliss-package-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 35px rgba(57,70,56,.12);
    }

    .bliss-package-image {
        height: 240px;
        overflow: hidden;
        background: var(--cream);
    }

    .bliss-package-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .bliss-package-card:hover .bliss-package-image img {
        transform: scale(1.05);
    }

    .bliss-package-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--terracotta);
        font-size: 42px;
    }

    .bliss-package-content {
        padding: 24px;
    }

    .bliss-package-category {
        display: inline-block;
        background: #F2E9DC;
        color: var(--terracotta);
        padding: 6px 11px;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .5px;
        margin-bottom: 13px;
    }

    .bliss-package-content h3 {
        font-family: 'Playfair Display', serif;
        color: var(--olive);
        font-size: 23px;
        font-weight: 600;
        margin: 0 0 10px;
    }

    .bliss-package-content p {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.8;
        min-height: 44px;
        margin-bottom: 20px;
    }

    .bliss-package-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #EAE3D8;
        padding-top: 15px;
        color: var(--olive);
        font-size: 11px;
        font-weight: 600;
    }

    .bliss-package-link:hover {
        color: var(--terracotta);
    }

    .bliss-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 45px 20px;
        background: white;
        border: 1px dashed var(--gold);
        color: var(--muted);
        font-size: 13px;
    }

    .bliss-all-packages {
        text-align: center;
        margin-top: 40px;
    }

    /* EXPERIENCE */
    .bliss-experience {
        background: var(--cream);
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 65px;
    }

    .bliss-experience-content .bliss-eyebrow {
        margin-bottom: 15px;
    }

    .bliss-experience-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 3.4vw, 47px);
        line-height: 1.2;
        color: var(--olive);
        margin: 0 0 20px;
    }

    .bliss-experience-content p {
        font-size: 13px;
        line-height: 2;
        color: var(--muted);
        margin-bottom: 25px;
    }

    .bliss-experience-points {
        display: grid;
        gap: 13px;
        margin-bottom: 28px;
    }

    .bliss-experience-point {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--brown);
        font-size: 12px;
    }

    .bliss-check {
        width: 23px;
        height: 23px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--olive);
        color: white;
        font-size: 11px;
        flex-shrink: 0;
    }

    .bliss-experience-art {
        min-height: 390px;
        background:
            linear-gradient(rgba(57,70,56,.13), rgba(57,70,56,.13)),
            url("{{ asset('images/beranda-1.png') }}") center / cover;
        position: relative;
    }

    .bliss-experience-art::after {
        content: "Bliss Bali Catering & Event";
        position: absolute;
        bottom: 20px;
        left: 20px;
        background: var(--ivory);
        color: var(--olive);
        padding: 13px 18px;
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 15px;
    }

    /* EVENT TYPES */
    .bliss-event-types {
        background: var(--olive);
        color: white;
    }

    .bliss-event-types .bliss-section-heading h2 {
        color: white;
    }

    .bliss-event-types .bliss-section-heading p {
        color: rgba(255,255,255,.7);
    }

    .bliss-event-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }

    .bliss-event-card {
        min-height: 175px;
        padding: 27px 20px;
        border: 1px solid rgba(255,255,255,.2);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        transition: .3s;
    }

    .bliss-event-card:hover {
        background: rgba(255,255,255,.08);
        border-color: var(--gold);
        transform: translateY(-5px);
    }

    .bliss-event-number {
        font-family: 'Playfair Display', serif;
        color: var(--gold);
        font-size: 27px;
        margin-bottom: 18px;
    }

    .bliss-event-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 19px;
        font-weight: 500;
        margin: 0 0 8px;
    }

    .bliss-event-card p {
        color: rgba(255,255,255,.65);
        font-size: 10px;
        line-height: 1.7;
        margin: 0;
    }

    /* TESTIMONIAL */
    .bliss-testimonials {
        background: #F7F3EA;
    }

    .bliss-testimonial-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .bliss-testimonial-card {
        background: white;
        padding: 27px;
        border-bottom: 3px solid var(--gold);
    }

    .bliss-stars {
        color: var(--terracotta);
        letter-spacing: 3px;
        font-size: 13px;
        margin-bottom: 17px;
    }

    .bliss-testimonial-card blockquote {
        color: var(--brown);
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        font-style: italic;
        line-height: 1.7;
        margin: 0 0 22px;
    }

    .bliss-testimonial-card strong {
        display: block;
        color: var(--olive);
        font-size: 12px;
    }

    .bliss-testimonial-card small {
        color: var(--muted);
        font-size: 10px;
    }

    .bliss-empty-comments {
        grid-column: 1 / -1;
        text-align: center;
        color: var(--muted);
        padding: 30px;
    }

    /* CONTACT */
    .bliss-contact {
        padding: 85px 8%;
        text-align: center;
        background: var(--cream);
    }

    .bliss-contact-inner {
        max-width: 700px;
        margin: auto;
    }

    .bliss-contact h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 3.5vw, 46px);
        color: var(--olive);
        line-height: 1.2;
        margin: 0 0 17px;
    }

    .bliss-contact p {
        color: var(--muted);
        font-size: 13px;
        line-height: 1.9;
        margin-bottom: 27px;
    }

    /* REVEAL */
    .bliss-reveal {
        opacity: 0;
        transform: translateY(25px);
        transition: opacity .7s ease, transform .7s ease;
    }

    .bliss-reveal.bliss-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .bliss-reveal {
            opacity: 1;
            transform: none;
            transition: none;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 1000px) {
        .bliss-hero {
            grid-template-columns: 1fr 1fr;
        }

        .bliss-hero-content {
            padding-left: 8%;
        }

        .bliss-package-grid,
        .bliss-testimonial-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bliss-event-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .bliss-experience {
            gap: 35px;
        }
    }

    @media(max-width: 700px) {
        .bliss-hero {
            grid-template-columns: 1fr;
        }

        .bliss-hero-content {
            padding: 65px 7%;
        }

        .bliss-hero-image {
            min-height: 340px;
        }

        .bliss-intro-strip {
            grid-template-columns: 1fr;
            padding: 15px 8%;
        }

        .bliss-intro-item {
            justify-content: flex-start;
            border-right: none;
            border-bottom: 1px solid rgba(255,255,255,.2);
            padding: 15px 5px;
        }

        .bliss-intro-item:last-child {
            border-bottom: none;
        }

        .bliss-section {
            padding: 65px 6%;
        }

        .bliss-package-grid,
        .bliss-testimonial-grid {
            grid-template-columns: 1fr;
        }

        .bliss-experience {
            grid-template-columns: 1fr;
        }

        .bliss-experience-art {
            min-height: 300px;
            order: -1;
        }

        .bliss-event-grid {
            grid-template-columns: 1fr 1fr;
        }

        .bliss-contact {
            padding: 65px 7%;
        }
    }

    @media(max-width: 420px) {
        .bliss-event-grid {
            grid-template-columns: 1fr;
        }

        .bliss-hero h1 {
            font-size: 39px;
        }

        .bliss-hero-image {
            min-height: 270px;
        }
    }
</style>

<div class="bliss-home">

    {{-- HERO --}}
    <section class="bliss-hero">
        <div class="bliss-hero-content">
            <div class="bliss-eyebrow">Bliss Bali Catering & Event</div>

            <h1>
                Sajian Istimewa,<br>
                <span>Momen Berharga.</span>
            </h1>

            <p class="bliss-hero-description">
                Menghadirkan pengalaman kuliner dan layanan catering
                untuk melengkapi setiap perayaan istimewa Anda,
                dengan sentuhan cita rasa khas Bali.
            </p>

            <div class="bliss-hero-actions">
                <a href="{{ route('customer.katalog') }}" class="bliss-btn-primary">
                    Jelajahi Katalog &nbsp; →
                </a>

                <a
                    href="https://wa.me/{{ $nomorWhatsApp }}?text={{ rawurlencode($pesanWhatsApp) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="bliss-btn-outline">
                    Konsultasi
                </a>
            </div>
        </div>

        <div class="bliss-hero-image">
            <img
                src="{{ asset('images/beranda-1.png') }}"
                alt="Hidangan buffet Bliss Bali Catering & Event">
            <div class="bliss-image-caption">
                A taste of Bali, made for every occasion.
            </div>
        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="bliss-intro-strip">
        <div class="bliss-intro-item">
            <div class="bliss-intro-symbol">✿</div>
            <div>
                <strong>Cita Rasa Khas Bali</strong>
                <small>Sentuhan rasa yang berkesan</small>
            </div>
        </div>

        <div class="bliss-intro-item">
            <div class="bliss-intro-symbol">◇</div>
            <div>
                <strong>Berbagai Acara</strong>
                <small>Untuk momen kecil hingga besar</small>
            </div>
        </div>

        <div class="bliss-intro-item">
            <div class="bliss-intro-symbol">♧</div>
            <div>
                <strong>Pelayanan Terbaik</strong>
                <small>Perhatian pada setiap detail</small>
            </div>
        </div>
    </section>

    {{-- PAKET UNGGULAN --}}
    <section class="bliss-section bliss-packages" id="produk-unggulan">
        <div class="bliss-section-heading bliss-reveal">
            <div class="bliss-eyebrow">Our Selection</div>
            <h2>Pilihan Sajian untuk Setiap Perayaan</h2>
            <p>
                Temukan pilihan paket catering yang dapat melengkapi
                berbagai kebutuhan acara Anda.
            </p>
        </div>

        <div class="bliss-package-grid">
            @forelse($paketUnggulan as $paket)
                <article class="bliss-package-card bliss-reveal">
                    <div class="bliss-package-image">
                        @if($paket->kategori && $paket->kategori->foto)
                            <img
                                src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                alt="{{ $paket->nama_paket }}">
                        @else
                            <div class="bliss-package-placeholder">✿</div>
                        @endif
                    </div>

                    <div class="bliss-package-content">
                        @if($paket->kategori)
                            <span class="bliss-package-category">
                                {{ $paket->kategori->nama_kategori }}
                            </span>
                        @endif

                        <h3>{{ $paket->nama_paket }}</h3>

                        <p>
                            {{ $paket->deskripsi_singkat ?: 'Pilihan paket catering untuk melengkapi acara istimewa Anda.' }}
                        </p>

                        <a
                            href="{{ route('customer.paket.detail', $paket->id) }}"
                            class="bliss-package-link">
                            <span>Jelajahi Paket</span>
                            <span>→</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="bliss-empty">
                    <h4>Belum Ada Paket Catering</h4>
                    <p>
                        Paket catering akan ditampilkan setelah Admin
                        menambahkan produk melalui halaman pengelolaan.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="bliss-all-packages">
            <a href="{{ route('customer.katalog') }}" class="bliss-btn-primary">
                Lihat Semua Katalog &nbsp; →
            </a>
        </div>
    </section>

    {{-- TENTANG BLISS BALI --}}
    <section class="bliss-section bliss-experience" id="tentang-kami">
        <div class="bliss-experience-content bliss-reveal">
            <div class="bliss-eyebrow">The Bliss Experience</div>

            <h2>Lebih dari Sekadar Sajian di Atas Meja.</h2>

            <p>
                Bliss Bali Catering & Event hadir untuk menjadi bagian
                dari momen berharga Anda. Kami menghadirkan pilihan
                sajian dan layanan catering untuk berbagai kebutuhan
                perayaan, dengan perhatian pada cita rasa dan kualitas.
            </p>

            <div class="bliss-experience-points">
                <div class="bliss-experience-point">
                    <span class="bliss-check">✓</span>
                    <span>Pilihan sajian untuk berbagai kebutuhan acara</span>
                </div>

                <div class="bliss-experience-point">
                    <span class="bliss-check">✓</span>
                    <span>Sentuhan kuliner dengan nuansa khas Bali</span>
                </div>

                <div class="bliss-experience-point">
                    <span class="bliss-check">✓</span>
                    <span>Perhatian terhadap kebutuhan setiap perayaan</span>
                </div>
            </div>

            <a href="{{ route('customer.katalog') }}" class="bliss-btn-primary">
                Kenali Pilihan Kami &nbsp; →
            </a>
        </div>

        <div class="bliss-experience-art bliss-reveal"></div>
    </section>

    {{-- JENIS ACARA --}}
    <section class="bliss-section bliss-event-types">
        <div class="bliss-section-heading bliss-reveal">
            <div class="bliss-eyebrow">Made for Your Moments</div>
            <h2>Untuk Setiap Momen yang Berarti</h2>
            <p>
                Berbagai kesempatan istimewa layak dirayakan
                dengan sajian dan pelayanan yang tepat.
            </p>
        </div>

        <div class="bliss-event-grid">
            <article class="bliss-event-card bliss-reveal">
                <div class="bliss-event-number">01</div>
                <h3>Family Celebration</h3>
                <p>Perayaan keluarga dan momen kebersamaan.</p>
            </article>

            <article class="bliss-event-card bliss-reveal">
                <div class="bliss-event-number">02</div>
                <h3>Balinese Ceremony</h3>
                <p>Upacara dan kegiatan adat dengan nuansa Bali.</p>
            </article>

            <article class="bliss-event-card bliss-reveal">
                <div class="bliss-event-number">03</div>
                <h3>Corporate Event</h3>
                <p>Gathering, seminar, dan acara perusahaan.</p>
            </article>

            <article class="bliss-event-card bliss-reveal">
                <div class="bliss-event-number">04</div>
                <h3>Special Occasion</h3>
                <p>Grand opening dan berbagai perayaan lainnya.</p>
            </article>
        </div>
    </section>

    {{-- KOMENTAR PELANGGAN --}}
    <section class="bliss-section bliss-testimonials">
        <div class="bliss-section-heading bliss-reveal">
            <div class="bliss-eyebrow">Customer Stories</div>
            <h2>Kesan Baik dari Setiap Perayaan</h2>
            <p>
                Kepercayaan dan pengalaman pelanggan menjadi bagian
                penting dalam perjalanan Bliss Bali.
            </p>
        </div>

        <div class="bliss-testimonial-grid">
            @forelse($komentarPelanggan as $komentar)
                <article class="bliss-testimonial-card bliss-reveal">
                    <div class="bliss-stars">★★★★★</div>

                    <blockquote>
                        “{{ $komentar->isi_komentar }}”
                    </blockquote>

                    <strong>{{ $komentar->nama_pelanggan }}</strong>
                    <small>Pelanggan Bliss Bali</small>
                </article>
            @empty
                <div class="bliss-empty-comments">
                    Belum ada komentar pelanggan yang ditampilkan.
                </div>
            @endforelse
        </div>
    </section>

    {{-- HUBUNGI KAMI --}}
    <section class="bliss-contact" id="hubungi-kami">
        <div class="bliss-contact-inner bliss-reveal">
            <div class="bliss-eyebrow">Let's Celebrate Together</div>

            <h2>Mari Ciptakan Momen yang Tak Terlupakan.</h2>

            <p>
                Punya rencana acara atau ingin mengetahui pilihan paket
                catering kami? Hubungi tim Bliss Bali untuk berkonsultasi.
            </p>

            <a
                href="https://wa.me/{{ $nomorWhatsApp }}?text={{ rawurlencode($pesanWhatsApp) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="bliss-btn-primary">
                Hubungi Kami via WhatsApp &nbsp; →
            </a>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const elements = document.querySelectorAll('.bliss-reveal');

    if (!('IntersectionObserver' in window)) {
        elements.forEach(function (element) {
            element.classList.add('bliss-visible');
        });
        return;
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('bliss-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -30px 0px'
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });
});
</script>

@endsection
