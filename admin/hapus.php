<?php
/**
 * File: admin\hapus.php
 * Deskripsi: Halaman untuk menghapus data artikel atau pesan dari database
 * Fungsi: Menyediakan fungsionalitas untuk menghapus artikel atau pesan berdasarkan
 *         ID dan jenis data yang ditentukan melalui parameter GET
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
session_start();
// Memeriksa apakah pengguna sudah login sebagai admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Jika tidak, arahkan ke halaman login
    header("location: login.php");
    exit;
}
include '../koneksi.php';

// Periksa apakah parameter ID dan jenis telah disediakan
if (isset($_GET['id']) && isset($_GET['jenis'])) {
    // Escape ID untuk mencegah SQL injection
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    // Ambil jenis data yang akan dihapus (pesan atau artikel)
    $jenis = $_GET['jenis'];

    if ($jenis == 'pesan') {
        // Hapus pesan dari tabel 'pesan'
        $sql = "DELETE FROM pesan WHERE id = $id";
        if (mysqli_query($koneksi, $sql)) {
            // Kembali ke halaman lihat_pesan.php dengan status sukses setelah berhasil
            header("location: lihat_pesan.php?status=sukses_hapus");
            exit;
        } else {
            // Jika terjadi error, tampilkan pesan error
            echo "Error: " . mysqli_error($koneksi);
        }
    } elseif ($jenis == 'artikel') {
        // Logika untuk menghapus artikel
        // Ambil nama gambar untuk menghapus file dari server
        $res = mysqli_query($koneksi, "SELECT image FROM articles WHERE id = $id");
        if ($row = mysqli_fetch_assoc($res)) {
            $image_name = $row['image'];
            // Jika artikel memiliki gambar, hapus file gambar dari server
            if (!empty($image_name)) {
                $file_path = "../uploads/" . $image_name;
                if (file_exists($file_path)) {
                    unlink($file_path);  // Menghapus file gambar
                }
            }
        }

        // Hapus record dari database
        $sql = "DELETE FROM articles WHERE id = $id";
        if (mysqli_query($koneksi, $sql)) {
            // Kembali ke halaman index.php dengan status sukses setelah berhasil
            header("location: index.php?status=sukses_hapus");
            exit;
        } else {
            // Jika terjadi error, tampilkan pesan error
            echo "Error: " . mysqli_error($koneksi);
        }
    } else {
        // Jika jenis tidak valid, kembali ke halaman index
        header("location: index.php");
        exit;
    }
} else {
    // Jika parameter tidak lengkap, kembali ke halaman index
    header("location: index.php");
    exit;
}
?>