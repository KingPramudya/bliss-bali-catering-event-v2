<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Bliss Bali</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: #FDF5E8;
            font-family: 'Poppins', sans-serif;
            color: #493D32;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1080px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 52% 48%;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #E9DCCB;
            border-radius: 15px;
            box-shadow: 0 18px 55px rgba(92, 68, 43, .12);
        }

        /* PANEL BRAND */

        .brand-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 50px;
            background: #EBD8C5;
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(151, 111, 72, .18);
            border-radius: 50%;
        }

        .brand-panel::before {
            width: 420px;
            height: 420px;
            top: -190px;
            right: -170px;
        }

        .brand-panel::after {
            width: 350px;
            height: 350px;
            bottom: -180px;
            left: -140px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            width: 100%;
            text-align: center;
        }

        .brand-logo {
            width: 265px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
            margin-bottom: 27px;
            filter: drop-shadow(0 8px 15px rgba(80, 59, 36, .08));
        }

        .brand-title {
            color: #806344;
            font-size: 31px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .brand-subtitle {
            margin-top: 9px;
            color: #927B60;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 4px;
        }

        .brand-divider {
            width: 48px;
            height: 2px;
            margin: 22px auto 0;
            background: #B58B50;
            border-radius: 5px;
        }

        .brand-caption {
            margin-top: 17px;
            color: #8C7862;
            font-size: 10px;
            letter-spacing: .5px;
        }

        /* PANEL FORM */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 65px;
            background: #FFFEFC;
        }

        .form-content {
            width: 100%;
            max-width: 365px;
        }

        .form-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            color: #98744B;
            background: #F6EBDD;
            border-radius: 12px;
            font-size: 21px;
        }

        .form-content h1 {
            margin-bottom: 9px;
            color: #493D32;
            font-size: 25px;
            font-weight: 700;
            text-align: center;
        }

        .form-description {
            margin-bottom: 37px;
            color: #929087;
            font-size: 11px;
            line-height: 1.8;
            text-align: center;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #665747;
            font-size: 11px;
            font-weight: 600;
        }

        .input-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            height: 47px;
            padding: 0 14px;
            color: #493D32;
            background: #FFFFFF;
            border: 1px solid #E8DED0;
            border-radius: 7px;
            outline: none;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            transition: .2s;
        }

        .form-group input::placeholder {
            color: #B0A99F;
            font-size: 10px;
        }

        .form-group input:focus {
            border-color: #B58B50;
            box-shadow: 0 0 0 3px rgba(181, 139, 80, .10);
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            color: #93836F;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .toggle-password:hover {
            color: #98744B;
        }

        .error {
            margin-top: 7px;
            color: #B44B4B;
            font-size: 10px;
        }

        .login-button {
            width: 100%;
            height: 47px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 28px;
            color: #FFFFFF;
            background: #806344;
            border: 1px solid #806344;
            border-radius: 7px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: .25s;
        }

        .login-button:hover {
            background: #695039;
            border-color: #695039;
            box-shadow: 0 5px 15px rgba(105, 80, 57, .16);
            transform: translateY(-1px);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .footer {
            margin-top: 28px;
            padding-top: 18px;
            color: #A49A8E;
            border-top: 1px solid #F0E9E0;
            font-size: 9px;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            body {
                padding: 18px;
            }

            .login-wrapper {
                max-width: 460px;
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .brand-panel {
                min-height: 250px;
                padding: 28px;
            }

            .brand-logo {
                width: 145px;
                margin-bottom: 10px;
            }

            .brand-title {
                font-size: 23px;
            }

            .brand-subtitle {
                font-size: 9px;
                letter-spacing: 3px;
            }

            .brand-divider,
            .brand-caption {
                display: none;
            }

            .form-panel {
                padding: 42px 30px;
            }

            .form-description {
                margin-bottom: 29px;
            }
        }

        @media (max-width: 380px) {
            .form-panel {
                padding: 35px 22px;
            }

            .brand-panel {
                min-height: 220px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- PANEL KIRI -->
    <div class="brand-panel">

        <div class="brand-content">

            <img
                src="{{ asset('images/bliss-logo.png') }}"
                alt="Bliss Bali Logo"
                class="brand-logo"
            >

            <h2 class="brand-title">Bliss Bali</h2>

            <p class="brand-subtitle">
                CATERING & EVENT
            </p>

            <div class="brand-divider"></div>

            <p class="brand-caption">
                Menghadirkan momen istimewa dalam setiap acara.
            </p>

        </div>

    </div>

    <!-- PANEL KANAN -->
    <div class="form-panel">

        <div class="form-content">

            <div class="form-icon">
                <i class="bi bi-person-lock"></i>
            </div>

            <h1>Login Admin</h1>

            <p class="form-description">
                Selamat datang kembali! Silakan masuk
                untuk mengelola Bliss Bali Catering & Event.
            </p>

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email Admin</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="Masukkan email admin"
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>

                    <div class="input-wrapper password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan kata sandi"
                        >
                            <i class="bi bi-eye" id="password-icon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    MASUK
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>

            <div class="footer">
                © {{ date('Y') }} Bliss Bali Catering & Event
            </div>

        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('password-icon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>
