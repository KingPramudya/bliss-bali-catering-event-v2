<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Bliss Bali')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --cream: #FDF5E8;
            --peach: #F8E5C5;
            --gold: #AD7926;
            --gold-light: #DDB45E;
            --brown: #59452B;
            --black: #17130F;
            --white: #FFFFFF;
            --border: #C18A36;
            --muted: #817363;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--black);
            font-family: 'Playfair Display', serif;
        }

        /* LAYOUT UTAMA */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
    width: 329px;
    min-width: 329px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;

    background: linear-gradient(
        180deg,
        #FBE8C9 0%,
        #F9E6C8 65%,
        #FFF8ED 100%
    );

    border: 1px solid #C7A16A;
    position: relative;
    z-index: 5;
    }

        .admin-main {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
            background: var(--cream);
            position: relative;
            isolation: isolate;
        }

        /* HEADER DAN KONTEN */
        .admin-main > * {
            position: relative;
            z-index: 1;
        }

        .admin-content {
            padding: 20px 6.2% 35px;
            position: relative;
            z-index: 1;
        }

        /* JUDUL HALAMAN */
        .page-heading {
            margin-top: 0;
            margin-bottom: 28px;
            position: relative;
            min-height: 105px;
            padding-top: 5px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(28px, 3vw, 40px);
            font-weight: 700;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .page-heading p {
            font-size: 16px;
            margin: 2px 0 0;
            position: relative;
            z-index: 1;
        }

        .page-eyebrow {
            font-size: 17px;
            font-weight: 600;
        }

        /* PANEL */
        .page-panel {
            background: linear-gradient(
                120deg,
                #FDF8EF,
                #F0E2CA
            );
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 30px;
            position: relative;
            min-height: 400px;
        }

        .content-card {
            background: #F7E4C5;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            color: var(--black);
            font-weight: 700;
        }

        /* BUTTON */
        .btn-gold {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--white);
            border-radius: 5px;
            padding: 10px 22px;
            font-family: 'Playfair Display', serif;
            transition: .2s;
        }

        .btn-gold:hover {
            background: #93651E;
            border-color: #93651E;
            color: var(--white);
        }

        /* FORM */
        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 4px;
            font-family: 'Playfair Display', serif;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 .15rem rgba(173, 121, 38, .15);
        }

        /* TABLE */
        .table {
            --bs-table-bg: #FFFFFF;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            vertical-align: middle;
        }

        .table th {
            background: #F8E5C5;
            color: var(--black);
            border-color: var(--border);
        }

        .table td {
            border-color: var(--border);
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .admin-sidebar {
                width: 260px;
                min-width: 260px;
            }

            .admin-content {
                padding: 20px 25px;
            }

            .admin-main::before {
                width: 75%;
                height: 170px;
            }
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                display: block;
            }

            .admin-sidebar {
                width: 100%;
                min-width: 0;
                min-height: auto;
            }

            .admin-content {
                padding: 20px 15px;
            }

            .admin-main::before {
                width: 100%;
                height: 140px;
                right: 0;
                opacity: 0.45;
            }

            .page-heading {
                min-height: 90px;
                margin-bottom: 20px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        @include('components.admin.sidebar')
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        @include('components.admin.header')

        <div class="admin-content">
            @yield('content')
        </div>

    </main>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@stack('scripts')
</body>

@stack('scripts')

</body>
</html>
