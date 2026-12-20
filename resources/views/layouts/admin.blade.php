
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Bliss Bali')</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

            --admin-font: 'Poppins', sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        /* GLOBAL FONT ADMIN */
        html,
        body {
            margin: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: var(--admin-font) !important;
        }

        body,
        body * {
            font-family: var(--admin-font);
        }

        body {
            background: var(--cream);
            color: var(--black);
        }

        /* SIDEBAR DAN MAIN LAYOUT */
        .admin-wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR TETAP DI TEMPAT */
        .admin-sidebar {
            width: 329px;
            min-width: 329px;
            height: 100vh;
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
            top: 0;

            overflow-y: auto;
            overflow-x: hidden;

            z-index: 5;
            flex-shrink: 0;
        }

        /* MAIN CONTENT */
        .admin-main {
            flex: 1;
            min-width: 0;
            height: 100vh;
            background: var(--cream);
            position: relative;
            isolation: isolate;

            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* HEADER TETAP DI ATAS */
        .admin-header {
            flex-shrink: 0;
            position: relative;
            top: 0;
            z-index: 30;
            background: var(--cream);
        }

        .admin-main > * {
            position: relative;
            z-index: 1;
        }

        /* AREA KONTEN YANG DI-SCROLL */
        .admin-content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0 6.2% 35px;
            position: relative;
            z-index: 1;
            scrollbar-width: thin;
            scrollbar-color: #C18A36 #FDF5E8;
            font-family: var(--admin-font) !important;
        }

        .admin-content::-webkit-scrollbar {
            width: 8px;
        }

        .admin-content::-webkit-scrollbar-track {
            background: #FDF5E8;
        }

        .admin-content::-webkit-scrollbar-thumb {
            background: #C18A36;
            border-radius: 10px;
        }

        .admin-content::-webkit-scrollbar-thumb:hover {
            background: #AD7926;
        }

        /* JUDUL HALAMAN */
        .page-heading {
            margin-top: 0;
            margin-bottom: 28px;
            position: sticky;
            top: 0;
            z-index: 20;
            min-height: 105px;
            padding: 20px 0 15px;
            background: var(--cream);
            font-family: var(--admin-font) !important;
        }

        .page-heading h1,
        .page-heading h2,
        .page-heading h3,
        .page-title {
            font-family: var(--admin-font) !important;
            font-weight: 700;
        }

        .page-heading h1 {
            color: var(--black);
            font-size: clamp(28px, 3vw, 40px);
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .page-heading p {
            font-family: var(--admin-font) !important;
            font-size: 14px;
            margin: 2px 0 0;
            position: relative;
            z-index: 1;
        }

        .page-eyebrow {
            font-family: var(--admin-font) !important;
            font-size: 12px;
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
            color: var(--black) !important;
        }

        /* BUTTON */
        .btn,
        button,
        .btn-gold {
            font-family: var(--admin-font) !important;
        }

        .btn-gold {
            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--white);
            border-radius: 5px;
            padding: 10px 22px;
            transition: .2s;
        }

        .btn-gold:hover {
            background: #93651E;
            border-color: #93651E;
            color: var(--white);
        }

        /* FORM */
        input,
        select,
        textarea,
        label,
        .form-control,
        .form-select,
        .form-label {
            font-family: var(--admin-font) !important;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 4px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 .15rem rgba(173, 121, 38, .15);
        }

        /* TABLE */
        .table {
            --bs-table-bg: #FFFFFF;
            font-family: var(--admin-font) !important;
            font-size: 13px;
            vertical-align: middle;
        }

        .table th,
        .table td {
            font-family: var(--admin-font) !important;
        }

        .table th {
            background: #F8E5C5;
            color: var(--black);
            border-color: var(--border);
            font-weight: 600;
        }

        .table td {
            border-color: var(--border);
        }

        /* TABLET */
        @media (max-width: 992px) {
            .admin-sidebar {
                width: 260px;
                min-width: 260px;
            }

            .admin-content {
                padding: 0 25px 35px;
            }

            .admin-main::before {
                width: 75%;
                height: 170px;
            }
        }

        /* MOBILE */
        @media (max-width: 768px) {
            html,
            body {
                height: auto;
                min-height: 100%;
                overflow: auto;
            }

            .admin-wrapper {
                display: block;
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }

            .admin-sidebar {
                position: relative;
                top: auto;
                width: 100%;
                min-width: 0;
                height: auto;
                min-height: auto;
                overflow: visible;
            }

            .admin-main {
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }

            .admin-header {
                position: relative;
            }

            .admin-content {
                flex: none;
                min-height: auto;
                overflow: visible;
                padding: 0 15px 35px;
            }

            .page-heading {
                position: relative;
                top: auto;
                min-height: 90px;
                margin-bottom: 20px;
                padding-top: 20px;
            }

            .admin-main::before {
                width: 100%;
                height: 140px;
                right: 0;
                opacity: 0.45;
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

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('scripts')

</body>
</html>
