<?php
/**
 * File: index.php
 * Deskripsi: Halaman utama website CV pribadi
 * Fungsi: Menampilkan halaman depan yang berisi informasi pengantar tentang pemilik CV
 *         Halaman ini menggunakan header dan footer dari file terpisah
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'header.php'; ?>

    <!-- Bagian Hero - Menampilkan informasi pengantar pengguna -->
    <header class="hero">
        <div class="container">
            <!-- Teks sapaan -->
            <h3 data-aos="fade-right" data-aos-delay="100">Halo, saya</h3>
            <!-- Nama lengkap pemilik CV -->
            <h1 data-aos="fade-right" data-aos-delay="200">Harya Ananta Darma</h1>
            <!-- Posisi atau status saat ini -->
            <h3 data-aos="fade-right" data-aos-delay="300">Seorang Pelajar Smkn 1 Bawang</h3>
            <!-- Deskripsi singkat tentang minat dan tujuan -->
            <p class="lead text-secondary-color" data-aos="fade-up" data-aos-delay="500">
                Selamat datang di website pribadi saya. Saya bersemangat tentang teknologi dan desain, dan senang membangun aplikasi web yang bermanfaat dan indah.
            </p>
            <!-- Tombol untuk mengarahkan ke halaman tentang -->
            <a href="tentang.php" class="btn btn-custom" data-aos="fade-up" data-aos-delay="700">Kenali Saya Lebih Jauh</a>
        </div>
    </header>

<?php include 'footer.php'; ?>
