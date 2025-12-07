<?php
/**
 * File: admin\logout.php
 * Deskripsi: Halaman logout untuk admin panel
 * Fungsi: Menghancurkan sesi admin dan mengarahkan kembali ke halaman login
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
session_start();        // Memulai sesi untuk mengakses variabel sesi
session_unset();        // Menghapus semua variabel sesi
session_destroy();      // Menghancurkan sesi secara keseluruhan
header("location: login.php");  // Mengarahkan pengguna kembali ke halaman login
exit;                 // Menghentikan eksekusi script setelah redirect
?>
