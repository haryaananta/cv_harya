<?php
/**
 * File: artikel_detail.php
 * Deskripsi: Halaman detail artikel yang menampilkan isi lengkap dari satu artikel tertentu
 * Fungsi: Menyajikan isi lengkap artikel berdasarkan ID yang diterima dari URL,
 *         termasuk judul, tanggal publikasi, gambar, dan konten lengkap artikel
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'koneksi.php';        // Mengimpor file koneksi database

// Memeriksa apakah ID artikel telah disediakan di URL
if (!isset($_GET['id'])) {
    // Jika tidak ada ID, arahkan kembali ke halaman artikel utama
    header('Location: artikel.php');
    exit();
}

// Mengambil ID artikel dari parameter URL
$id = $_GET['id'];
// Query database untuk mendapatkan artikel dengan ID tertentu
$result = mysqli_query($koneksi, "SELECT * FROM articles WHERE id = $id");
$article = mysqli_fetch_assoc($result);

// Memeriksa apakah artikel ditemukan
if (!$article) {
    // Jika tidak ditemukan, tampilkan pesan dan hentikan eksekusi
    echo "Artikel tidak ditemukan.";
    exit();
}

include 'header.php';         // Mengimpor file header yang berisi struktur dasar HTML
?>

<style>
/* Gaya untuk header artikel */
.article-header {
    text-align: center;
    margin-bottom: 40px;
}
.article-header h1 {
    color: var(--accent-color);
    font-weight: 700;
}
.article-header .meta {
    color: var(--text-secondary-color);
    font-size: 0.9rem;
}
.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin-bottom: 20px;
}
.article-content {
    line-height: 1.8;
    color: var(--text-color);
}
</style>

<!-- Bagian Detail Artikel - Menampilkan isi lengkap satu artikel -->
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header artikel yang berisi judul dan metadata -->
                <div class="article-header" data-aos="fade-up">
                    <!-- Judul artikel -->
                    <h1><?php echo htmlspecialchars($article['title']); ?></h1>
                    <!-- Metadata artikel (tanggal publikasi) -->
                    <div class="meta">
                        <span>Diposting pada <?php echo date('d F Y', strtotime($article['created_at'])); ?></span>
                    </div>
                </div>

                <!-- Konten artikel -->
                <div class="article-content" data-aos="fade-up" data-aos-delay="200">
                    <?php if(!empty($article['image'])): ?>
                        <!-- Gambar artikel jika ada -->
                        <img src="uploads/<?php echo htmlspecialchars($article['image']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="img-fluid rounded mb-4">
                    <?php endif; ?>
                    <!-- Isi lengkap artikel -->
                    <div>
                        <?php echo $article['content']; ?>
                    </div>
                </div>

                <!-- Tombol kembali ke daftar artikel -->
                <div class="text-center mt-5">
                    <a href="artikel.php" class="btn btn-custom"><i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Artikel</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
