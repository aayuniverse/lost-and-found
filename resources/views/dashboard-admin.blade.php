<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temu Barang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #17365f;
            background-image: url("{{ asset('images/background-batik.png') }}");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* HEADER */
        .header {
            width: 100%;
            min-height: 105px;
            padding: 10px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(
                110deg,
                #203e91 0%,
                #18336f 48%,
                #102e50 100%
            );
            border-radius: 0 0 20px 20px;
        }

        .brand {
            display: flex;
            align-items: center;
        }

        .brand img {
            display: block;
            width: clamp(130px, 18vw, 190px);
            height: 85px;
            object-fit: contain;
            object-position: left center;
        }

        .logout {
            padding: 8px 22px;
            color: #fff;
            font-size: clamp(14px, 1.5vw, 19px);
            font-weight: 500;
            background: rgba(255, 255, 255, .16);
            border: 2px solid #dce4f5;
            border-radius: 25px;
            cursor: pointer;
            transition: background .2s ease;
        }

        .logout:hover {
            background: rgba(255, 255, 255, .32);
        }

        /* KONTEN */
        .main {
            width: 100%;
            min-height: calc(100vh - 105px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 5%;
        }

        .cards {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        /* CARD */
        .card {
            min-width: 0;
            min-height: 340px;
            padding: 20px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;

            background: rgba(180, 196, 219, .48);
            border: 2px solid #dce5f3;
            border-radius: 8px;
            transition: transform .2s ease, background .2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            background: rgba(180, 196, 219, .58);
        }

        .card-image {
            width: 100%;
            height: 245px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* BUTTON */
        .card-button {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;

            color: #000;
            background: #ffcf08;
            border: none;
            border-radius: 6px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, .2);

            font-size: clamp(13px, 1.3vw, 17px);
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s ease;
        }

        .card-button:hover {
            background: #ffdc35;
        }

        /* TABLET */
        @media (max-width: 900px) {
            .header {
                min-height: 90px;
            }

            .brand img {
                height: 75px;
            }

            .main {
                min-height: calc(100vh - 90px);
                padding: 35px 4%;
            }

            .cards {
                gap: 18px;
            }

            .card {
                min-height: 300px;
                padding: 16px 12px;
            }

            .card-image {
                height: 210px;
            }

            .card-button {
                min-height: 42px;
                font-size: 14px;
            }
        }

        /* TABLET KECIL */
        @media (max-width: 700px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .card {
                min-height: 280px;
            }

            .card-image {
                height: 190px;
            }
        }

        /* HP */
        @media (max-width: 480px) {
            body {
                background-attachment: scroll;
            }

            .header {
                min-height: 78px;
                padding: 8px 5%;
                border-radius: 0 0 15px 15px;
            }

            .brand img {
                width: 125px;
                height: 65px;
            }

            .logout {
                padding: 7px 15px;
                font-size: 14px;
            }

            .main {
                min-height: calc(100vh - 78px);
                padding: 25px 6%;
            }

            .cards {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .card {
                width: 100%;
                max-width: 340px;
                min-height: 310px;
                justify-self: center;
                margin: auto;
                padding: 16px;
            }

            .card-image {
                height: 225px;
            }

            .card-button {
                min-height: 44px;
                font-size: 15px;
            }
        }

        /* MODAL KELUAR */
        .modal-keluar {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0, 0, 0, .55);
        }

        .modal-box {
            width: 100%;
            max-width: 480px;
            padding: 35px 25px;
            background: white;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
        }

        .modal-box h2 {
            margin-bottom: 28px;
            font-size: clamp(18px, 3vw, 25px);
            font-weight: 500;
            line-height: 1.5;
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .modal-buttons button {
            min-width: 100px;
            padding: 11px 25px;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-ya {
            background: #0645bd;
        }

        .btn-tidak {
            background: #c00;
        }

        .btn-ya:hover {
            background: #033799;
        }

        .btn-tidak:hover {
            background: #a00000;
        }

        /* MODAL HP */
        @media (max-width: 480px) {
            .modal-box {
                padding: 28px 18px;
            }

            .modal-buttons {
                gap: 10px;
            }

            .modal-buttons button {
                flex: 1;
                min-width: 0;
                padding: 10px 15px;
                font-size: 15px;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="brand">
            <img
                src="{{ asset('images/logo-temubarang.png') }}"
                alt="Logo Temu Barang"
            >
        </div>

        <button type="button" class="logout" onclick="document.getElementById('modalKeluar').style.display='flex'">Keluar</button>
    </header>

    <main class="main">
        <section class="cards">

            <article class="card">
                <div class="card-image">
                    <img
                        src="{{ asset('images/ilustrasi-barang-hilang.png') }}"
                        alt="Ilustrasi barang hilang"
                    >
                </div>

                <a href="{{ route('barang.hilang') }}" class="card-button">
                    Daftar Barang Hilang
                </a>
            </article>

            @if (auth()->user()->role === 'tu')
                {{-- Dashboard TU: menu Verifikasi di antara Barang Hilang dan Laporkan Barang --}}
                <article class="card">
                    <div class="card-image">
                        <img
                            src="{{ asset('images/ilustrasi-verifikasi.svg') }}"
                            alt="Ilustrasi verifikasi laporan"
                        >
                    </div>

                    <a href="{{ route('tu.verifikasi') }}" class="card-button">
                        Verifikasi Laporan
                    </a>
                </article>
            @else
                <article class="card">
                    <div class="card-image">
                        <img
                            src="{{ asset('images/ilustrasi-barang-ditemukan.png') }}"
                            alt="Ilustrasi barang ditemukan"
                        >
                    </div>

                    <a href="{{ route('barang.ditemukan') }}" class="card-button">
                        Daftar Barang Ditemukan
                    </a>
                </article>
            @endif

            <article class="card">
                <div class="card-image">
                    <img
                        src="{{ asset('images/ilustrasi-laporkan-barang.png') }}"
                        alt="Ilustrasi laporkan barang"
                    >
                </div>

                <a href="{{ route('barang.laporkan') }}" class="card-button">
                    Laporkan Barang
                </a>
            </article>

        </section>
    </main>
<div id="modalKeluar" style="display:none;position:fixed;inset:0;background:#0006;z-index:9999;align-items:center;justify-content:center">
<div style="background:white;padding:45px 25px;border-radius:15px;text-align:center;width:min(780px,90%)">
<h2 style="font-size:30px;font-weight:400;margin-bottom:35px">Apakah anda yakin untuk Keluar<br>ke Beranda?</h2>
<form action="{{ route('logout') }}" method="POST">
@csrf
<button type="submit" style="background:#0645bd;color:white;padding:12px 45px;border:0;border-radius:15px;font-size:28px;font-weight:bold;cursor:pointer">YA</button>
<button type="button" onclick="document.getElementById('modalKeluar').style.display='none'" style="background:#c00;color:white;padding:12px 28px;margin-left:25px;border:0;border-radius:15px;font-size:28px;font-weight:bold;cursor:pointer">TIDAK</button>
</form></div></div>
</body>
</html>