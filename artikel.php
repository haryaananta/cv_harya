<?php
/**
 * File: artikel.php
 * Deskripsi: Halaman artikel yang menampilkan daftar artikel dari database
 * Fungsi: Menyediakan tampilan daftar artikel yang telah dipublikasikan dengan
 *         fitur pencitraan artikel dan tautan ke detail artikel
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'koneksi.php';        // Mengimpor file koneksi database
include 'header.php';         // Mengimpor file header yang berisi struktur dasar HTML

// Mengambil semua artikel dari database, diurutkan dari yang terbaru
$result = mysqli_query($koneksi, "SELECT * FROM articles ORDER BY created_at DESC");
?>

<style>
/* Gaya untuk kartu artikel - efek transisi saat hover */
.article-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.article-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px var(--shadow-color);
}
.article-card .card-img-top {
    height: 200px;
    object-fit: cover;
}
.article-card .card-body {
    display: flex;
    flex-direction: column;
}
.article-card .card-title {
    color: var(--accent-color);
}
.article-card .card-text {
    flex-grow: 1;
}
</style>

<!-- Bagian Artikel - Menampilkan daftar artikel -->
<section class="section">
    <div class="container">
        <!-- Judul bagian artikel -->
        <h2 class="section-title" data-aos="fade-up">Artikel Terbaru</h2>
        <!-- Baris untuk mengatur tata letak kartu artikel -->
        <div class="row">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <!-- Satu kartu artikel -->
                    <div class="col-md-4 mb-4" data-aos="fade-up">
                        <div class="card h-100 article-card">
                            <?php if(!empty($row['image'])): ?>
                                <!-- Gambar artikel dari upload -->
                                <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <?php else: ?>
                                <!-- Gambar placeholder jika artikel tidak memiliki gambar -->
                                <img src="https://via.placeholder.com/300x200.png?text=No+Image" class="card-img-top" alt="Placeholder Image">
                            <?php endif; ?>
                            <div class="card-body">
                                <!-- Judul artikel -->
                                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <!-- Ringkasan isi artikel (maksimal 100 karakter) -->
                                <p class="card-text text-secondary-color"><?php echo substr(strip_tags($row['content']), 0, 100) . '...'; ?></p>
                                <!-- Tautan ke halaman detail artikel -->
                                <a href="artikel_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-custom btn-sm mt-auto align-self-start">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <!-- Pesan jika tidak ada artikel yang ditemukan -->
                <div class="col-12 text-center">
                    <p class="text-secondary-color">Belum ada artikel yang dipublikasikan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
