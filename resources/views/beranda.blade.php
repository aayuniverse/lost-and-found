<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TEMUBARANG | Campus Lost & Found</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head>
<body>

<header class="navbar">
    <div class="nav-inner">
        <a href="{{ url('/beranda') }}" class="brand">
            <img src="{{ asset('images/logo-temubarang.png') }}" alt="Logo TEMUBARANG">
        </a>
    </div>
</header>

<main>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-decoration circle-one"></div>
        <div class="hero-decoration circle-two"></div>

        <div class="hero-inner">
            <div class="hero-copy">
                <span class="eyebrow">CAMPUS LOST &amp; FOUND PLATFORM</span>

                <h1>
                    Kehilangan barang<br>
                    di kampus?<br>
                    Temukan kembali<br>
                    di <span>TEMUBARANG</span>
                </h1>

                <p>
                    Platform campus lost &amp; found yang membantu mahasiswa
                    melaporkan barang hilang dan menemukan kembali barang
                    yang ditemukan di lingkungan kampus dengan lebih mudah
                    dan cepat.
                </p>

                <a href="{{ route('login') }}" class="btn btn-masuk">
                    Masuk
                </a>
            </div>

            <div class="hero-visual">
                <div class="hero-campus"></div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about">
        <div class="about-inner">
            <div class="about-description">
                <span class="section-label">KENALI PLATFORM KAMI</span>
                <h2>Apa itu TEMUBARANG?</h2>
                <div class="title-line"></div>

                <p>
                    TEMUBARANG adalah platform digital yang memfasilitasi
                    mahasiswa melaporkan barang hilang maupun barang yang
                    ditemukan di lingkungan kampus. Dengan sistem yang
                    sederhana dan mudah digunakan, mahasiswa dapat saling
                    membantu menemukan kembali barang yang hilang.
                </p>
            </div>

            <div class="student-visual">
                <div class="student-glow"></div>

                <img
                    src="{{ asset('images/mahasiswa.png') }}"
                    alt="Mahasiswa pengguna TEMUBARANG"
                >

                <p class="student-note">
                    Satu langkah lebih dekat ke barangmu kembali!
                </p>
            </div>

            <!-- CTA -->
            <div class="about-cta">
                <div class="cta-icon">✓</div>

                <div class="cta-copy">
                    <h3>Kehilangan Sesuatu?</h3>
                    <p>
                        Laporkan barang yang hilang dan lihat daftar barang
                        yang telah ditemukan oleh mahasiswa lain di sekitar kampus.
                    </p>
                </div>

                <a href="{{ route('login') }}" class="btn btn-cari">
                    Cari Barang <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- BARANG TERBARU -->
    <section class="latest" id="barang-terbaru">
        <div class="latest-inner">

            <div class="latest-heading">
                <div>
                    <span class="section-label">INFORMASI TERKINI</span>
                    <h2>Barang Terbaru</h2>
                    <div class="title-line"></div>
                </div>
            </div>

            <!-- BARANG TERBARU DINAMIS -->
@if ($laporan->count() > 0)

    <div class="latest-items">
        @foreach ($laporan as $item)
            @php
                $foto = $item->foto->first();
            @endphp

            <a href="{{ route('barang.detail', $item->id_laporan) }}" class="latest-item-card">

                <div class="latest-item-image">
                    @if ($foto)
                        <img
                            src="{{ Str::startsWith($foto->url_foto, ['http://', 'https://']) ? $foto->url_foto : asset('storage/' . ltrim($foto->url_foto, '/')) }}"
                            alt="{{ $item->nama_barang }}"
                        >
                    @else
                        <img
                            src="{{ asset('images/lost-found-bg.png') }}"
                            alt="Foto barang"
                        >
                    @endif
                </div>

                <div class="latest-item-info">
                    <span class="latest-item-type type-{{ strtolower($item->jenis_laporan) }}">
                        {{ $item->jenis_laporan }}
                    </span>

                    <h3>{{ $item->nama_barang }}</h3>

                    <p class="latest-item-location">
                         {{ $item->lokasi_kejadian }}
                    </p>

                    <p class="latest-item-date">
                        {{ $item->tanggal_kejadian?->format('d M Y') ?? '-' }}
                    </p>
                </div>

                <span class="latest-item-btn">Lihat Detail</span>

            </a>
        @endforeach
    </div>

@else

    <div class="empty-items">
        <div class="empty-icon">
            <img
                src="{{ asset('images/lost-found-bg.png') }}"
                alt=""
            >
        </div>

        <h3>Belum Ada Barang Terbaru</h3>

        <p>
            Laporan barang yang telah dipublikasikan akan muncul di sini.
        </p>
    </div>

@endif

        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="footer">
    <p>
        <strong>TEMUBARANG</strong> — Campus Lost &amp; Found Platform
    </p>

    <span>
        Membantu menemukan kembali barang yang berarti.
    </span>
</footer>

</body>
</html>
