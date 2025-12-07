<?php
/**
 * File: admin\index.php
 * Deskripsi: Dashboard admin untuk mengelola artikel dalam website CV
 * Fungsi: Menyediakan antarmuka untuk admin mengelola artikel (melihat, menambah, mengedit,
 *         dan menghapus artikel), serta melihat pesan dari pengunjung
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
session_start();  // Memulai sesi untuk mengelola autentikasi admin

// Memeriksa apakah pengguna sudah login sebagai admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Jika tidak, arahkan ke halaman login
    header("location: login.php");
    exit;
}
include '../koneksi.php';  // Mengimpor file koneksi database

// Mengambil semua artikel dari database, diurutkan dari yang terbaru
$result = mysqli_query($koneksi, "SELECT * FROM articles ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CV Website</title>
    <!-- Link ke CSS Bootstrap untuk desain responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link ke Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
                    <!-- Link ke halaman melihat pesan dari pengunjung -->
                    <li class="nav-item"><a class="nav-link" href="lihat_pesan.php">Lihat Pesan</a></li>
                    <!-- Link untuk logout -->
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten utama - Tabel pengelolaan artikel -->
    <section class="section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <!-- Judul halaman -->
                <h2 class="section-title" style="margin-bottom: 0;">Kelola Artikel</h2>
                <!-- Tombol untuk menambah artikel baru -->
                <a href="tambah.php" class="btn btn-custom">Tambah Artikel</a>
            </div>

            <!-- Menampilkan pesan sukses jika ada operasi (tambah, edit, hapus) yang berhasil -->
            <?php if(isset($_GET['status'])): ?>
                <div class="alert alert-success">
                    <?php
                        // Menampilkan pesan yang sesuai tergantung status yang diterima
                        if($_GET['status'] == 'sukses_tambah') echo "Artikel berhasil ditambahkan.";
                        if($_GET['status'] == 'sukses_edit') echo "Artikel berhasil diperbarui.";
                        if($_GET['status'] == 'sukses_hapus') echo "Artikel berhasil dihapus.";
                    ?>
                </div>
            <?php endif; ?>

            <!-- Tabel untuk menampilkan daftar artikel -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>          <!-- Kolom nomor urut -->
                            <th>Judul</th>       <!-- Kolom judul artikel -->
                            <th>Tanggal</th>     <!-- Kolom tanggal publikasi -->
                            <th>Aksi</th>        <!-- Kolom untuk aksi (edit, hapus) -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>  <!-- Nomor urut -->
                                <td><?php echo htmlspecialchars($row['title']); ?></td>  <!-- Judul artikel -->
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>  <!-- Tanggal -->
                                <td>
                                    <!-- Tombol edit - mengarah ke halaman edit dengan ID artikel -->
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <!-- Tombol hapus - mengarah ke halaman hapus dengan ID artikel -->
                                    <a href="hapus.php?jenis=artikel&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <!-- Pesan jika tidak ada artikel -->
                            <tr>
                                <td colspan="4" class="text-center">Belum ada artikel.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Skrip Bootstrap untuk komponen interaktif -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Menerapkan tema gelap jika disimpan di localStorage
        const body = document.body;
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
        }
    </script>
</body>
</html>