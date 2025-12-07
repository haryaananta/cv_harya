<?php
/**
 * File: admin\tambah.php
 * Deskripsi: Halaman untuk menambah artikel baru ke dalam database
 * Fungsi: Menyediakan formulir untuk menambahkan judul, konten, dan gambar artikel
 *         baru serta menyimpannya ke database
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

// Variabel untuk menyimpan data form dan pesan error
$title = $content = '';
$error = '';

// Proses formulir jika permintaan adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan bersihkan data dari formulir
    $title = mysqli_real_escape_string($koneksi, $_POST['title']);
    $content = mysqli_real_escape_string($koneksi, $_POST['content']);
    $image_name = '';  // Nama gambar default kosong

    // Validasi apakah judul dan konten tidak kosong
    if (empty($title) || empty($content)) {
        $error = "Judul dan Konten tidak boleh kosong.";
    } else {
        // Jika ada file gambar yang diunggah
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/";
            // Buat direktori uploads jika belum ada
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            // Simpan nama gambar
            $image_name = basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;
            // Pindahkan file gambar ke direktori uploads
            move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        }

        // Query untuk menyimpan artikel baru ke database
        $sql = "INSERT INTO articles (title, content, image) VALUES ('$title', '$content', '$image_name')";
        if (mysqli_query($koneksi, $sql)) {
            // Jika berhasil, arahkan kembali ke halaman index dengan status sukses
            header("location: index.php?status=sukses_tambah");
            exit;
        } else {
            // Jika gagal, simpan pesan error
            $error = "Gagal menambahkan artikel: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Artikel | Admin</title>
    <!-- Link ke CSS Bootstrap untuk desain responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link ke CSS kustom -->
    <link rel="stylesheet" href="../style.css">
    <!-- Skrip TinyMCE untuk editor teks kaya -->
    <script src="https://cdn.tiny.cloud/1/mz6bzq9aw7vp2xlwpcia0zv8iutiapyez2zvluzgwmljp2no/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
</head>
<body>
    <!-- Navbar admin -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-nav fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Panel</a>
        </div>
    </nav>

    <!-- Bagian konten halaman -->
    <section class="section">
        <div class="container">
            <!-- Judul halaman -->
            <h2 class="section-title">Tambah Artikel Baru</h2>

            <!-- Tampilkan pesan error jika ada -->
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Formulir untuk menambah artikel baru -->
            <form action="tambah.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <!-- Input untuk judul artikel -->
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" id="title" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>
                <div class="mb-3">
                    <!-- Textarea untuk konten artikel (akan diinisialisasi dengan TinyMCE) -->
                    <label for="content" class="form-label">Konten</label>
                    <textarea name="content" class="form-control" id="content" rows="10"><?php echo htmlspecialchars($content); ?></textarea>
                </div>
                <div class="mb-3">
                    <!-- Input untuk mengunggah gambar -->
                    <label for="image" class="form-label">Gambar (Opsional)</label>
                    <input type="file" name="image" class="form-control" id="image">
                </div>
                <!-- Tombol untuk menyimpan artikel -->
                <button type="submit" class="btn btn-custom">Simpan</button>
                <!-- Tombol untuk membatalkan dan kembali ke dashboard -->
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </section>

    <!-- Inisialisasi editor TinyMCE untuk textarea konten -->
    <script>
        tinymce.init({
            selector: 'textarea#content',
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>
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
