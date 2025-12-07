    <!-- Footer - Bagian bawah website -->
    <footer class="text-secondary-color">
        <div class="container">
            <!-- Teks copyright dengan tahun otomatis -->
            <p>&copy; <?php echo date('Y'); ?> MazDarma. Dibuat dengan <i class="fas fa-heart"></i>.</p>
        </div>
    </footer>

    <!-- Skrip Bootstrap untuk komponen interaktif -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Skrip AOS untuk animasi saat scroll -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS (Animate On Scroll) dengan konfigurasi tertentu
        AOS.init({
            duration: 1000,  // Durasi animasi dalam milidetik
            once: true,      // Animasi hanya terjadi sekali, tidak berulang saat scroll
        });
    </script>
    <script>
        // Implementasi fitur toggle tema gelap/terang
        // Mengambil elemen toggle tema dan elemen body
        const themeToggler = document.getElementById('theme-toggler');
        const body = document.body;

        // Fungsi untuk menerapkan tema yang disimpan sebelumnya
        const applyTheme = () => {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                body.classList.add('dark-mode');           // Menambahkan kelas dark-mode
                themeToggler.classList.remove('fa-moon');  // Menghapus ikon bulan
                themeToggler.classList.add('fa-sun');      // Menambahkan ikon matahari
            } else {
                body.classList.remove('dark-mode');        // Menghapus kelas dark-mode
                themeToggler.classList.remove('fa-sun');   // Menghapus ikon matahari
                themeToggler.classList.add('fa-moon');     // Menambahkan ikon bulan
            }
        };

        // Fungsi untuk men-toggle antara tema gelap dan terang
        const toggleTheme = () => {
            if (body.classList.contains('dark-mode')) {
                body.classList.remove('dark-mode');        // Menghapus tema gelap
                localStorage.setItem('theme', 'light');    // Menyimpan tema terang ke localStorage
                themeToggler.classList.remove('fa-sun');   // Mengubah ikon menjadi bulan
                themeToggler.classList.add('fa-moon');
            } else {
                body.classList.add('dark-mode');           // Menambahkan tema gelap
                localStorage.setItem('theme', 'dark');     // Menyimpan tema gelap ke localStorage
                themeToggler.classList.remove('fa-moon');  // Mengubah ikon menjadi matahari
                themeToggler.classList.add('fa-sun');
            }
        };

        // Menambahkan event listener untuk klik pada tombol toggle tema
        themeToggler.addEventListener('click', toggleTheme);
        // Menerapkan tema saat halaman dimuat
        document.addEventListener('DOMContentLoaded', applyTheme);
    </script>
</body>
</html>
