<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dinas Kesehatan Kota Pekanbaru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="marquee">Selamat Datang di Website Resmi Dinas Kesehatan Kota Pekanbaru</div>
    </div>

    <!-- HEADER -->
    <header>
        <div class="top-bar">
            <div class="logo">
                <img src="img/images (2).png" alt="Logo Kota">
                <h1>Dinas Kesehatan Kota Pekanbaru</h1>
            </div>

            <!-- Tombol Hamburger -->
            <div class="menu-toggle" id="menu-toggle">☰</div>

            <nav class="navbar" id="navbar">
                <ul>
                    <li><a href="#">Beranda</a></li>

                    <li class="dropdown">
                        <a href="#">Profil <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Visi & Misi</a></li>
                            <li><a href="#">Struktur Organisasi</a></li>
                            <li><a href="#">Tugas & Fungsi</a></li>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="#">Informasi <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Berita</a></li>
                            <li><a href="#">Pengumuman</a></li>
                            <li><a href="#">Agenda</a></li>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="#">Layanan <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Pelayanan Kesehatan</a></li>
                            <li><a href="#">Program & Kegiatan</a></li>
                            <li><a href="#">Kontak Kami</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#">Galeri <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Galeri Foto</a></li>
                            <li><a href="#">Galeri Video</a></li>
                        </ul>
                    </li>

                    <li><a href="masukan.php">Masukan</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- SLIDER -->
    <div class="slider">
        <div class="slides">
            <img src="https://picsum.photos/1200/420?random=1" alt="Slide 1" class="active">
            <img src="https://picsum.photos/1200/420?random=2" alt="Slide 2">
            <img src="https://picsum.photos/1200/420?random=3" alt="Slide 3">
        </div>

        <button class="prev">❮</button>
        <button class="next">❯</button>
        <div class="dots"></div>
    </div>

    <!-- KATEGORI -->
    <section class="kategori">
        <div class="kategori-item">
            <div class="icon">
                <!-- Ikon Berita -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#007acc" viewBox="0 0 24 24">
                    <path d="M21 6h-18v13c0 1.104.896 2 2 2h14c1.104 0 2-.896 
                    2-2v-13zm-2 13h-14v-11h14v11zm-3-8h-8v-2h8v2zm0 4h-8v-2h8v2z" />
                </svg>
            </div>
            <h3>Berita</h3>
            <p>210 Data →</p>
        </div>

        <div class="kategori-item">
            <div class="icon">
                <!-- Ikon Pengumuman -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#007acc" viewBox="0 0 24 24">
                    <path d="M3 11v2h2l3 9h2l-3-9h6v-2h-7l-1-3h-2zm19-2v6h-2v3h-2v-3h-4v-6h8z" />
                </svg>
            </div>
            <h3>Pengumuman</h3>
            <p>3 Data →</p>
        </div>

        <div class="kategori-item" onclick="window.location.href='masukan.php'" style="cursor: pointer;">
            <div class="icon">
                <!-- Ikon Kotak Surat (Masukan) -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#007acc" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 
                    2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 
                    4-8 5-8-5V6l8 5 8-5v2z" />
                </svg>
            </div>
            <h3>Masukan</h3>
            <p>Kritik & Saran</p>
        </div>

        <div class="kategori-item">
            <div class="icon">
                <!-- Ikon Video -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#007acc" viewBox="0 0 24 24">
                    <path d="M17 10.5v-3c0-.55-.45-1-1-1h-10c-.55 
                    0-1 .45-1 1v9c0 .55.45 1 1 
                    1h10c.55 0 1-.45 1-1v-3l4 
                    4v-10l-4 4z" />
                </svg>
            </div>
            <h3>Galeri</h3>
            <p>2 Data →</p>
        </div>

        <div class="kategori-item">
            <div class="icon">
                <!-- Ikon Info Publik -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#007acc" viewBox="0 0 24 24">
                    <path d="M12 2c5.514 0 10 4.486 10 
                    10s-4.486 10-10 10-10-4.486-10-10 
                    4.486-10 10-10zm0 
                    2c-4.411 0-8 3.589-8 8 0 4.411 
                    3.589 8 8 8 4.411 0 8-3.589 
                    8-8 0-4.411-3.589-8-8-8zm-.5 
                    4h1v5h-1v-5zm.5 9c-.552 0-1-.448-1-1s.448-1 
                    1-1 1 .448 1 1-.448 1-1 1z" />
                </svg>
            </div>
            <h3>Info Publik</h3>
            <p>9 Data →</p>
        </div>

        <div class="kategori-item">
            <div class="icon">
                <!-- Ikon Agenda -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#007acc" viewBox="0 0 24 24">
                    <path d="M19 4h-1v-2h-2v2h-8v-2h-2v2h-1c-1.104 
                    0-2 .896-2 2v14c0 1.104.896 2 
                    2 2h14c1.104 0 2-.896 
                    2-2v-14c0-1.104-.896-2-2-2zm0 
                    16h-14v-10h14v10zm0-12h-14v-2h14v2z" />
                </svg>
            </div>
            <h3>Agenda</h3>
            <p>3 Data →</p>
        </div>
    </section>


    <!-- CONTENT -->
    <div class="content">
        <h2>Informasi dan Pelayanan Kesehatan untuk Masyarakat Pekanbaru</h2>
        <p>
            Website ini menyediakan berbagai informasi mengenai pelayanan kesehatan, program unggulan,
            serta kegiatan Dinas Kesehatan dalam meningkatkan derajat kesehatan masyarakat Kota Pekanbaru.
        </p>
    </div>

    <!-- FOOTER -->
    <footer>
        &copy; 2025 Dinas Kesehatan Kota Pekanbaru. All rights reserved.
    </footer>

    <!-- ===== POPUP LAYANAN DINAS KESEHATAN ===== -->
    <div id="popup-iklan" class="popup-iklan">
        <div class="popup-content popup-with-image">
            <span class="close-popup">&times;</span>

            <img src="https://dinkes.pekanbaru.go.id/assets/img/layanan.jpg" alt="Pelayanan Dinas Kesehatan"
                class="popup-image">

            <div class="popup-text">
                <h3>🩺 Pelayanan Kesehatan Masyarakat</h3>
                <p>
                    Dinas Kesehatan Kota Pekanbaru berkomitmen memberikan pelayanan terbaik untuk masyarakat,
                    mulai dari <b>pelayanan kesehatan dasar</b> hingga <b>program pencegahan penyakit menular</b>.
                </p>
                <ul>
                    <li>✅ Pelayanan di Puskesmas dan Klinik</li>
                    <li>✅ Vaksinasi & Imunisasi</li>
                    <li>✅ Konsultasi Gizi & Kesehatan Ibu-Anak</li>
                    <li>✅ Layanan Pengaduan dan Informasi</li>
                </ul>
                <a href="https://dinkes.pekanbaru.go.id" target="_blank" class="btn-popup">Kunjungi Website Resmi</a>
            </div>
        </div>
    </div>

    <script src="index.js"></script>


</body>

</html>