<?php
/**
 * File: cv.php
 * Deskripsi: Halaman pendidikan yang menampilkan riwayat pendidikan pemilik CV
 * Fungsi: Menyajikan informasi pendidikan dalam bentuk timeline, mencakup jenjang
 *         pendidikan dari SD hingga pendidikan terakhir
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'header.php'; ?>
<!-- CSS inline untuk membuat efek timeline pendidikan -->
<style>.timeline-container{position:relative;padding:2rem 0}.timeline-container::before{content:'';position:absolute;top:0;left:50%;transform:translateX(-50%);width:4px;height:100%;background-color:var(--accent-color);border-radius:2px}.timeline-item{padding:1rem 2rem;position:relative;width:50%}.timeline-item:nth-child(odd){left:0;padding-right:4rem;text-align:right}.timeline-item:nth-child(even){left:50%;padding-left:4rem}.timeline-item::after{content:'';position:absolute;width:24px;height:24px;right:-12px;background-color:var(--primary-color);border:4px solid var(--accent-color);top:calc(50% - 12px);border-radius:50%;z-index:1}.timeline-item:nth-child(odd)::after{right:-12px}.timeline-item:nth-child(even)::after{left:-12px}.timeline-content{padding:1.5rem;background-color:var(--secondary-color);border-radius:8px;border:1px solid #dee2e6;box-shadow:0 4px 8px rgba(0,0,0,.05)}.timeline-content h4{color:var(--accent-color);font-weight:600}.timeline-content .date{font-weight:300;color:var(--text-secondary-color);font-size:.9rem}.timeline-img{width:80px;height:80px;border-radius:50%;object-fit:cover;margin-bottom:15px;border:3px solid var(--accent-color)}</style>
    <!-- Bagian CV - Menampilkan riwayat pendidikan dalam bentuk timeline -->
    <section class="section">
        <div class="container">
            <!-- Judul bagian pendidikan -->
            <h2 class="section-title" data-aos="fade-up">Pendidikan</h2>
            <!-- Container untuk timeline pendidikan -->
            <div class="timeline-container">
                <!-- Item timeline untuk jenjang SMK -->
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <h4>SMK Negeri 1 Bawang</h4>
                        <p>Jurusan Rekayasa Perangkat Lunak</p>
                        <span class="date">2024 - Sekarang</span>
                    </div>
                </div>
                <!-- Item timeline untuk jenjang MTS -->
                <div class="timeline-item" data-aos="fade-left">
                    <div class="timeline-content">
                        <h4>MTS Cokroaminoto Wanadadi</h4>
                        <span class="date">2021 - 2024</span>
                    </div>
                </div>
                <!-- Item timeline untuk jenjang SD -->
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <h4>SD Negeri 2 Luwung</h4>
                        <span class="date">2015 - 2021</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
