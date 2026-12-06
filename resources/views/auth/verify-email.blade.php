
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - LostAndFound UMRAH</title>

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

        .site-header {
            height: 75px;
            padding: 10px 5%;
            display: flex;
            align-items: center;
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
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 1.5px;
        }

        .brand-tagline {
            margin-top: 4px;
            color: #fff000;
            font-size: 8px;
            letter-spacing: .5px;
            line-height: 1.35;
        }

        .verify-wrapper {
            min-height: calc(100vh - 75px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
        }

        .verify-panel {
            width: 100%;
            max-width: 400px;
            position: relative;
            padding: 70px 25px 25px;
            border: 1.5px solid rgba(255, 255, 255, .75);
            border-radius: 12px;
            background: linear-gradient(
                115deg,
                rgba(222, 231, 244, .36),
                rgba(30, 57, 94, .76)
            );
            box-shadow: 0 6px 18px rgba(0, 0, 0, .20);
            text-align: center;
        }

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

        .verify-icon {
            font-size: 42px;
            margin-bottom: 10px;
        }

        h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .description {
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 18px;
            color: #f1f5ff;
        }

        .alert-success,
        .alert-warning,
        .alert-error {
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 11px;
            line-height: 1.6;
        }

        .alert-success {
            border: 1px solid #b7f5c5;
            background: rgba(0, 100, 35, .35);
        }

        .alert-warning {
            border: 1px solid #ffe49a;
            background: rgba(120, 80, 0, .35);
        }

        .alert-error {
            border: 1px solid #ffcaca;
            background: rgba(120, 0, 0, .4);
        }

        .verify-button {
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

        .verify-button:hover {
            background: #f3c400;
            transform: translateY(-1px);
        }

        .back-link {
            display: inline-block;
            margin-top: 16px;
            color: #fff000;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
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
            }

            .brand-tagline {
                font-size: 7px;
            }

            .verify-wrapper {
                min-height: calc(100vh - 65px);
                padding: 30px 16px;
            }

            .verify-panel {
                max-width: 340px;
                padding: 66px 20px 22px;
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

    <main class="verify-wrapper">
        <section class="verify-panel">

            <div class="logo-panel">
                <img
                    src="{{ asset('images/logo-umrah.png') }}"
                    alt="Logo UMRAH"
                >
            </div>

            <div class="verify-icon"></div>

            <h2>Verifikasi Email</h2>

            <p class="description">
                Registrasi kamu berhasil! Kami telah mengirimkan
                tautan verifikasi ke email mahasiswa UMRAH kamu.
                Silakan buka Gmail dan klik tautan tersebut
                sebelum masuk ke LostAndFound.
            </p>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="alert-warning">
                    {{ session('warning') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <button type="submit" class="verify-button">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <a href="{{ route('logout') }}"
               class="back-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Keluar dari akun
            </a>

            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
                @csrf
            </form>

        </section>
    </main>

</body>
</html>
