<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $laporan->nama_barang }} | Verifikasi Temu Barang</title>

    @php
        $foto = $laporan->foto->first();
        $isDitemukan = $laporan->jenis_laporan === 'Ditemukan';
        $namaPelapor = $laporan->nama_pelapor ?: optional($laporan->pelapor)->name;
        $emailPelapor = optional($laporan->pelapor)->email;
        $ditolak = $laporan->status === 'Ditolak';

        $deskripsiStatus = match ($laporan->status) {
            'Menunggu Verifikasi' => $isDitemukan
                ? 'Barang telah ditemukan dan siap dikembalikan kepada pemiliknya. Periksa data laporan lalu verifikasi.'
                : 'Barang dilaporkan hilang oleh pemiliknya. Periksa data laporan lalu verifikasi.',
            'Dipublikasikan' => $isDitemukan
                ? 'Barang telah ditemukan dan siap diserahkan kepada pemiliknya.'
                : 'Laporan sudah dipublikasikan dan sedang menunggu barang ditemukan.',
            'Selesai' => 'Laporan ini sudah selesai diproses.',
            default => 'Laporan tidak memenuhi syarat untuk dipublikasikan.',
        };
    @endphp

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #e9e9f2;
            color: #080808;
        }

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

        .page {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 36px 4% 50px;
        }

        .topbar {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            margin-bottom: 26px;
        }

        .back-button {
            position: absolute;
            left: 0;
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
        }

        .back-button:hover { background: #f0f0f6; }

        .topbar h1 { font-size: 30px; }

        .alert {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 15px;
        }

        .alert.success { background: #dcf5e6; color: #146c3a; }
        .alert.error { background: #fde4e4; color: #a12626; }

        /* KARTU DETAIL */
        .card {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            gap: 28px;
            padding: 28px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, .3);
        }

        .item-side {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .item-tile {
            height: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px;
            border-radius: 28px;
            background: #dce8fb;
            font-weight: 700;
            font-size: 18px;
            text-align: center;
            overflow: hidden;
        }

        .item-tile img {
            width: 100%;
            max-height: 150px;
            object-fit: contain;
        }

        .date-chip {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #dcf5e6;
            color: #146c3a;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        .info-side {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* PANEL STATUS */
        .status-panel {
            padding: 18px 20px;
            border-radius: 10px;
            background: #e1f5e9;
        }

        .status-panel.rejected { background: #fde4e4; }

        .status-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 20px;
            font-weight: 700;
        }

        .status-icon {
            width: 26px;
            height: 26px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #16a34a;
            color: #fff;
            font-size: 15px;
        }

        .rejected .status-icon { background: #c62d2d; }

        .status-desc {
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }

        .reason {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #f2b8b8;
            font-size: 14px;
            line-height: 1.5;
        }

        /* KONTAK */
        .contact-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 700;
        }

        .contact-name {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 16px;
            font-weight: 700;
            margin-left: auto;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 10px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid #c8c8d0;
            border-radius: 8px;
            background: #fff;
            color: #080808;
            font-size: 14px;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .chip:hover { border-color: #233f9e; }

        .chip svg { flex: none; }

        /* RINCIAN */
        .details {
            display: grid;
            grid-template-columns: 140px minmax(0, 1fr);
            gap: 8px 16px;
            padding: 16px 18px;
            border-radius: 10px;
            background: #f4f6fb;
            font-size: 14px;
            line-height: 1.5;
        }

        .details dt { color: #555; font-weight: 700; }
        .details dd { overflow-wrap: anywhere; }

        /* AKSI */
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: auto;
        }

        .btn {
            flex: 1 1 200px;
            padding: 14px 18px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
            transition: filter .2s ease;
        }

        .btn:hover:not(:disabled) { filter: brightness(.9); }
        .btn-green { background: #16a34a; }
        .btn-red { background: #c62d2d; }
        .btn:disabled { opacity: .6; cursor: not-allowed; }
        .actions form { flex: 1 1 200px; display: flex; }
        .actions form .btn { flex: 1; }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            background: #0006;
        }

        .modal.open { display: flex; }

        .modal-box {
            width: min(560px, 92%);
            padding: 28px;
            border-radius: 15px;
            background: #fff;
        }

        .modal-box h2 { font-size: 22px; margin-bottom: 14px; }

        .modal-box textarea {
            width: 100%;
            min-height: 110px;
            padding: 12px;
            border: 1px solid #c8c8d0;
            border-radius: 8px;
            font: inherit;
            resize: vertical;
        }

        .field-error { margin-top: 6px; color: #c62d2d; font-size: 13px; }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 16px;
        }

        .modal-actions .btn { flex: none; padding: 11px 26px; }
        .btn-gray { background: #6b7280; }

        @media (max-width: 800px) {
            .header { height: 100px; padding: 10px 5%; }
            .logo { width: 160px; height: 80px; }
            .logout { padding: 7px 13px; font-size: 16px; border-width: 2px; }
            .page { padding: 24px 5% 40px; }
            .topbar h1 { font-size: 22px; padding: 0 56px; }
            .card { grid-template-columns: 1fr; padding: 18px; gap: 20px; }
            .item-tile { height: 190px; }
            .details { grid-template-columns: 1fr; gap: 2px; }
            .details dd { margin-bottom: 8px; }
            .contact-title { flex-wrap: wrap; }
            .contact-name { margin-left: 0; }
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
            <a href="{{ route('tu.verifikasi') }}" class="back-button" aria-label="Kembali">&larr;</a>
            <h1>{{ $laporan->nama_barang }}</h1>
        </div>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        <section class="card">
            {{-- Kiri: gambar barang dan tanggal --}}
            <div class="item-side">
                <div class="item-tile">
                    @if ($foto)
                        <img src="{{ asset('storage/' . $foto->url_foto) }}" alt="{{ $laporan->nama_barang }}">
                    @else
                        <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="#3566c4"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 8l-9-5-9 5 9 5 9-5z"/>
                            <path d="M3 8v8l9 5 9-5V8"/>
                            <path d="M12 13v8"/>
                        </svg>
                    @endif
                    <span>{{ $laporan->nama_barang }}</span>
                </div>

                <div class="date-chip">
                    <span>&#10003;</span>
                    {{ $laporan->jenis_laporan }}
                    {{ \Carbon\Carbon::parse($laporan->tanggal_kejadian)->translatedFormat('j F Y') }}
                </div>
            </div>

            {{-- Kanan: status, kontak, rincian, aksi --}}
            <div class="info-side">
                <div class="status-panel {{ $ditolak ? 'rejected' : '' }}">
                    <div class="status-title">
                        <span class="status-icon">{{ $ditolak ? '✕' : '✓' }}</span>
                        {{ $laporan->status === 'Menunggu Verifikasi' ? 'Menunggu Verifikasi' : $laporan->status_label }}
                    </div>
                    <p class="status-desc">{{ $deskripsiStatus }}</p>

                    @if ($ditolak && $laporan->alasan_penolakan)
                        <p class="reason"><strong>Alasan penolakan:</strong> {{ $laporan->alasan_penolakan }}</p>
                    @endif
                </div>

                <div>
                    <div class="contact-title">
                        Hubungi {{ $isDitemukan ? 'Penemu' : 'Pelapor' }}
                        <span class="contact-name">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                            </svg>
                            {{ $namaPelapor ?? '-' }}
                        </span>
                    </div>

                    <div class="chips">
                        <a class="chip" target="_blank" rel="noopener"
                           href="https://wa.me/{{ $laporan->whatsapp_number }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#22b35e"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20.5l1.7-5.4A8.5 8.5 0 1 1 21 11.5z"/>
                                <path d="M9 9.5c.3 2.2 2.3 4.2 5 5l1.4-1.4-2-1-1 .8c-.9-.4-1.6-1.100-2-2l.8-1-1-2z"/>
                            </svg>
                            {{ $laporan->kontak }}
                        </a>

                        @if ($emailPelapor)
                            <a class="chip" href="mailto:{{ $emailPelapor }}">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#233f9e"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>
                                </svg>
                                {{ $emailPelapor }}
                            </a>
                        @endif
                    </div>
                </div>

                <dl class="details">
                    <dt>Lokasi</dt>
                    <dd>{{ $laporan->lokasi_kejadian ?? '-' }}</dd>

                    <dt>Waktu</dt>
                    <dd>{{ $laporan->waktu_kejadian ?? '-' }}</dd>

                    <dt>Warna</dt>
                    <dd>{{ $laporan->warna_barang ?? '-' }}</dd>

                    <dt>Deskripsi</dt>
                    <dd>{{ $laporan->deskripsi }}</dd>
                </dl>

                <div class="actions">
                    @if ($laporan->status === 'Menunggu Verifikasi')
                        <form action="{{ route('tu.laporan.setujui', $laporan->id_laporan) }}" method="POST"
                              onsubmit="return confirm('Verifikasi dan publikasikan laporan ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-green">
                                Verifikasi Barang {{ $isDitemukan ? 'Temuan' : 'Hilang' }}
                            </button>
                        </form>

                        <button type="button" class="btn btn-red" id="btnTolak">Tolak Laporan</button>

                    @elseif ($laporan->status === 'Dipublikasikan')
                        <form action="{{ route('tu.laporan.selesai', $laporan->id_laporan) }}" method="POST"
                              onsubmit="return confirm('Tandai laporan ini sebagai selesai?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-green">Laporan Selesai</button>
                        </form>

                    @elseif ($laporan->status === 'Selesai')
                        <button type="button" class="btn btn-green" disabled>&#10003; Laporan Selesai</button>
                    @endif
                </div>
            </div>
        </section>
    </main>

    {{-- Modal tolak laporan --}}
    <div class="modal {{ $errors->has('alasan_penolakan') ? 'open' : '' }}" id="modalTolak">
        <form class="modal-box" method="POST" action="{{ route('tu.laporan.tolak', $laporan->id_laporan) }}">
            @csrf
            @method('PATCH')
            <h2>Alasan Penolakan</h2>
            <textarea name="alasan_penolakan" maxlength="1000"
                placeholder="Tuliskan alasan laporan ditolak..." required>{{ old('alasan_penolakan') }}</textarea>
            @error('alasan_penolakan')
                <p class="field-error">{{ $message }}</p>
            @enderror
            <div class="modal-actions">
                <button type="button" class="btn btn-gray" id="btnBatal">Batal</button>
                <button type="submit" class="btn btn-red">Tolak</button>
            </div>
        </form>
    </div>

    {{-- Modal keluar --}}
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

    <script>
        const modalTolak = document.getElementById('modalTolak');
        const btnTolak = document.getElementById('btnTolak');

        if (btnTolak) {
            btnTolak.addEventListener('click', () => modalTolak.classList.add('open'));
        }

        document.getElementById('btnBatal').addEventListener('click', () => {
            modalTolak.classList.remove('open');
        });
    </script>
</body>
</html>
