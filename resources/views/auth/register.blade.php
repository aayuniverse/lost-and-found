<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - TemuBarang UMRAH</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --yellow: #ffd20a;
            --white: #fffdfd;
        }

        html {
            width: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            font-family: 'Poppins', Arial, sans-serif;
            color: white;
            background: linear-gradient(180deg, #213d88 0%, #102a4a 40%, #183b60 100%);
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 90px 0 0;
            background-image: url('/images/background-batik.png');
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            opacity: .35;
            z-index: 0;
            pointer-events: none;
        }

        /* HEADER */
        .site-header {
            min-height: 76px;
            padding: 10px 4%;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
        }

        .brand-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
        }

        .brand-name {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            line-height: 1.02;
            letter-spacing: 1.5px;
        }

        .brand-tagline {
            margin-top: 4px;
            color: #fff000;
            font-size: 9px;
            font-weight: 500;
            line-height: 1.3;
            letter-spacing: .5px;
        }

        /* REGISTER */
        .register-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            width: 100%;
            padding: 38px 16px 35px;
            position: relative;
            z-index: 1;
        }

        .register-panel {
            width: 100%;
            max-width: 390px;
            position: relative;
            padding: 70px 24px 24px;
            border: 1.5px solid rgba(255, 255, 255, .75);
            border-radius: 12px;
            background: linear-gradient(
                110deg,
                rgba(222, 231, 244, .35),
                rgba(30, 57, 94, .75)
            );
            box-shadow: 0 5px 15px rgba(0, 0, 0, .18);
        }

        /* LOGO */
        .logo-panel {
            width: 150px;
            max-width: calc(100% - 30px);
            height: 62px;
            position: absolute;
            top: -21px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 3px 7px rgba(0, 0, 0, .2);
        }

        .logo-panel img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        /* JUDUL */
        .form-heading {
            margin: 0 0 4px;
            font-size: 23px;
            line-height: 1.35;
            font-weight: 700;
        }

        .form-description {
            margin: 0 0 17px;
            font-size: 12px;
            line-height: 1.6;
            color: rgba(255, 255, 255, .85);
        }

        /* INPUT */
        .form-group {
            margin-bottom: 11px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            font-weight: 500;
        }

        .input-group {
            display: flex;
            width: 100%;
            min-height: 42px;
            background: var(--white);
            border-radius: 7px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .15);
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
            width: 19px;
            height: 19px;
            object-fit: contain;
        }

        .input-icon svg {
            fill: #111;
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
            color: #9ca3af;
        }

        .input-group:focus-within {
            outline: 2px solid var(--yellow);
        }

        /* BUTTON */
        .submit-button {
            width: 100%;
            min-height: 43px;
            margin-top: 7px;
            border: none;
            border-radius: 7px;
            background: var(--yellow);
            color: #17345d;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .2);
            transition: background .2s, transform .2s;
        }

        .submit-button:hover {
            background: #f3c400;
            transform: translateY(-1px);
        }

        /* FOOTER */
        .form-footer {
            margin: 15px 0 0;
            text-align: center;
            font-size: 12px;
            line-height: 1.8;
        }

        .form-footer a {
            color: #fff000;
            font-weight: 600;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* ERROR */
        .alert-error {
            margin-bottom: 13px;
            padding: 9px 11px;
            border: 1px solid #ffcaca;
            border-radius: 7px;
            background: rgba(120, 0, 0, .4);
            color: white;
            font-size: 11px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* TABLET & HP */
        @media (max-width: 600px) {
            .site-header {
                min-height: 68px;
                padding: 9px 15px;
            }

            .brand-logo {
                width: 44px;
                height: 44px;
            }

            .brand {
                gap: 8px;
            }

            .brand-name {
                font-size: 18px;
                letter-spacing: 1.3px;
            }

            .brand-tagline {
                font-size: 8px;
            }

            body::before {
                top: 68px;
            }

            .register-wrapper {
                padding: 36px 14px 25px;
            }

            .register-panel {
                max-width: 370px;
                padding: 67px 19px 22px;
            }

            .logo-panel {
                width: 135px;
                height: 58px;
                top: -19px;
            }

            .logo-panel img {
                width: 46px;
                height: 46px;
            }

            .form-heading {
                font-size: 21px;
            }

            .form-description {
                font-size: 11px;
            }
        }

        /* HP KECIL */
        @media (max-width: 360px) {
            .register-panel {
                padding-right: 15px;
                padding-left: 15px;
            }

            .input-icon {
                width: 36px;
                min-width: 36px;
            }

            .input-group input {
                padding-right: 7px;
                padding-left: 8px;
                font-size: 11px;
            }

            .brand-name {
                font-size: 17px;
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

    <main class="register-wrapper">
        <section class="register-panel">

            <div class="logo-panel">
                <img
                    src="{{ asset('images/logo-umrah.png') }}"
                    alt="Logo Universitas Maritim Raja Ali Haji"
                >
            </div>

            <h2 class="form-heading">Buat Akun</h2>
            <p class="form-description">
                Daftar untuk menggunakan layanan TemuBarang.
            </p>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.process') }}">
                @csrf

                <div class="form-group">
                    <label for="nim_nip">NIM/NIP</label>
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
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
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
                            id="name"
                            type="text"
                            name="name"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-group">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/>
                            </svg>
                        </span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            placeholder="Masukkan email aktif"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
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
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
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
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            minlength="8"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    Daftar
                </button>
            </form>

            <p class="form-footer">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </p>

        </section>
    </main>

</body>
</html>
