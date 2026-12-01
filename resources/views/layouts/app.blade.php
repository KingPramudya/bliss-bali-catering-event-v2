<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Bliss Bali Catering & Event')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Customer -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Customer -->
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">

    @stack('styles')
</head>

<body>

    <!-- NAVBAR CUSTOMER -->
    <header class="customer-header">
        <nav class="customer-navbar">

            <!-- BRAND -->
            <a href="{{ route('customer.home') }}" class="customer-brand">
                <div class="brand-logo">
                    <span>BB</span>
                </div>

                <div class="brand-name">
                    <strong>Bliss Bali</strong>
                    <span>Catering & Event</span>
                </div>
            </a>

            <!-- MENU NAVIGASI -->
            <div class="customer-nav-menu">
                <a href="{{ route('customer.home') }}">
                    Beranda
                </a>

                <a href="{{ route('customer.katalog') }}">
                    Katalog Catering
                </a>

                <a href="#">
                    Tentang Kami
                </a>

                <a href="#">
                    Hubungi Kami
                </a>
            </div>

            <!-- AKSI NAVBAR -->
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

                <!-- WHATSAPP -->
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript Customer -->
    <script src="{{ asset('js/customer.js') }}"></script>

    @stack('scripts')

</body>
</html>
