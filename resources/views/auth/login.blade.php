<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Bliss Bali</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e9e6df;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1100px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 55% 45%;
            background: white;
            box-shadow: 0 10px 35px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        /* PANEL KIRI */
        .brand-panel {
            position: relative;
            background: #eee5d5;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                145deg,
                rgba(255,255,255,0.3),
                rgba(139,108,62,0.12)
            );
        }

        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .brand-logo {
            width: 280px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
            margin-bottom: 25px;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #80643d;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            font-size: 12px;
            letter-spacing: 4px;
            color: #8c795d;
            margin-top: 10px;
        }

        .ornament {
            position: absolute;
            width: 180px;
            opacity: 0.5;
            pointer-events: none;
        }

        .ornament-top {
            top: -35px;
            right: -35px;
            transform: rotate(180deg);
        }

        .ornament-bottom {
            bottom: -35px;
            left: -35px;
        }

        /* PANEL KANAN */
        .form-panel {
            background: #fffdfb;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 55px 45px;
        }

        .form-content {
            width: 100%;
            max-width: 350px;
        }

        .form-content h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            font-size: 32px;
            color: #25211c;
            margin-bottom: 55px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #51483c;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 45px;
            border: 1px solid #e8d5b6;
            background: transparent;
            padding: 0 13px;
            font-family: 'Poppins', sans-serif;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #a8844d;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #776b5a;
            font-size: 12px;
        }

        .error {
            color: #c0392b;
            font-size: 11px;
            margin-top: 6px;
        }

        .login-button {
            width: 100%;
            height: 46px;
            margin-top: 10px;
            border: none;
            background: #17130f;
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 13px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #80643d;
        }

        .footer {
            text-align: center;
            margin-top: 18px;
            font-family: 'Playfair Display', serif;
            font-size: 11px;
            color: #776b5a;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 460px;
            }

            .brand-panel {
                min-height: 240px;
                padding: 25px;
            }

            .brand-logo {
                width: 150px;
                margin-bottom: 10px;
            }

            .brand-title {
                font-size: 23px;
            }

            .form-panel {
                padding: 40px 30px;
            }

            .form-content h1 {
                margin-bottom: 35px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- PANEL KIRI -->
    <div class="brand-panel">

        <img src="{{ asset('images/bali-landscape.png') }}"
             class="ornament ornament-top"
             alt="Ornamen Bliss Bali">

        <div class="brand-content">

            <img src="{{ asset('images/bliss-logo.png') }}"
                 alt="Bliss Bali Logo"
                 class="brand-logo">

            <h2 class="brand-title">Bliss Bali</h2>

            <p class="brand-subtitle">
                CATERING & EVENT
            </p>

        </div>

        <img src="{{ asset('images/bali-landscape.png') }}"
             class="ornament ornament-bottom"
             alt="Ornamen Bliss Bali">

    </div>

    <!-- PANEL KANAN -->
    <div class="form-panel">

        <div class="form-content">

            <h1>Login Admin</h1>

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
                        placeholder="Masukkan email admin"
                    >

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Masukkan kata sandi"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                            aria-label="Tampilkan kata sandi"
                        >
                            ◉
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    MASUK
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

        password.type = password.type === 'password'
            ? 'text'
            : 'password';
    }
</script>

</body>
</html>
