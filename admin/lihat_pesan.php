<?php
/**
 * File: admin\lihat_pesan.php
 * Deskripsi: Halaman admin untuk melihat dan mengelola pesan masuk dari pengunjung website
 * Fungsi: Menampilkan daftar pesan yang dikirim oleh pengunjung melalui formulir kontak
 *         dengan kemampuan untuk menghapus pesan yang tidak diperlukan
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
session_start();
// Memeriksa apakah pengguna sudah login sebagai admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Jika tidak, arahkan ke halaman login
    header('Location: login.php');
    exit;
}

include '../koneksi.php';

// Query untuk mengambil semua data pesan, diurutkan dari yang terbaru
$query = "SELECT id, nama, email, pesan, waktu_kirim FROM pesan ORDER BY waktu_kirim DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Pesan - Admin</title>
    <!-- Link ke CSS Bootstrap untuk desain responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link ke CSS kustom -->
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <!-- Navbar admin -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-nav fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Link ke dashboard admin -->
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <!-- Link ke halaman lihat pesan (aktif) -->
                    <li class="nav-item"><a class="nav-link active" href="lihat_pesan.php">Lihat Pesan</a></li>
                    <!-- Link untuk logout -->
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 100px;">
        <!-- Judul halaman -->
        <h2 class="section-title">Pesan Masuk</h2>

        <!-- Menampilkan pesan sukses jika pesan berhasil dihapus -->
        <?php if(isset($_GET['status']) && $_GET['status'] == 'sukses_hapus'): ?>
            <div class="alert alert-success">Pesan berhasil dihapus.</div>
        <?php endif; ?>

        <!-- Tabel untuk menampilkan daftar pesan -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>           <!-- Kolom nomor urut -->
                        <th scope="col">Waktu Kirim</th> <!-- Kolom waktu pengiriman pesan -->
                        <th scope="col">Nama</th>        <!-- Kolom nama pengirim -->
                        <th scope="col">Email</th>       <!-- Kolom email pengirim -->
                        <th scope="col">Pesan</th>       <!-- Kolom isi pesan -->
                        <th scope="col">Aksi</th>        <!-- Kolom aksi (hapus pesan) -->
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <th scope="row"><?php echo $i++; ?></th>  <!-- Nomor urut -->
                                <td><?php echo date('d M Y, H:i', strtotime($row['waktu_kirim'])); ?></td>  <!-- Waktu pengiriman dalam format yang mudah dibaca -->
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>  <!-- Nama pengirim -->
                                <td><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></td>  <!-- Email pengirim dengan tautan email -->
                                <td><?php echo nl2br(htmlspecialchars($row['pesan'])); ?></td>  <!-- Isi pesan dengan baris baru dipertahankan -->
                                <td>
                                    <!-- Tombol untuk menghapus pesan -->
                                    <a href="hapus.php?jenis=pesan&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <!-- Pesan jika tidak ada pesan yang masuk -->
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pesan yang masuk.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Skrip Bootstrap untuk komponen interaktif -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
