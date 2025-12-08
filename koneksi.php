<?php
/**
 * File: koneksi.php
 * Deskripsi: File konfigurasi koneksi database
 * Fungsi: Menyediakan koneksi ke database MySQL untuk digunakan oleh halaman-halaman lain
 *         dalam aplikasi website CV
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */

// Konfigurasi koneksi database
$host = "localhost";          // Host database (localhost untuk lokal)
$user = "root";               // Nama pengguna database
$pass = "apkharya";           // Kata sandi database
$db   = "ananta_db";               // Nama database

// Membuat koneksi ke database menggunakan fungsi mysqli_connect
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Memeriksa apakah koneksi berhasil dibuat
if (!$koneksi) {
    // Jika koneksi gagal, hentikan eksekusi script dan tampilkan pesan error
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
