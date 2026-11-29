<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Barang Ditemukan | TemuBarang</title>

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background: #eae9f3;
        color: #171717;
    }

    /* HEADER */
    .header {
        min-height: 100px;
        padding: 10px 5%;
        background: linear-gradient(110deg, #233f9b, #0b294b);
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px #999;
    }

    .brand img {
        width: clamp(130px, 18vw, 190px);
        max-width: 65vw;
        height: 80px;
        object-fit: contain;
    }

    .exit-btn {
        padding: 8px 20px;
        border: 2px solid #dbe4ff;
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        color: white;
        font-size: 17px;
        cursor: pointer;
    }

    .exit-btn:hover {
        background: rgba(255,255,255,.3);
    }

    /* KONTEN */
    .container {
        width: 100%;
        max-width: 1400px;
        margin: auto;
        padding: 30px 4% 40px;
    }

    .page-title {
        font-size: clamp(24px, 2.5vw, 32px);
        margin-bottom: 8px;
    }

    .subtitle {
        font-size: 16px;
        margin-bottom: 28px;
        color: #555;
    }

    /* FORM GRID */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        align-items: start;
    }

    .column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* PANEL */
    .panel {
        padding: 22px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 7px #9995;
    }

    .panel-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        font-size: 21px;
    }

    .panel-icon {
        flex-shrink: 0;
        width: 43px;
        height: 43px;
        object-fit: contain;
        padding: 5px;
        border-radius: 7px;
        background: #7d9bff;
        box-shadow: 0 1px 4px #aaa;
    }

    /* INPUT */
    .field {
        margin-bottom: 18px;
    }

    .field:last-child {
        margin-bottom: 0;
    }

    label, .field-label {
        display: block;
        margin-bottom: 7px;
        font-size: 15px;
    }

    input, select, textarea {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d4d4d4;
        border-radius: 8px;
        background: white;
        color: #292929;
        font: inherit;
        font-size: 14px;
    }

    input:focus, select:focus, textarea:focus {
        outline: 2px solid #9cb5ff;
        border-color: #1749bd;
    }

    textarea {
        min-height: 85px;
        resize: vertical;
    }

    /* TANGGAL */
    .date-fields {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .date-fields select {
        min-width: 0;
    }

    /* WAKTU */
    .radio-options {
        display: flex;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 20px;
        padding: 7px 2px 0;
    }

    .radio-options label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        white-space: nowrap;
        font-size: 14px;
    }

    .radio-options input {
        width: 17px;
        min-height: auto;
        height: 17px;
        accent-color: #333;
    }

    input[type="file"] {
        padding: 5px;
        font-size: 13px;
    }

    /* BUTTON */
    .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 25px;
    }

    .action-btn {
        width: 190px;
        min-height: 48px;
        border: none;
        border-radius: 25px;
        font-size: 17px;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 2px 4px #bbb;
        transition: .2s;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    .cancel-btn {
        background: white;
        color: #111;
    }

    .submit-btn {
        background: #1046bd;
        color: white;
    }

    /* MODAL */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 10;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(0,0,0,.5);
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal {
        width: 100%;
        max-width: 420px;
        padding: 28px;
        border-radius: 14px;
        background: white;
        text-align: center;
        box-shadow: 0 5px 20px #3335;
    }

    .modal h2 {
        margin-bottom: 12px;
        font-size: 22px;
    }

    .modal p {
        margin-bottom: 22px;
        line-height: 1.5;
    }

    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .modal-actions button {
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        cursor: pointer;
    }

    .yes-btn {
        background: #1046bd;
        color: white;
    }

    .no-btn {
        background: #e5e5e5;
        color: #222;
    }

    /* TABLET */
    @media (max-width: 850px) {
        .container {
            padding: 26px 4%;
        }

        .form-grid {
            gap: 18px;
        }

        .column {
            gap: 18px;
        }

        .panel {
            padding: 18px;
        }

        .panel-title {
            font-size: 19px;
            gap: 10px;
        }

        .panel-icon {
            width: 40px;
            height: 40px;
        }

        .radio-options {
            gap: 12px;
        }
    }

    /* HP */
    @media (max-width: 650px) {
        .header {
            min-height: 78px;
            padding: 8px 5%;
        }

        .brand img {
            width: 130px;
            height: 65px;
        }

        .exit-btn {
            padding: 7px 15px;
            font-size: 14px;
        }

        .container {
            padding: 24px 5% 30px;
        }

        .page-title {
            font-size: 24px;
        }

        .subtitle {
            font-size: 14px;
            margin-bottom: 22px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .column {
            gap: 18px;
        }

        .panel {
            padding: 18px;
        }

        .panel-title {
            margin-bottom: 18px;
            font-size: 19px;
        }

        .field {
            margin-bottom: 16px;
        }

        .actions {
            gap: 10px;
            margin-top: 22px;
        }

        .action-btn {
            flex: 1;
            width: auto;
            min-height: 45px;
            font-size: 15px;
        }

        .modal {
            padding: 20px;
        }
    }

    /* HP KECIL */
    @media (max-width: 380px) {
        .date-fields {
            grid-template-columns: 1fr;
        }

        .radio-options {
            justify-content: space-between;
            gap: 6px;
        }

        .radio-options label {
            gap: 4px;
            font-size: 13px;
        }

        .panel {
            padding: 15px;
        }
    }
</style>

</head>

<body>
    
@if (session('laporan_berhasil'))
<div id="modalBerhasil" style="position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:10000;display:flex;align-items:center;justify-content:center;">
    <div style="background:#fff;width:min(500px,90%);padding:40px 25px;border-radius:15px;text-align:center;box-shadow:0 4px 15px #0002;">
        <div style="width:90px;height:90px;border:5px solid #20a464;border-radius:50%;margin:0 auto 25px;display:flex;align-items:center;justify-content:center;color:#20a464;font-size:60px;font-weight:bold;">✓</div>
        <h2 style="font-size:30px;margin:0 0 30px;color:#222;">Berhasil Dilaporkan!</h2>
        <button type="button" onclick="window.location.href='{{ route('dashboard') }}'" style="background:#0645bd;color:white;padding:12px 45px;border:0;border-radius:12px;font-size:22px;font-weight:bold;cursor:pointer;">OK</button>
    </div>
</div>
@endif

    <header class="header">
        <a class="brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo-temubarang.png') }}"
                 alt="TemuBarang">
        </a>

        <button type="button" class="exit-btn" onclick="bukaModalKeluar()">
            Keluar
        </button>
    </header>

    <main class="container">
        <h1 class="page-title">Laporkan Barang Ditemukan</h1>
        <p class="subtitle">Laporkan barang yang kamu temukan disini</p>

        <form action="{{ route('laporkan.ditemukan.simpan') }}" method="POST" enctype="multipart/form-data">
         @csrf

            <div class="form-grid">
                <div class="column">
                    <section class="panel">
                        <h2 class="panel-title">
                            <img class="panel-icon"
                                 src="{{ asset('images/logo-informasibarang.png') }}"
                                 alt="">
                            Informasi Barang
                        </h2>

                        <div class="field">
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" id="nama_barang"
                                   name="nama_barang"
                                   placeholder="Contoh: Dompet hitam putih"
                                   required>
                        </div>

                        <div class="field">
                            <label for="warna_barang">Warna Barang</label>
                            <input type="text" id="warna_barang"
                                   name="warna_barang"
                                   placeholder="Masukkan warna dan ciri barang"
                                   required>
                        </div>
                    </section>

                    <section class="panel">
                        <h2 class="panel-title">
                            <img class="panel-icon"
                                 src="{{ asset('images/logo-kontakpelapor.png') }}"
                                 alt="">
                            Kontak Penemu
                        </h2>

                        <div class="field">
                            <label for="nama_pelapor">Nama Mahasiswa</label>
                            <input type="text" id="nama_pelapor"
                                   name="nama_pelapor"
                                   placeholder="Masukkan nama mahasiswa"
                                   required>
                        </div>

                        <div class="field">
                            <label for="whatsapp">Nomor WhatsApp</label>
                            <input type="tel" id="whatsapp" name="whatsapp"
                                   placeholder="Contoh: 08xxxxxxxxxx"
                                   required>
                        </div>

                        <div class="field">
                            <label for="email">Email (Opsional)</label>
                            <input type="email" id="email" name="email"
                                   placeholder="Masukkan email">
                        </div>
                    </section>
                </div>

                <div class="column">
                    <section class="panel">
                        <h2 class="panel-title">
                            <img class="panel-icon"
                                 src="{{ asset('images/logo-lokasiwaktu.png') }}"
                                 alt="">
                            Lokasi &amp; Waktu
                        </h2>

                        <div class="field">
                            <label for="lokasi">Lokasi Ditemukan</label>
                            <select id="lokasi" name="lokasi" required>
                                <option value="">Pilih lokasi</option>
                                <option value="Gedung Rektorat">Gedung Rektorat</option>
                                <option value="Gedung Kuliah">Gedung Kuliah</option>
                                <option value="Perpustakaan">Perpustakaan</option>
                                <option value="Kantin">Kantin</option>
                                <option value="Parkiran">Parkiran</option>
                                <option value="Lapangan">Lapangan</option>
                                <option value="Di depan R7">Di depan R7</option>
                                <option value="Lokasi lainnya">Lokasi lainnya</option>
                            </select>
                        </div>

                        <div class="field">
                            <label>Tanggal Ditemukan</label>
                            <div class="date-fields">
                                <select name="tanggal" required>
                                    <option value="">Tanggal</option>
                                    @for ($i = 1; $i <= 31; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>

                                <select name="bulan" required>
                                    <option value="">Bulan</option>
                                    @foreach ([
                                        1 => 'Januari', 2 => 'Februari',
                                        3 => 'Maret', 4 => 'April',
                                        5 => 'Mei', 6 => 'Juni',
                                        7 => 'Juli', 8 => 'Agustus',
                                        9 => 'September', 10 => 'Oktober',
                                        11 => 'November', 12 => 'Desember'
                                    ] as $angka => $nama)
                                        <option value="{{ $angka }}">{{ $nama }}</option>
                                    @endforeach
                                </select>

                                <select name="tahun" required>
                                    <option value="">Tahun</option>
                                    @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="field">
                            <span class="field-label">Perkiraan Waktu Ditemukan</span>
                            <div class="radio-options">
                                <label>
                                    <input type="radio" name="waktu"
                                           value="Pagi" required>
                                    Pagi
                                </label>
                                <label>
                                    <input type="radio" name="waktu"
                                           value="Siang">
                                    Siang
                                </label>
                                <label>
                                    <input type="radio" name="waktu"
                                           value="Sore">
                                    Sore
                                </label>
                            </div>
                        </div>
                    </section>

                    <section class="panel">
                        <h2 class="panel-title">
                            <img class="panel-icon"
                                 src="{{ asset('images/detailbarang.png') }}"
                                 alt="">
                            Detail Barang
                        </h2>

                        <div class="field">
                            <label for="deskripsi">Deskripsi Barang</label>
                            <textarea id="deskripsi" name="deskripsi"
                                      placeholder="Jelaskan ciri-ciri barang dan kondisi saat ditemukan"
                                      required></textarea>
                        </div>

                        <div class="field">
                            <label for="foto">Foto Barang</label>
                            <input type="file" id="foto" name="foto"
                                   accept="image/*">
                        </div>
                    </section>
                </div>
            </div>

            <div class="actions">
                <button type="button" class="action-btn cancel-btn"
                        onclick="window.location.href='{{ route('laporkan.pilih') }}'">
                    Batalkan
                </button>

                <button type="submit" class="action-btn submit-btn">
                    Laporkan
                </button>
            </div>
        </form>
    </main>

    
    <!-- MODAL KELUAR -->
    <div id="modalKeluar"
         style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">

        <div style="background:white; padding:45px 25px; border-radius:15px; text-align:center; width:min(780px,90%); box-shadow:0 4px 12px rgba(0,0,0,0.25);">

            <h2 style="font-size:30px; font-weight:400; margin-bottom:35px; line-height:1.5;">
                Apakah anda yakin untuk Keluar<br>ke Beranda?
            </h2>

            <div style="display:flex; justify-content:center; align-items:center; gap:25px; flex-wrap:wrap;">
                <button type="button"
                        onclick="window.location.href='{{ route('dashboard') }}'"
                        style="background:#0645bd; color:white; padding:12px 45px; border:0; border-radius:15px; font-size:28px; font-weight:bold; cursor:pointer;">
                    YA
                </button>

                <button type="button"
                        onclick="tutupModalKeluar()"
                        style="background:#c00; color:white; padding:12px 28px; border:0; border-radius:15px; font-size:28px; font-weight:bold; cursor:pointer;">
                    TIDAK
                </button>
            </div>
        </div>
    </div>

    <script>
        function bukaModalKeluar() {
            document.getElementById('modalKeluar').style.display = 'flex';
        }

        function tutupModalKeluar() {
            document.getElementById('modalKeluar').style.display = 'none';
        }

        document.getElementById('modalKeluar').addEventListener('click', function(event) {
            if (event.target === this) {
                tutupModalKeluar();
            }
        });
    </script>
</body>
</html>
