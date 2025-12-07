<?php
/**
 * File: portofolio.php
 * Deskripsi: Halaman portofolio yang menampilkan proyek-proyek yang pernah dikerjakan
 * Fungsi: Menyajikan informasi tentang proyek-proyek yang telah dibuat, termasuk
 *         deskripsi singkat dan tautan ke demo atau prototipe
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'header.php'; ?>

    <!-- Bagian Portofolio - Menampilkan proyek-proyek yang pernah dikerjakan -->
    <section class="section">
        <div class="container">
            <!-- Judul bagian portofolio -->
            <h2 class="section-title" data-aos="fade-up">Portofolio Proyek</h2>
            <!-- Baris untuk mengatur tata letak kartu proyek -->
            <div class="row">
                <!-- Proyek 1 - Web Toko -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100">
                        <!-- Gambar proyek dengan parameter waktu untuk mencegah caching -->
                        <img src="images/project1.png?t=<?php echo time(); ?>" class="card-img-top" alt="Proyek 1">
                        <div class="card-body">
                            <h5 class="card-title">Web Toko </h5>
                            <!-- Deskripsi singkat proyek -->
                            <p class="card-text text-secondary-color">Aplikasi e-commerce yang dibangun untuk menyediakan platform jual beli online yang modern dan responsif. Dilengkapi dengan manajemen produk, keranjang belanja, dan proses checkout yang aman.</p>
                            <!-- Tautan ke demo proyek -->
                            <a href="http://mazdarma.haryaananta.my.id/" class="btn btn-custom btn-sm" target="_blank">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <!-- Proyek 2 - Prototype Tiket Serulingmas -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="card h-100">
                        <!-- Gambar proyek -->
                        <img src="images/project2.png" class="card-img-top" alt="Proyek 2">
                        <div class="card-body">
                            <h5 class="card-title">Memuat Prototype</h5>
                            <!-- Deskripsi singkat proyek -->
                            <p class="card-text text-secondary-color">Membuat prototype alur pemesanan tiket serulingmas Banjarnegara.</p>
                            <!-- Tautan ke demo proyek -->
                            <a href="https://www.figma.com/proto/7DI8QgH6VcIyTW0641AP7S/PSAS_HARYA-ANANTA-DARMA?node-id=1-20&starting-point-node-id=23%3A281" class="btn btn-custom btn-sm" target="_blank">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <!-- Proyek 3 - Smart Kelas -->
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="card h-100">
                        <!-- Gambar proyek dengan parameter waktu untuk mencegah caching -->
                        <img src="images/project3baru.png?t=<?php echo time(); ?>" class="card-img-top" alt="Proyek 3">
                        <div class="card-body">
                            <h5 class="card-title">Smart Kelas</h5>
                            <!-- Deskripsi singkat proyek -->
                            <p class="card-text text-secondary-color">Website Smart Kelas untuk absensi siswa dan penjadwalan pelajaran.</p>
                            <!-- Tautan ke demo proyek -->
                            <a href="http://smartkelas.haryaananta.my.id/index.php" class="btn btn-custom btn-sm" target="_blank">Lihat Detail</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
