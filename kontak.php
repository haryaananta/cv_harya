<?php
/**
 * File: kontak.php
 * Deskripsi: Halaman kontak yang menyediakan formulir untuk pengunjung menghubungi pemilik CV
 * Fungsi: Menyediakan formulir kontak untuk pengiriman pesan ke pemilik CV, serta informasi
 *         kontak langsung dan peta lokasi
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'koneksi.php';         // Mengimpor file koneksi database
$pesan_sukses = '';           // Variabel untuk menyimpan pesan sukses
$pesan_error = '';             // Variabel untuk menyimpan pesan error

// Memproses formulir ketika metode permintaan adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan bersihkan data dari form untuk mencegah SQL injection
    $nama = isset($_POST['nama']) ? mysqli_real_escape_string($koneksi, $_POST['nama']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($koneksi, $_POST['email']) : '';
    $pesan = isset($_POST['pesan']) ? mysqli_real_escape_string($koneksi, $_POST['pesan']) : '';

    // Validasi dasar untuk memastikan semua field terisi dengan benar
    if (!empty($nama) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($pesan)) {
        // Siapkan dan eksekusi query untuk menyimpan pesan ke database
        $query = "INSERT INTO pesan (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
        if (mysqli_query($koneksi, $query)) {
            // Jika berhasil disimpan, tampilkan pesan sukses
            $pesan_sukses = "Pesan Anda telah berhasil terkirim! Terima kasih.";
        } else {
            // Jika gagal disimpan, tampilkan pesan error
            $pesan_error = "Maaf, terjadi kesalahan pada server. Silakan coba lagi nanti.";
        }
    } else {
        // Jika validasi gagal, tampilkan pesan error
        $pesan_error = "Harap isi semua kolom dengan benar, termasuk format email yang valid.";
    }
}
include 'header.php';          // Mengimpor file header yang berisi struktur dasar HTML
?>

    <!-- Bagian Kontak - Menyediakan formulir dan informasi kontak -->
    <section class="section">
        <div class="container">
            <!-- Judul bagian kontak -->
            <h2 class="section-title" data-aos="fade-up">Hubungi Saya</h2>
            <!-- Baris untuk mengatur tata letak formulir dan peta -->
            <div class="row">
                <!-- Kolom untuk formulir kontak dan informasi -->
                <div class="col-lg-7 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
                    <h4 style="color: var(--accent-color);">Kirim Pesan</h4>

                    <!-- Tampilkan pesan sukses jika ada -->
                    <?php if($pesan_sukses): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $pesan_sukses; ?>
                        </div>
                    <?php endif; ?>
                    <!-- Tampilkan pesan error jika ada -->
                    <?php if($pesan_error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $pesan_error; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulir kontak -->
                    <form action="kontak.php" method="POST">
                        <div class="mb-3">
                            <!-- Input untuk nama -->
                            <label for="name" class="form-label text-secondary-color">Nama</label>
                            <input type="text" class="form-control" id="name" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <!-- Input untuk email -->
                            <label for="email" class="form-label text-secondary-color">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <!-- Input untuk pesan -->
                            <label for="message" class="form-label text-secondary-color">Pesan</label>
                            <textarea class="form-control" id="message" name="pesan" rows="5" required></textarea>
                        </div>
                        <!-- Tombol kirim pesan -->
                        <button type="submit" class="btn btn-custom">Kirim Pesan</button>
                    </form>

                    <hr class="my-5">

                    <!-- Informasi kontak langsung -->
                    <h4 style="color: var(--accent-color);">Informasi Kontak</h4>
                    <ul class="list-unstyled" style="color: var(--text-secondary-color);">
                        <li class="mb-3">
                            <!-- Alamat email -->
                            <i class="fas fa-envelope fa-fw me-2"></i> haryaananta1@gmail.com
                        </li>
                        <li class="mb-3">
                            <!-- Nomor telepon -->
                            <i class="fas fa-phone fa-fw me-2"></i> +62 8822 8112 2311
                        </li>
                        <li class="mb-3">
                            <!-- Alamat -->
                            <i class="fas fa-map-marker-alt fa-fw me-2"></i> Desa Luwung Rt 05 Rw 01 , Kecamatan Rakit , Kabupaten Banjarnegara
                        </li>
                    </ul>
                </div>

                <!-- Kolom untuk peta Google Maps -->
                <div class="col-lg-5" data-aos="fade-left" data-aos-delay="400">
                    <h4 style="color: var(--accent-color);">Lokasi Saya</h4>
                    <!-- Embed Google Maps -->
                    <div class="ratio ratio-16x9 rounded" style="overflow: hidden;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d494.5744954096796!2d109.59382565076626!3d-7.399086566573818!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sid!4v1756294214100!5m2!1sen!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>