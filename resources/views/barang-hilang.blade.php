<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Hilang | Temu Barang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e9e9f2;
            color: #080808;
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            min-height: 100px;
            width: 100%;
            padding: 12px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(110deg, #203e91, #102e50);
            box-shadow: 0 2px 5px rgba(0, 0, 0, .25);
        }

        .logo {
            width: 190px;
            height: 80px;
            object-fit: contain;
            object-position: left center;
        }

        .logout {
            padding: 9px 24px;
            border: 2px solid #dce4f5;
            border-radius: 35px;
            background: rgba(255, 255, 255, .18);
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: background .2s ease;
        }

        .logout:hover {
            background: rgba(255, 255, 255, .3);
        }

        /* LAYOUT UTAMA */
        .page {
            width: 100%;
            max-width: 1500px;
            margin: auto;
            padding: 35px 5% 45px;
        }

        .report-action {
            display: flex;
            justify-content: flex-end;
            margin: 0 0 35px;
        }

        .report-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 48px;
            padding: 12px 25px;
            border-radius: 14px;
            background: #233f9e;
            color: white;
            text-decoration: none;
            font-size: 17px;
            font-weight: 700;
            transition: background .2s ease, transform .2s ease;
        }

        .report-button:hover {
            background: #17317f;
            transform: translateY(-2px);
        }

        .content-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 220px;
            gap: 28px;
            align-items: start;
        }

        .lost-content {
            min-width: 0;
        }

        /* JUDUL DAN PAGINATION */
        .content-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin: 0 0 28px;
        }

        .content-heading h1 {
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 700;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .page-number {
            width: 42px;
            height: 40px;
            border: 1px solid #c8c8d0;
            border-radius: 10px;
            background: #fff;
            color: #080808;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            transition: background .2s ease, color .2s ease;
        }

        .page-number.active {
            background: #233f9e;
            color: #fff;
            border-color: #233f9e;
        }

        .page-number:hover {
            border-color: #233f9e;
        }

        /* DAFTAR BARANG */
        .items-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            transition: opacity .18s ease;
        }

        .item-card {
            min-width: 0;
            min-height: 175px;
            padding: 18px;
            display: grid;
            grid-template-columns: 105px minmax(0, 1fr);
            gap: 16px;
            align-items: center;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .18);
        }

        .item-image {
            width: 105px;
            height: 105px;
            object-fit: contain;
            border-radius: 16px;
        }

        .item-info {
            min-width: 0;
            min-height: 130px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .item-info h2 {
            margin-bottom: 8px;
            font-size: 17px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .item-location {
            font-size: 13px;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .item-bottom {
            width: 100%;
            margin-top: auto;
            padding-top: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .item-date {
            font-size: 12px;
        }

        .detail-button {
            padding: 8px 11px;
            border: none;
            border-radius: 9px;
            background: #233f9e;
            color: white;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background .2s ease;
        }

        .detail-button:hover {
            background: #17317f;
        }

        /* PANEL TIPS */
        .tips {
            padding: 20px 16px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .18);
            font-size: 12px;
            line-height: 1.6;
            margin-top: 5px;
        }

        .tips h2 {
            font-size: 14px;
            margin-bottom: 16px;
            text-align: center;
        }

        .tips ol {
            padding-left: 18px;
        }

        .tips li {
            margin-bottom: 14px;
        }

        .tips li:last-child {
            margin-bottom: 0;
        }

        /* ANIMASI */
        .items-grid.changing {
            opacity: .35;
        }

        /* TABLET / LAPTOP KECIL */
        @media (max-width: 1100px) {
            .content-layout {
                grid-template-columns: minmax(0, 1fr) 200px;
                gap: 20px;
            }

            .items-grid {
                grid-template-columns: 1fr;
            }

            .item-card {
                min-height: 160px;
            }
        }

        /* TABLET */
        @media (max-width: 800px) {
            .content-layout {
                grid-template-columns: 1fr;
            }

            .tips {
                margin-top: 5px;
            }

            .items-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .item-card {
                grid-template-columns: 90px minmax(0, 1fr);
                padding: 14px;
                gap: 12px;
            }

            .item-image {
                width: 90px;
                height: 90px;
            }

            .item-info {
                min-height: 120px;
            }
        }

        /* HP */
        @media (max-width: 550px) {
            .header {
                min-height: 80px;
                padding: 8px 5%;
            }

            .logo {
                width: 145px;
                height: 65px;
            }

            .logout {
                padding: 7px 15px;
                font-size: 15px;
            }

            .page {
                padding: 25px 5% 35px;
            }

            .report-action {
                margin-bottom: 25px;
            }

            .report-button {
                width: 100%;
                min-height: 45px;
                font-size: 15px;
                padding: 10px 15px;
            }

            .content-heading {
                margin-bottom: 22px;
            }

            .content-heading h1 {
                font-size: 26px;
            }

            .pagination {
                gap: 7px;
            }

            .page-number {
                width: 36px;
                height: 35px;
                font-size: 14px;
            }

            .items-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .item-card {
                grid-template-columns: 90px minmax(0, 1fr);
                min-height: 145px;
                padding: 13px;
                gap: 12px;
            }

            .item-image {
                width: 90px;
                height: 90px;
                border-radius: 13px;
            }

            .item-info {
                min-height: 115px;
            }

            .item-info h2 {
                font-size: 16px;
                margin-bottom: 6px;
            }

            .item-location {
                font-size: 12px;
            }

            .item-date {
                font-size: 11px;
            }

            .detail-button {
                padding: 7px 9px;
                font-size: 11px;
            }

            .tips {
                padding: 17px 15px;
                font-size: 12px;
            }

            .tips h2 {
                font-size: 13px;
            }
        }

        /* MODAL KELUAR */
        #modalKeluar > div {
            width: min(450px, 90%);
            padding: 28px 20px;
            border-radius: 15px;
        }

        #modalKeluar h2 {
            font-size: 20px !important;
            margin-bottom: 22px !important;
            line-height: 1.5;
        }

        #modalKeluar button {
            padding: 10px 22px !important;
            border-radius: 10px !important;
            font-size: 16px !important;
            margin: 5px !important;
        }
    </style>
</head>

<body>

    <header class="header">
        <img
            class="logo"
            src="{{ asset('images/logo-temubarang.png') }}"
            alt="Logo Temu Barang"
        >

        <button type="button" class="logout" onclick="document.getElementById('modalKeluar').style.display='flex'">Keluar</button>
    </header>

    <main class="page">

        <div class="report-action">
            <a href="{{ route('barang.laporkan') }}" class="report-button">
                Laporkan Barang Hilang
            </a>
        </div>

        <div class="content-layout">

            <section class="lost-content">

                <div class="content-heading">
                    <h1>Barang Hilang</h1>

                   @if ($laporan->lastPage() > 1)
                    <nav class="pagination" aria-label="Navigasi halaman">
                        @for ($page = 1; $page <= $laporan->lastPage(); $page++)
                            <a
                                href="{{ $laporan->url($page) }}"
                                class="page-number {{ $laporan->currentPage() == $page ? 'active' : '' }}"
                            >
                                {{ $page }}
                            </a>
                        @endfor
                    </nav>
                        @endif
                </div>

                <div class="items-grid" id="itemsGrid">

    @forelse ($laporan as $item)
    <article class="item-card">
        @php
            $foto = $item->foto->first();
        @endphp

        <img
            class="item-image"
            src="{{ $foto ? asset('storage/' . $foto->url_foto) : asset('images/logo-temubarang.png') }}"
            alt="{{ $item->nama_barang }}"
        >

            <div class="item-info">
                <h2>{{ $item->nama_barang }}</h2>

                <p class="item-location">
                    {{ $item->lokasi_kejadian ?? 'Lokasi belum dicantumkan' }}
                </p>

                <div class="item-bottom">
                    <span class="item-date">
                        {{ \Carbon\Carbon::parse($item->tanggal_kejadian)->translatedFormat('j F Y') }}
                    </span>

                   <a href="{{ route('barang.detail', $item->id_laporan) }}" class="detail-button">Lihat Detail</a>
                </div>
            </div>
        </article>
    @empty
        <p style="grid-column:1/-1; text-align:center; padding:35px; background:white; border-radius:10px;">
            Belum ada laporan barang hilang yang dipublikasikan.
        </p>
    @endforelse

</div>
            </section>

            <aside class="tips">
                <h2>Tips Aman Menyimpan Barang</h2>

                <ol>
                    <li>
                        Gunakan label nama. Tempelkan nama atau kontak pada
                        barang penting seperti laptop, botol minum, atau buku.
                    </li>

                    <li>
                        Simpan barang di tempat yang aman. Hindari
                        meninggalkan barang di tempat umum tanpa pengawasan.
                    </li>

                    <li>
                        Periksa barang sebelum meninggalkan lokasi.
                        Pastikan semua barang sudah dibawa sebelum keluar
                        dari kelas, perpustakaan, atau kantin.
                    </li>

                    <li>
                        Gunakan tas dengan resleting atau pengaman.
                        Tas yang tertutup dapat membantu mencegah barang
                        jatuh atau tertinggal.
                    </li>
                </ol>
            </aside>

        </div>
    </main>

    <script>
        const pageButtons = document.querySelectorAll('.page-number');
        const itemsGrid = document.getElementById('itemsGrid');

        pageButtons.forEach((button) => {
            button.addEventListener('click', () => {
                pageButtons.forEach((item) => {
                    item.classList.remove('active');
                });

                button.classList.add('active');

                itemsGrid.classList.add('changing');

                window.setTimeout(() => {
                    itemsGrid.classList.remove('changing');
                }, 180);
            });
        });
    </script>

<div id="modalKeluar" style="display:none;position:fixed;inset:0;background:#0006;z-index:9999;align-items:center;justify-content:center">
<div style="background:white;padding:45px 25px;border-radius:15px;text-align:center;width:min(780px,90%)">
<h2 style="font-size:30px;font-weight:400;margin-bottom:35px">Apakah anda yakin untuk Keluar<br>ke Beranda?</h2>
<form action="{{ route('dashboard') }}" method="GET">
@csrf
<button type="submit" style="background:#0645bd;color:white;padding:12px 45px;border:0;border-radius:15px;font-size:28px;font-weight:bold;cursor:pointer">YA</button>
<button type="button" onclick="document.getElementById('modalKeluar').style.display='none'" style="background:#c00;color:white;padding:12px 28px;margin-left:25px;border:0;border-radius:15px;font-size:28px;font-weight:bold;cursor:pointer">TIDAK</button>
</form></div></div>
</body>
</html>