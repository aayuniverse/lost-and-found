<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan | Temu Barang</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #e9e9f2;
            color: #080808;
        }

        /* HEADER */
        .header {
            height: 140px;
            width: 100%;
            padding: 15px 4%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(110deg, #203e91, #102e50);
            box-shadow: 0 2px 5px rgba(0, 0, 0, .25);
        }

        .logo {
            width: 240px;
            height: 110px;
            object-fit: contain;
            object-position: left center;
        }

        .logout {
            padding: 8px 26px;
            border: 3px solid #dce4f5;
            border-radius: 35px;
            background: rgba(255, 255, 255, .18);
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            transition: background .2s ease;
        }

        .logout:hover { background: rgba(255, 255, 255, .3); }

        /* HALAMAN */
        .page {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 36px 4% 50px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
        }

        .back-button {
            width: 46px;
            height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #c8c8d0;
            color: #080808;
            text-decoration: none;
            font-size: 24px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .2);
            transition: background .2s ease;
        }

        .back-button:hover { background: #f0f0f6; }

        .report-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 26px;
            border-radius: 14px;
            background: #233f9e;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease;
        }

        .report-button:hover { background: #17317f; }

        h1 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        /* ALERT */
        .alert {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 15px;
        }

        .alert.success { background: #dcf5e6; color: #146c3a; }
        .alert.error { background: #fde4e4; color: #a12626; }

        /* TAB STATUS */
        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .tab {
            min-width: 120px;
            padding: 10px 20px;
            border: 1px solid #c8c8d0;
            border-radius: 6px;
            background: #fff;
            color: #080808;
            font-size: 15px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: background .2s ease, color .2s ease;
        }

        .tab:hover { border-color: #233f9e; }

        .tab.active {
            background: #0b3a95;
            border-color: #0b3a95;
            color: #fff;
        }

        /* DAFTAR LAPORAN */
        .list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .row {
            display: grid;
            grid-template-columns: 84px minmax(0, 1fr) auto;
            gap: 20px;
            align-items: center;
            padding: 16px 22px;
            background: #fff;
            border-radius: 7px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .25);
        }

        .thumb {
            width: 84px;
            height: 84px;
            border-radius: 18px;
            object-fit: contain;
            background: #eaf1fd;
        }

        .thumb-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3566c4;
        }

        .row-info { min-width: 0; }

        .row-info h2 {
            font-size: 20px;
            margin-bottom: 6px;
        }

        .row-meta {
            font-size: 13px;
            line-height: 1.5;
            color: #444;
            overflow-wrap: anywhere;
        }

        .badge-type {
            display: inline-block;
            margin-right: 6px;
            padding: 1px 8px;
            border-radius: 20px;
            background: #e3e9f8;
            color: #233f9e;
            font-size: 11px;
            font-weight: 700;
        }

        .status-button {
            min-width: 170px;
            padding: 12px 18px;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            white-space: nowrap;
            transition: filter .2s ease;
        }

        .status-button:hover { filter: brightness(.9); }

        .status-menunggu { background: #0b3a95; }
        .status-disetujui { background: #0b3a95; }
        .status-ditolak { background: #c62d2d; }
        .status-selesai { background: #16a34a; }

        .empty {
            padding: 40px;
            border-radius: 10px;
            background: #fff;
            text-align: center;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 26px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .page-number {
            width: 44px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #c8c8d0;
            border-radius: 10px;
            background: #fff;
            color: #080808;
            font-weight: 700;
            text-decoration: none;
        }

        .page-number.active {
            background: #233f9e;
            border-color: #233f9e;
            color: #fff;
        }

        /* TABLET & HP */
        @media (max-width: 700px) {
            .header { height: 100px; padding: 10px 5%; }
            .logo { width: 160px; height: 80px; }
            .logout { padding: 7px 13px; font-size: 16px; border-width: 2px; }
            .page { padding: 24px 5% 40px; }
            .report-button { padding: 10px 14px; font-size: 13px; }
            h1 { font-size: 26px; }
            .tab { min-width: 0; padding: 9px 12px; font-size: 13px; }

            .row {
                grid-template-columns: 64px minmax(0, 1fr);
                gap: 14px;
                padding: 14px;
            }

            .thumb { width: 64px; height: 64px; border-radius: 14px; }
            .row-info h2 { font-size: 17px; }
            .status-button { grid-column: 1 / -1; min-width: 0; }
        }
    </style>
</head>

<body>
    <header class="header">
        <img class="logo" src="{{ asset('images/logo-temubarang.png') }}" alt="Logo Temu Barang">

        <button type="button" class="logout"
            onclick="document.getElementById('modalKeluar').style.display='flex'">Keluar</button>
    </header>

    <main class="page">
        <div class="topbar">
            <a href="{{ route('dashboard') }}" class="back-button" aria-label="Kembali">&larr;</a>

            <a href="{{ route('barang.laporkan') }}" class="report-button">
                Laporkan Barang Hilang
            </a>
        </div>

        <h1>Verifikasi Laporan</h1>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @php
            $tabs = [
                'semua' => 'Semua',
                'menunggu' => 'Menunggu Verifikasi',
                'disetujui' => 'Disetujui',
                'ditolak' => 'Ditolak',
                'selesai' => 'Selesai',
            ];
        @endphp

        <nav class="tabs" aria-label="Filter status laporan">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('tu.verifikasi', ['tab' => $key]) }}"
                   class="tab {{ $tab === $key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <section class="list">
            @forelse ($laporan as $item)
                @php
                    $foto = $item->foto->first();
                    $statusClass = [
                        'Menunggu Verifikasi' => 'menunggu',
                        'Dipublikasikan' => 'disetujui',
                        'Ditolak' => 'ditolak',
                        'Selesai' => 'selesai',
                    ][$item->status] ?? 'menunggu';
                @endphp

                <article class="row">
                    @if ($foto)
                        <img class="thumb" src="{{ asset('storage/' . $foto->url_foto) }}"
                            alt="{{ $item->nama_barang }}">
                    @else
                        <div class="thumb thumb-empty" aria-hidden="true">
                            <svg width="38" height="38" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M21 8l-9-5-9 5 9 5 9-5z"/>
                                <path d="M3 8v8l9 5 9-5V8"/>
                                <path d="M12 13v8"/>
                            </svg>
                        </div>
                    @endif

                    <div class="row-info">
                        <h2>{{ $item->nama_barang }}</h2>
                        <p class="row-meta">
                            <span class="badge-type">Barang {{ $item->jenis_laporan }}</span>
                            {{ $item->lokasi_kejadian ?? 'Lokasi belum dicantumkan' }}
                            &middot;
                            {{ \Carbon\Carbon::parse($item->tanggal_kejadian)->translatedFormat('j F Y') }}
                        </p>
                    </div>

                    <a href="{{ route('tu.verifikasi.detail', $item->id_laporan) }}"
                       class="status-button status-{{ $statusClass }}">
                        {{ $item->status_label }}
                    </a>
                </article>
            @empty
                <p class="empty">Belum ada laporan pada kategori ini.</p>
            @endforelse
        </section>

        @if ($laporan->lastPage() > 1)
            <nav class="pagination" aria-label="Navigasi halaman">
                @for ($page = 1; $page <= $laporan->lastPage(); $page++)
                    <a href="{{ $laporan->url($page) }}"
                       class="page-number {{ $laporan->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
                @endfor
            </nav>
        @endif
    </main>

    <div id="modalKeluar" style="display:none;position:fixed;inset:0;background:#0006;z-index:9999;align-items:center;justify-content:center">
        <div style="background:white;padding:45px 25px;border-radius:15px;text-align:center;width:min(780px,90%)">
            <h2 style="font-size:30px;font-weight:400;margin-bottom:35px">Apakah anda yakin untuk Keluar<br>ke Beranda?</h2>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background:#0645bd;color:white;padding:12px 45px;border:0;border-radius:15px;font-size:28px;font-weight:bold;cursor:pointer">YA</button>
                <button type="button" onclick="document.getElementById('modalKeluar').style.display='none'" style="background:#c00;color:white;padding:12px 28px;margin-left:25px;border:0;border-radius:15px;font-size:28px;font-weight:bold;cursor:pointer">TIDAK</button>
            </form>
        </div>
    </div>
</body>
</html>