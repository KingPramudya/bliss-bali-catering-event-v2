
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Bliss Bali Catering & Event')</title>

    {{-- GOOGLE FONTS --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- CUSTOMER CSS --}}
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}?v={{ filemtime(public_path('css/customer.css')) }}">

    <style>
        /* GLOBAL FONT */
        .customer-main,
        .customer-main p,
        .customer-main span,
        .customer-main a,
        .customer-main button,
        .customer-main input,
        .customer-main textarea,
        .customer-main select,
        .customer-main label,
        .customer-footer,
        .customer-header {
            font-family: 'DM Sans', sans-serif;
        }

        .customer-main h1,
        .customer-main h2,
        .customer-main h3,
        .customer-main h4,
        .customer-main h5,
        .customer-main h6 {
            font-family: 'Cormorant Garamond', serif;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 105px;
        }

        /* NAVBAR */

        .customer-header {
            position: sticky;
            top: 0;
            z-index: 9999;
            width: 100%;
            background: rgba(255, 252, 247, .97);
            border-bottom: 1px solid #E8DED0;
            backdrop-filter: blur(14px);
        }

        .customer-navbar {
            min-height: 88px;
            max-width: 1600px;
            margin: 0 auto;
            padding: 13px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .customer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            text-decoration: none;
            color: #29251F;
        }

        .brand-logo {
            width: 53px;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #B89562;
            border-radius: 50%;
            color: #927044;
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -2px;
        }

        .brand-name {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }

        .brand-name strong {
            font-family: 'Cormorant Garamond', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .brand-name span {
            color: #918477;
            font-size: 10px;
            letter-spacing: 1.2px;
        }

        .customer-nav-menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(18px, 3vw, 42px);
        }

        .customer-nav-menu a {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 10px 0;
            color: #70553D;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
        }

        .customer-nav-menu a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 3px;
            width: 0;
            height: 1px;
            background: #B89562;
            transition: width .25s ease;
        }

        .customer-nav-menu a:hover {
            color: #927044;
        }

        .customer-nav-menu a:hover::after {
            width: 100%;
        }

        .customer-nav-actions {
            display: flex;
            align-items: center;
            gap: 17px;
            flex-shrink: 0;
        }

        .customer-cart {
            position: relative;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #E8DED0;
            border-radius: 50%;
            color: #70553D;
            font-size: 18px;
            text-decoration: none;
            transition: .2s;
        }

        .customer-cart:hover {
            color: #927044;
            background: #F8F3EA;
        }

        .customer-cart small {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #FFFCF7;
            border-radius: 50%;
            background: #B89562;
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 9px;
        }

        .btn-whatsapp {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border: 1px solid #70553D;
            border-radius: 5px;
            background: #70553D;
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            transition: .25s;
        }

        .btn-whatsapp:hover {
            background: #927044;
            border-color: #927044;
            color: white;
            transform: translateY(-2px);
        }

        /* FOOTER */

        .customer-footer {
            position: relative;
            overflow: hidden;
            background: #302820;
            color: #E8DCCB;
            font-family: 'DM Sans', sans-serif;
        }

        .footer-main {
            max-width: 1400px;
            margin: 0 auto;
            padding: 65px 6% 45px;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 55px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .footer-brand-logo {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #B89562;
            border-radius: 50%;
            color: #D9B982;
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 700;
        }

        .footer-brand-name strong {
            display: block;
            color: #F8F3EA;
            font-family: 'Cormorant Garamond', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .footer-brand-name span {
            color: #C5B59F;
            font-size: 9px;
            letter-spacing: 1.5px;
        }

        .footer-description {
            max-width: 340px;
            color: #C4B9AA;
            font-size: 11px;
            line-height: 1.9;
        }

        .footer-heading {
            margin-bottom: 20px;
            color: #D9B982;
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 600;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            width: fit-content;
            color: #C4B9AA;
            font-size: 11px;
            text-decoration: none;
            transition: .2s;
        }

        .footer-links a:hover {
            color: #D9B982;
            transform: translateX(3px);
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
            color: #C4B9AA;
            font-size: 11px;
            line-height: 1.7;
        }

        .footer-contact-item i {
            margin-top: 2px;
            color: #D9B982;
            font-size: 14px;
        }

        .footer-bottom {
            padding: 20px 6%;
            border-top: 1px solid rgba(232, 220, 203, .15);
            text-align: center;
            color: #AFA293;
            font-size: 9px;
            letter-spacing: .3px;
        }

        .footer-bottom p {
            margin: 0;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .customer-navbar {
                gap: 15px;
                padding-left: 3%;
                padding-right: 3%;
            }

            .customer-nav-menu {
                gap: 17px;
            }

            .customer-nav-menu a {
                font-size: 11px;
            }

            .btn-whatsapp {
                padding: 11px 13px;
                font-size: 10px;
            }
        }

        @media (max-width: 850px) {
            .customer-navbar {
                flex-wrap: wrap;
                justify-content: space-between;
                padding: 14px 5%;
            }

            .customer-nav-menu {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 10px 25px;
            }

            .customer-nav-actions {
                margin-left: auto;
            }

            .footer-main {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }

            .footer-about {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 520px) {
            .customer-navbar {
                min-height: auto;
                gap: 12px;
            }

            .brand-logo {
                width: 43px;
                height: 43px;
                font-size: 21px;
            }

            .brand-name strong {
                font-size: 21px;
            }

            .brand-name span {
                font-size: 9px;
            }

            .customer-nav-menu {
                justify-content: flex-start;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding: 4px 0 8px;
                gap: 22px;
            }

            .customer-nav-menu a {
                font-size: 10px;
            }

            .customer-nav-actions {
                gap: 10px;
            }

            .btn-whatsapp {
                padding: 10px 11px;
                font-size: 9px;
            }

            .customer-cart {
                width: 35px;
                height: 35px;
            }

            .footer-main {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 45px 7% 35px;
            }

            .footer-about {
                grid-column: auto;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR CUSTOMER --}}
    <header class="customer-header">
        <nav class="customer-navbar">

            <a href="{{ route('customer.home') }}" class="customer-brand">
                <div class="brand-logo">BB</div>

                <div class="brand-name">
                    <strong>Bliss Bali</strong>
                    <span>CATERING & EVENT</span>
                </div>
            </a>

            <div class="customer-nav-menu">
                <a href="{{ route('customer.home') }}">Beranda</a>
                <a href="{{ route('customer.katalog') }}">Katalog Catering</a>
                <a href="{{ route('customer.home') }}#tentang-kami">Tentang Kami</a>
                <a href="{{ route('customer.home') }}#hubungi-kami">Hubungi Kami</a>
            </div>

            <div class="customer-nav-actions">

                @php
                    $jumlahKeranjang = count(session()->get('keranjang', []));
                    $nomorWhatsAppBliss = '6287851050781';
                    $pesanWhatsAppBliss = 'Halo Admin Bliss Bali, saya ingin berkonsultasi mengenai layanan catering dan event.';
                @endphp

                <a href="{{ url('/keranjang') }}"
                   class="customer-cart"
                   title="Lihat Keranjang"
                   aria-label="Lihat Keranjang">

                    <i class="bi bi-bag"></i>
                    <small>{{ $jumlahKeranjang }}</small>

                </a>

                <a href="https://wa.me/{{ $nomorWhatsAppBliss }}?text={{ rawurlencode($pesanWhatsAppBliss) }}"
                   class="btn-whatsapp"
                   target="_blank"
                   rel="noopener noreferrer">

                    <i class="bi bi-whatsapp"></i>
                    Konsultasi WhatsApp

                </a>

            </div>

        </nav>
    </header>

    {{-- KONTEN HALAMAN --}}
    <main class="customer-main">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="customer-footer">

        <div class="footer-main">

            <div class="footer-about">

                <div class="footer-brand">
                    <div class="footer-brand-logo">BB</div>

                    <div class="footer-brand-name">
                        <strong>Bliss Bali</strong>
                        <span>CATERING & EVENT</span>
                    </div>
                </div>

                <p class="footer-description">
                    Menghadirkan sajian premium dengan sentuhan cita rasa
                    khas Bali untuk melengkapi berbagai perayaan dan
                    momen istimewa Anda.
                </p>

            </div>

            <div>
                <h5 class="footer-heading">Navigasi</h5>

                <div class="footer-links">
                    <a href="{{ route('customer.home') }}">Beranda</a>
                    <a href="{{ route('customer.katalog') }}">Katalog Catering</a>
                    <a href="{{ route('customer.home') }}#tentang-kami">Tentang Kami</a>
                    <a href="{{ route('customer.home') }}#hubungi-kami">Hubungi Kami</a>
                </div>
            </div>

            <div>
                <h5 class="footer-heading">Hubungi Kami</h5>

                <div class="footer-contact-item">
                    <i class="bi bi-whatsapp"></i>
                    <span>WhatsApp Bliss Bali</span>
                </div>

                <div class="footer-contact-item">
                    <i class="bi bi-chat-heart"></i>
                    <span>Konsultasi catering dan kebutuhan acara Anda.</span>
                </div>

                <div class="footer-links">
                    <a href="https://wa.me/{{ $nomorWhatsAppBliss }}?text={{ rawurlencode($pesanWhatsAppBliss) }}"
                       target="_blank"
                       rel="noopener noreferrer">
                        Mulai Konsultasi <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; {{ date('Y') }} Bliss Bali Catering & Event.
                All Rights Reserved.
            </p>
        </div>

    </footer>

    {{-- JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/customer.js') }}"></script>

    @stack('scripts')

</body>
</html>
