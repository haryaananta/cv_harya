<?php
/**
 * File: tentang.php
 * Deskripsi: Halaman tentang saya yang menampilkan informasi pribadi pemilik CV
 * Fungsi: Menyediakan informasi detail tentang pemilik CV, termasuk foto profil,
 *         informasi pribadi, keahlian utama, dan hobi
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'header.php'; ?>

    <!-- Bagian Tentang Saya - Menyediakan informasi pribadi pemilik CV -->
    <section class="section">
        <div class="container">
            <!-- Judul bagian tentang -->
            <h2 class="section-title" data-aos="fade-up">Tentang Saya</h2>
            <!-- Baris untuk mengatur tata letak foto dan teks -->
            <div class="row align-items-center">
                <!-- Kolom untuk foto profil -->
                <div class="col-md-4 text-center mb-4 mb-md-0" data-aos="fade-right" data-aos-delay="200">
                    <!-- Gambar profil dengan efek bayangan -->
                    <img src="images/PROFIL_HARYA.jpeg" class="img-fluid rounded shadow-lg" alt="Foto Profil">
                </div>
                <!-- Kolom untuk informasi pribadi -->
                <div class="col-md-8" data-aos="fade-left" data-aos-delay="400">
                    <!-- Paragraf yang berisi informasi identitas dan tujuan -->
                    <p class="text-secondary-color">Hallo,perkenalkan saya Harya Ananta Darma seorang pelajar SMKN 1 BAWANG kelas XI jurusan PPLG,saya mempunyai
                        cita-cita yaitu menjadi programer
                    </p>
                    <!-- Bagian keahlian utama -->
                    <h4 class="mt-4" style="color: var(--accent-color);">Keahlian Utama</h4>
                    <ul class="list-unstyled text-secondary-color">
                        <li><i class="fas fa-check-circle text-accent me-2"></i> HTML, CSS, & JavaScript</li>
                        <li><i class="fas fa-check-circle text-accent me-2"></i> MySQL Databases</li>
                        <li><i class="fas fa-check-circle text-accent me-2"></i> Corel Draw</li>
                        <li><i class="fas fa-check-circle text-accent me-2"></i> Canva</li>
                    </ul>

                    <!-- Bagian hobi -->
                    <h4 class="mt-4" style="color: var(--accent-color);">Hobi</h4>
                    <ul class="list-unstyled text-secondary-color">
                        <li><i class="fas fa-book me-2"></i> Membaca Buku</li>
                        <li><i class="fas fa-code me-2"></i> Koding</li>
                        <li><i class="fas fa-music me-2"></i> Mendengarkan Musik</li>
                        <li><i class="fas fa-camera me-2"></i> Fotografi</li>
                        <li><i class="fas fa-fish me-2"></i> Memancing</li>
                        <li><i class="fas fa-motorcycle me-2"></i> Bermain Motor</li>
                        <li><i class="fas fa-running me-2"></i> Running</li>
                        <li><i class="fas fa-hiking me-2"></i> Hiking</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
