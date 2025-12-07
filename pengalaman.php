<?php
/**
 * File: pengalaman.php
 * Deskripsi: Halaman pengalaman organisasi yang menampilkan riwayat pengalaman
 *            organisasi/kegiatan ekstrakurikuler pemilik CV
 * Fungsi: Menyajikan informasi pengalaman organisasi dalam bentuk timeline, mencakup
 *         organisasi yang pernah diikuti dan peran yang dijalankan
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
include 'header.php'; ?>
<!-- CSS inline untuk membuat efek timeline pengalaman organisasi -->
<style>.timeline-container{position:relative;padding:2rem 0}.timeline-container::before{content:'';position:absolute;top:0;left:50%;transform:translateX(-50%);width:4px;height:100%;background-color:var(--accent-color);border-radius:2px}.timeline-item{padding:1rem 2rem;position:relative;width:50%}.timeline-item:nth-child(odd){left:0;padding-right:4rem;text-align:right}.timeline-item:nth-child(even){left:50%;padding-left:4rem}.timeline-item::after{content:'';position:absolute;width:24px;height:24px;right:-12px;background-color:var(--primary-color);border:4px solid var(--accent-color);top:calc(50% - 12px);border-radius:50%;z-index:1}.timeline-item:nth-child(odd)::after{right:-12px}.timeline-item:nth-child(even)::after{left:-12px}.timeline-content{padding:1.5rem;background-color:var(--secondary-color);border-radius:8px;border:1px solid #dee2e6;box-shadow:0 4px 8px rgba(0,0,0,.05)}.timeline-content h4{color:var(--accent-color);font-weight:600}.timeline-content .date{font-weight:300;color:var(--text-secondary-color);font-size:.9rem}</style>
    <!-- Bagian Pengalaman - Menampilkan riwayat pengalaman organisasi dalam bentuk timeline -->
    <section class="section">
        <div class="container">
            <!-- Judul bagian pengalaman organisasi -->
            <h2 class="section-title" data-aos="fade-up">Pengalaman Organisasi</h2>
            <!-- Container untuk timeline pengalaman organisasi -->
            <div class="timeline-container">
                <!-- Item timeline untuk organisasi PSPG -->
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <h4>Mengikuti Organisasi PSPG</h4>
                        <p><strong>SMKN 1 BAWANG</strong> - Banjarnegara</p>
                        <ul class="text-secondary-color" style="font-size: 0.9rem; text-align: left;">
                            <li>Berfokus pada pengembangan di bidang yang diminati.</li>
                            <li>Menyalurkan ide, mengorganisir kegiatan, dan menyelesaikan masalah yang relevan dengan jurusan.</li>
                            <li>Menggabungkan minat dengan kemampuan kepemimpinan untuk menciptakan lingkungan belajar yang inovatif.</li>
                        </ul>
                        <span class="date">2024 - Sekarang</span>
                    </div>
                </div>
                <!-- Item timeline untuk organisasi Pramuka -->
                <div class="timeline-item" data-aos="fade-left">
                    <div class="timeline-content">
                        <h4>Mengikuti Organisasi Pramuka</h4>
                        <p><strong>MTs Cokroaminoto Wanadadi</strong> - Banjarnegara</p>
                        <ul class="text-secondary-color" style="font-size: 0.9rem; text-align: left;">
                            <li>Mengembangkan diri di luar ranah akademis melalui keterampilan bertahan hidup dan kepemimpinan.</li>
                            <li>Membentuk pribadi yang tangguh, bertanggung jawab, dan mampu bekerja sama dalam tim.</li>
                            <li>Berkontribusi aktif dalam kegiatan sosial yang bermanfaat bagi masyarakat.</li>
                        </ul>
                        <span class="date">2022 - 2024</span>
                    </div>
                </div>
                <!-- Item timeline untuk organisasi OSIM -->
                <div class="timeline-item" data-aos="fade-right">
                    <div class="timeline-content">
                        <h4>Mengikuti Organisasi OSIM</h4>
                        <p><strong>MTs Cokroaminoto Wanadadi</strong> - Banjarnegara</p>
                        <ul class="text-secondary-color" style="font-size: 0.9rem; text-align: left;">
                            <li>Berkontribusi secara langsung pada lingkungan sekolah dan menyuarakan aspirasi siswa.</li>
                            <li>Menciptakan perubahan positif untuk menjadikan sekolah lebih dinamis dan inklusif.</li>
                            <li>Mengasah kemampuan kepemimpinan, kerja tim, dan tanggung jawab.</li>
                        </ul>
                        <span class="date">2023 - 2024</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
