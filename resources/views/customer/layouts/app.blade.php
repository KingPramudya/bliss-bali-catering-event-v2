<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Bliss Bali Catering & Event')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/customer.css') }}?v={{ filemtime(public_path('css/customer.css')) }}">

    <style>
        .customer-header {
            position: relative !important;
            z-index: 99999 !important;
        }

        .customer-navbar {
            position: relative !important;
            z-index: 99999 !important;
        }

        .customer-nav-menu,
        .customer-nav-actions {
            position: relative !important;
            z-index: 99999 !important;
            pointer-events: auto !important;
        }

        .customer-nav-menu a,
        .customer-cart {
            position: relative !important;
            z-index: 100000 !important;
            display: inline-flex;
            pointer-events: auto !important;
            cursor: pointer !important;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR CUSTOMER -->
    <header class="customer-header">
        <nav class="customer-navbar">

            <a href="/" class="customer-brand">
                <div class="brand-logo">
                    <span>BB</span>
                </div>

                <div class="brand-name">
                    <strong>Bliss Bali</strong>
                    <span>Catering & Event</span>
                </div>
            </a>

            <div class="customer-nav-menu">
                <a href="/">Beranda</a>
                <a href="/katalog">Katalog Catering</a>
                <a href="#">Tentang Kami</a>
                <a href="#">Hubungi Kami</a>
            </div>

            <div class="customer-nav-actions">

            @php
                $jumlahKeranjang = count(session()->get('keranjang', []));
            @endphp

            <a href="/keranjang"
            class="customer-cart"
            title="Lihat Keranjang">

                <span>🛒</span>
                <small>{{ $jumlahKeranjang }}</small>

            </a>

                <a href="#"
                   class="btn-whatsapp">
                    ☎ Konsultasi Via Whatsapp
                </a>

            </div>

        </nav>
    </header>

    <!-- KONTEN HALAMAN -->
    <main class="customer-main">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="customer-footer">
        <p>
            &copy; {{ date('Y') }} Bliss Bali Catering & Event.
            All Rights Reserved.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/customer.js') }}"></script>

    @stack('scripts')

</body>
</html>
