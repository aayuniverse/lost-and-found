<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TemuBarang UMRAH</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #173778;
            --blue: #1b4d91;
            --yellow: #ffd20a;
            --white: #fffdfd;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', Arial, sans-serif;
            color: white;
            background: linear-gradient(180deg, #213d88 0%, #102a4a 45%, #183b60 100%);
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 75px 0 0;
            background: url('{{ asset("images/background-batik.png") }}') center / cover no-repeat;
            opacity: .38;
            z-index: -1;
        }

        /* HEADER */
        .site-header {
            height: 75px;
            padding: 10px 5%;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            color: white;
            text-decoration: none;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-name {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 1.5px;
        }

        .brand-tagline {
            margin-top: 4px;
            color: #fff000;
            font-size: 8px;
            font-weight: 500;
            line-height: 1.35;
            letter-spacing: .5px;
        }

        /* AREA LOGIN */
        .login-wrapper {
            width: 100%;
            min-height: calc(100vh - 75px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 20px 35px;
        }

        /* CARD LOGIN */
        .login-panel {
            width: 100%;
            max-width: 365px;
            position: relative;
            padding: 68px 25px 22px;
            border: 1.5px solid rgba(255, 255, 255, .75);
            border-radius: 12px;
            background: linear-gradient(
                115deg,
                rgba(222, 231, 244, .36),
                rgba(30, 57, 94, .76)
            );
            box-shadow: 0 6px 18px rgba(0, 0, 0, .20);
        }

        /* LOGO */
        .logo-panel {
            width: 125px;
            height: 68px;
            position: absolute;
            top: -19px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 3px 7px rgba(0, 0, 0, .22);
        }

        .logo-panel img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        /* NOTIFIKASI */
        .alert-error,
        .alert-success {
            margin-bottom: 12px;
            padding: 9px 11px;
            border-radius: 6px;
            font-size: 11px;
            line-height: 1.6;
        }

        .alert-error {
            border: 1px solid #ffcaca;
            background: rgba(120, 0, 0, .4);
            color: white;
        }

        .alert-success {
            border: 1px solid #b7f5c5;
            background: rgba(0, 100, 35, .35);
            color: white;
        }

        /* FORM */
        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 500;
        }

        .input-group {
            display: flex;
            min-height: 41px;
            border-radius: 6px;
            background: var(--white);
            box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
            overflow: hidden;
        }

        .input-icon {
            width: 40px;
            min-width: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fffdfd;
            border-right: 1px solid #dedede;
        }

        .input-icon img,
        .input-icon svg {
            width: 18px;
            height: 18px;
            object-fit: contain;
        }

        .input-icon svg {
            fill: #080808;
        }

        .input-group input {
            width: 100%;
            min-width: 0;
            padding: 9px 10px;
            border: none;
            outline: none;
            background: transparent;
            color: #222;
            font-family: inherit;
            font-size: 12px;
        }

        .input-group input::placeholder {
            color: #a5a5a5;
        }

        .input-group:focus-within {
            outline: 2px solid var(--yellow);
        }

        /* LUPA PASSWORD */
        .forgot-password {
            display: block;
            margin: 9px 0 15px;
            color: white;
            text-align: right;
            font-size: 11px;
            font-weight: 500;
            text-decoration: none;
        }

        .forgot-password:hover,
        .register-link:hover {
            text-decoration: underline;
        }

        /* TOMBOL MASUK */
        .login-button {
            width: 100%;
            min-height: 41px;
            border: none;
            border-radius: 6px;
            background: var(--yellow);
            color: #173778;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
            transition: .2s;
        }

        .login-button:hover {
            background: #f3c400;
            transform: translateY(-1px);
        }

        /* PEMBATAS */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 17px 0 12px;
            color: white;
            font-size: 11px;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: rgba(255, 255, 255, .75);
        }

        /* GOOGLE */
        .google-button {
            min-height: 41px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: none;
            border-radius: 6px;
            background: var(--white);
            color: #222;
            font-family: inherit;
            font-size: 11px;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
            cursor: pointer;
        }

        .google-button img {
            width: 19px;
            height: 19px;
            object-fit: contain;
        }

        /* DAFTAR */
        .register-text {
            margin: 14px 0 0;
            text-align: center;
            font-size: 11px;
            line-height: 1.6;
        }

        .register-link {
            color: #fff000;
            font-weight: 600;
            text-decoration: none;
        }

        /* TABLET */
        @media (max-width: 768px) {
            .login-panel {
                max-width: 355px;
            }
        }

        /* HP */
        @media (max-width: 600px) {
            body::before {
                top: 65px;
                background-position: center;
            }

            .site-header {
                height: 65px;
                padding: 8px 16px;
            }

            .brand-logo {
                width: 40px;
                height: 40px;
            }

            .brand-name {
                font-size: 16px;
                letter-spacing: 1px;
            }

            .brand-tagline {
                font-size: 7px;
            }

            .login-wrapper {
                min-height: calc(100vh - 65px);
                padding: 30px 16px 24px;
            }

            .login-panel {
                max-width: 340px;
                padding: 66px 20px 20px;
            }

            .logo-panel {
                width: 115px;
                height: 62px;
                top: -18px;
            }

            .logo-panel img {
                width: 50px;
                height: 50px;
            }
        }

        /* HP KECIL */
        @media (max-width: 360px) {
            .login-panel {
                padding-right: 16px;
                padding-left: 16px;
            }

            .brand-logo {
                width: 36px;
                height: 36px;
            }

            .brand-name {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <header class="site-header">
        <a href="{{ url('/') }}" class="brand">
            <img
                src="{{ asset('images/logo-umrah.png') }}"
                alt="Logo UMRAH"
                class="brand-logo"
            >

            <div>
                <h1 class="brand-name">TEMU<br>BARANG</h1>
                <div class="brand-tagline">
                    campus lost &amp; found<br>platform
                </div>
            </div>
        </a>
    </header>

    <main class="login-wrapper">
        <section class="login-panel">

            <div class="logo-panel">
                <img
                    src="{{ asset('images/logo-umrah.png') }}"
                    alt="Logo Universitas Maritim Raja Ali Haji"
                >
            </div>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <div class="form-group">
                    <label for="nim_nip">ID Pengguna (NIM / NIP)</label>

                    <div class="input-group">
                        <span class="input-icon">
                            <img
                                src="{{ asset('images/icon-user.png') }}"
                                alt=""
                                onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
                            >
                            <svg viewBox="0 0 24 24" style="display:none" aria-hidden="true">
                                <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.1 0-7.5 2.1-7.5 4.7V21h15v-2.3c0-2.6-3.4-4.7-7.5-4.7Z"/>
                            </svg>
                        </span>

                        <input
                            id="nim_nip"
                            type="text"
                            name="nim_nip"
                            placeholder="Masukkan User ID (NIM / NIP)"
                            value="{{ old('nim_nip') }}"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>

                    <div class="input-group">
                        <span class="input-icon">
                            <img
                                src="{{ asset('images/icon-key.png') }}"
                                alt=""
                                onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
                            >
                            <svg viewBox="0 0 24 24" style="display:none" aria-hidden="true">
                                <path d="M14.5 3a6.5 6.5 0 0 0-5.9 9.2L2 18.8V22h5v-3h3v-3h2.2A6.5 6.5 0 1 0 14.5 3Zm2.5 6a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z"/>
                            </svg>
                        </span>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan Password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="login-button">
                    Masuk
                </button>

                <a href="{{ route('password.request') }}" class="forgot-password">
                    Lupa Password?
                </a>
            </form>

            <div class="divider">Atau</div>

            <a href="#" class="google-button" onclick="event.preventDefault(); alert('Login Google belum dikonfigurasi.');">
                <img
                    src="{{ asset('images/google.png') }}"
                    alt=""
                    onerror="this.style.display='none';"
                >
                <span>Masuk dengan Google</span>
            </a>

            <p class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}" class="register-link">
                    Daftar sekarang
                </a>
            </p>

        </section>
    </main>

</body>
</html>
