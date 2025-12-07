<?php
/**
 * File: header.php
 * Deskripsi: File header yang digunakan di semua halaman website
 * Fungsi: Menyediakan struktur HTML dasar, tag meta, CSS, dan navigasi utama website
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */

// Mendapatkan nama file halaman saat ini untuk digunakan dalam judul dinamis
$page_title = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Informasi meta untuk karakter dan tampilan responsif -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul dinamis tergantung halaman yang sedang diakses -->
    <title>
        <?php
            // Menentukan judul halaman berdasarkan nama file
            switch ($page_title) {
                case 'index.php': echo 'Beranda'; break;      // Halaman utama
                case 'tentang.php': echo 'Tentang Saya'; break; // Halaman tentang
                case 'cv.php': echo 'Pendidikan'; break;     // Halaman pendidikan
                case 'pengalaman.php': echo 'Pengalaman'; break; // Halaman pengalaman
                case 'portofolio.php': echo 'Portofolio'; break; // Halaman portofolio
                case 'artikel.php': echo 'Artikel'; break;   // Halaman artikel
                case 'kontak.php': echo 'Kontak'; break;     // Halaman kontak
                default: echo 'CV Website';                  // Judul default
            }
        ?> | CV Website
    </title>
    <!-- Link ke CSS Bootstrap untuk desain responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link ke Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Link ke CSS kustom dengan parameter waktu untuk mencegah caching -->
    <link rel="stylesheet" href="style.css?t=<?php echo time(); ?>">
    <!-- Link ke AOS (Animate On Scroll) untuk efek animasi saat scroll -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<!-- Body website -->
<body>

    <!-- Navbar - Navigasi utama website -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-nav fixed-top">
        <div class="container">
            <!-- Brand/Logo website -->
            <a class="navbar-brand" href="index.php">CV Website</a>
            <!-- Tombol toggler untuk tampilan mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Konten navbar yang bisa di-collapse -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Link ke halaman beranda -->
                    <li class="nav-item"><a class="nav-link <?php if($page_title == 'index.php') echo 'active'; ?>" href="index.php">Beranda</a></li>
                    <!-- Link ke halaman tentang -->
                    <li class="nav-item"><a class="nav-link <?php if($page_title == 'tentang.php') echo 'active'; ?>" href="tentang.php">Tentang Saya</a></li>
                    <!-- Link ke halaman pendidikan -->
                    <li class="nav-item"><a class="nav-link <?php if($page_title == 'cv.php') echo 'active'; ?>" href="cv.php">Pendidikan</a></li>
                    <!-- Link ke halaman pengalaman -->
                    <li class="nav-item"><a class="nav-link <?php if($page_title == 'pengalaman.php') echo 'active'; ?>" href="pengalaman.php">Pengalaman</a></li>
                    <!-- Link ke halaman portofolio -->
                    <li class="nav-item"><a class="nav-link <?php if($page_title == 'portofolio.php') echo 'active'; ?>" href="portofolio.php">Portofolio</a></li>
                    <!-- Link ke halaman artikel -->
                    <li class="nav-item"><a class="nav-link <?php if($page_title == 'artikel.php') echo 'active'; ?>" href="artikel.php">Artikel</a></li>
                    <!-- Link ke halaman kontak -->
                    <li class="nav-item"><a class="nav-link <?php if($page_title == 'kontak.php') echo 'active'; ?>" href="kontak.php">Kontak</a></li>
                    <!-- Ikon toggle tema gelap/terang -->
                    <li class="nav-item ms-lg-3"><i class="fas fa-moon" id="theme-toggler"></i></li>
                </ul>
            </div>
        </div>
    </nav>
