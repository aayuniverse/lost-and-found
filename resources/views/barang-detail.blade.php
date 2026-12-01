<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $laporan->nama_barang }} | Temu Barang</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e9e9f2;
            color: #080808;
            min-height: 100vh;
        }

        .header {
            min-height: 100px;
            padding: 12px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: linear-gradient(110deg, #203e91, #102e50);
            box-shadow: 0 2px 5px rgba(0, 0, 0, .25);
        }

        .logo {
            display: block;
            width: 190px;
            max-width: 70%;
            height: 80px;
            object-fit: contain;
            object-position: left center;
        }

        .back-button {
            flex-shrink: 0;
            padding: 9px 24px;
            border: 2px solid #dce4f5;
            border-radius: 35px;
            background: rgba(255, 255, 255, .12);
            color: white;
            font-size: 16px;
            text-decoration: none;
            transition: background .2s ease;
        }

        .back-button:hover { background: rgba(255, 255, 255, .3); }

        .page {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 35px 5% 45px;
        }

        .detail-card {
            display: grid;
            grid-template-columns: 340px minmax(0, 1fr);
            gap: 30px;
            padding: 26px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .18);
        }

        .detail-photo {
            width: 100%;
            height: 340px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 12px;
            background: #f1f3fa;
        }

        .detail-photo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .detail-info { min-width: 0; }

        .badge {
            display: inline-block;
            margin-bottom: 10px;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .badge.hilang { color: #a86300; background: #fff0d9; }
        .badge.ditemukan { color: #12805a; background: #dcf5ea; }

        .detail-info h1 {
            margin-bottom: 18px;
            font-size: clamp(24px, 3vw, 32px);
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 110px minmax(0, 1fr);
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #e6e8f2;
            font-size: 15px;
            line-height: 1.5;
        }

        .detail-row span:first-child { color: #5c6784; font-weight: 700; }
        .detail-row span:last-child { overflow-wrap: anywhere; }

        .detail-desc { margin-top: 20px; }

        .detail-desc h2 { margin-bottom: 8px; font-size: 16px; }

        .detail-desc p {
            font-size: 15px;
            line-height: 1.7;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        @media (max-width: 800px) {
            .detail-card {
                grid-template-columns: 1fr;
                padding: 18px;
            }

            .detail-photo { height: 280px; }
        }

        @media (max-width: 550px) {
            .header { min-height: 80px; padding: 8px 5%; }
            .logo { width: 145px; height: 65px; }
            .back-button { padding: 7px 15px; font-size: 14px; }
            .page { padding: 25px 5% 35px; }
            .detail-photo { height: 230px; }
            .detail-row { grid-template-columns: 90px minmax(0, 1fr); font-size: 14px; }
        }
    </style>
</head>

<body>

    @php
        $foto = $laporan->foto->first();

        $fotoUrl = $foto
            ? (Str::startsWith($foto->url_foto, ['http://', 'https://'])
                ? $foto->url_foto
                : asset('storage/' . ltrim($foto->url_foto, '/')))
            : asset('images/lost-found-bg.png');
    @endphp

    <header class="header">
        <a href="{{ route('home') }}">
            <img
                class="logo"
                src="{{ asset('images/logo-temubarang.png') }}"
                alt="Logo Temu Barang"
            >
        </a>

        <a
            href="{{ route('home') }}"
            class="back-button"
            onclick="if (history.length > 1) { history.back(); return false; }"
        >
            ← Kembali
        </a>
    </header>

    <main class="page">
        <article class="detail-card">

            <div class="detail-photo">
                <img src="{{ $fotoUrl }}" alt="{{ $laporan->nama_barang }}">
            </div>

            <div class="detail-info">
                <span class="badge {{ strtolower($laporan->jenis_laporan) }}">
                    Barang {{ $laporan->jenis_laporan }}
                </span>

                <h1>{{ $laporan->nama_barang }}</h1>

                @if ($laporan->warna_barang)
                    <div class="detail-row">
                        <span>Warna</span>
                        <span>{{ $laporan->warna_barang }}</span>
                    </div>
                @endif

                <div class="detail-row">
                    <span>Lokasi</span>
                    <span>{{ $laporan->lokasi_kejadian ?? '-' }}</span>
                </div>

                <div class="detail-row">
                    <span>Tanggal</span>
                    <span>{{ $laporan->tanggal_kejadian?->translatedFormat('j F Y') ?? '-' }}</span>
                </div>

                @if ($laporan->waktu_kejadian)
                    <div class="detail-row">
                        <span>Waktu</span>
                        <span>{{ $laporan->waktu_kejadian }}</span>
                    </div>
                @endif

                <div class="detail-desc">
                    <h2>Deskripsi</h2>
                    <p>{{ $laporan->deskripsi }}</p>
                </div>
            </div>

        </article>
    </main>

</body>
</html>