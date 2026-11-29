<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Barang | Temu Barang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            background: #172f50 url("{{ asset('images/background-batik.png') }}")
                center center / cover fixed no-repeat;
        }

        /* HEADER */
        .header {
            min-height: 105px;
            width: 100%;
            padding: 10px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(110deg, #203e91, #102e50);
            border-radius: 0 0 20px 20px;
            box-shadow: 0 2px 5px #0004;
        }

        .logo {
            width: clamp(130px, 18vw, 190px);
            height: 85px;
            object-fit: contain;
            object-position: left center;
        }

        .logout {
            padding: 8px 22px;
            border: 2px solid #dce4f5;
            border-radius: 35px;
            background: #ffffff25;
            color: white;
            font-size: clamp(14px, 1.5vw, 19px);
            cursor: pointer;
            transition: background .2s ease;
        }

        .logout:hover {
            background: #ffffff45;
        }

        /* KONTEN */
        .main {
            min-height: calc(100vh - 105px);
            padding: 35px 5% 45px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* JUDUL */
        .page-title {
            width: min(480px, 100%);
            min-height: 90px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            font-size: clamp(25px, 3vw, 36px);
            font-weight: 700;
            background: linear-gradient(120deg, #7c8da5, #203d63);
            border: 2px solid white;
            border-radius: 18px;
            box-shadow: 0 2px 5px #0003;
        }

        /* PILIHAN LAPORAN */
        .choices {
            width: min(750px, 100%);
            margin-top: 55px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 35px;
        }

        .choice-card {
            min-width: 0;
            min-height: 330px;
            padding: 22px 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(120deg, #7c8da5, #203d63);
            border: 2px solid white;
            border-radius: 16px;
            box-shadow: 0 3px 8px #0003;
            transition: transform .2s ease;
        }

        .choice-card:hover {
            transform: translateY(-4px);
        }

        .illustration {
            width: 100%;
            max-width: 270px;
            height: 235px;
            object-fit: contain;
        }

        /* BUTTON */
        .choice-button {
            width: 100%;
            min-height: 46px;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: #ffcc00;
            color: #080808;
            border: none;
            border-radius: 7px;
            box-shadow: 0 2px 5px #0004;
            text-decoration: none;
            font-size: clamp(14px, 1.5vw, 17px);
            font-weight: 700;
            line-height: 1.3;
            transition: background .2s ease;
        }

        .choice-button:hover {
            background: #ffda36;
        }

        /* MODAL KELUAR */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #0006;
        }

        .modal-content {
            width: min(480px, 100%);
            padding: 35px 25px;
            text-align: center;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px #0003;
        }

        .modal-content h2 {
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

        .modal-button {
            min-width: 100px;
            padding: 11px 25px;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
        }

        .yes {
            background: #0645bd;
        }

        .no {
            background: #c00;
        }

        .yes:hover {
            background: #033799;
        }

        .no:hover {
            background: #a00000;
        }

        /* TABLET */
        @media (max-width: 768px) {
            .header {
                min-height: 90px;
            }

            .logo {
                height: 75px;
            }

            .main {
                min-height: calc(100vh - 90px);
                padding-top: 30px;
            }

            .choices {
                max-width: 650px;
                margin-top: 40px;
                gap: 22px;
            }

            .choice-card {
                min-height: 300px;
                padding: 18px 14px;
            }

            .illustration {
                height: 210px;
            }

            .choice-button {
                font-size: 15px;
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

            .logo {
                width: 125px;
                height: 65px;
            }

            .logout {
                padding: 7px 15px;
                font-size: 14px;
            }

            .main {
                min-height: calc(100vh - 78px);
                padding: 25px 6% 35px;
            }

            .page-title {
                min-height: 75px;
                font-size: 25px;
                border-radius: 14px;
            }

            .choices {
                grid-template-columns: 1fr;
                gap: 20px;
                max-width: 340px;
                margin-top: 28px;
            }

            .choice-card {
                min-height: 290px;
                padding: 16px;
                border-radius: 13px;
            }

            .illustration {
                height: 215px;
                margin-bottom: 12px;
            }

            .choice-button {
                min-height: 44px;
                font-size: 15px;
            }

            .modal-content {
                padding: 28px 18px;
            }

            .modal-content h2 {
                font-size: 20px;
            }

            .modal-buttons {
                gap: 10px;
            }

            .modal-button {
                flex: 1;
                min-width: 0;
                padding: 10px 15px;
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <img
            class="logo"
            src="{{ asset('images/logo-temubarang.png') }}"
            alt="Logo Temu Barang"
        >

        <button
            type="button"
            class="logout"
            onclick="document.getElementById('modalKeluar').style.display='flex'"
        >
            Keluar
        </button>
    </header>

    <!-- KONTEN -->
    <main class="main">
        <h1 class="page-title">Laporkan Barang</h1>

        <section class="choices">

            <!-- BARANG HILANG -->
            <article class="choice-card">
                <img
                    class="illustration"
                    src="{{ asset('images/ilustrasi-barang-hilang.png') }}"
                    alt="Ilustrasi Barang Hilang"
                >

                <a
                    class="choice-button"
                    href="{{ route('laporkan.hilang') }}"
                >
                    Lapor Barang Hilang
                </a>
            </article>

            <!-- BARANG DITEMUKAN -->
            <article class="choice-card">
                <img
                    class="illustration"
                    src="{{ asset('images/ilustrasi-barang-ditemukan.png') }}"
                    alt="Ilustrasi Barang Ditemukan"
                >

                <a
                    class="choice-button"
                    href="{{ route('laporkan.ditemukan') }}"
                >
                    Lapor Barang Ditemukan
                </a>
            </article>

        </section>
    </main>

    <!-- MODAL KONFIRMASI KELUAR -->
    <div id="modalKeluar" class="modal">
        <div class="modal-content">
            <h2>Apakah anda yakin untuk Keluar ke Beranda?</h2>

            <form action="{{ route('dashboard') }}" method="GET">
                <div class="modal-buttons">
                    <button type="submit" class="modal-button yes">
                        YA
                    </button>

                    <button
                        type="button"
                        class="modal-button no"
                        onclick="document.getElementById('modalKeluar').style.display='none'"
                    >
                        TIDAK
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>