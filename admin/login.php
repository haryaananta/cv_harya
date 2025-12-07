<?php
/**
 * File: admin\login.php
 * Deskripsi: Halaman login untuk admin panel
 * Fungsi: Menyediakan formulir login untuk admin mengakses dashboard admin
 *         Menggunakan kredensial hardcoded untuk otentikasi
 * Pembuat: Harya Ananta Darma
 * Tanggal Pembuatan: [Sesuaikan dengan tanggal pembuatan]
 * Terakhir Diubah: 04/12/2025
 */
session_start();              // Memulai sesi untuk mengelola autentikasi admin
include '../koneksi.php';     // Mengimpor file koneksi database

$error = '';                 // Variabel untuk menyimpan pesan error

// Memproses formulir login ketika metode permintaan adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil username dan password dari formulir
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kredensial hardcoded (Anda bisa menggantinya dengan query ke database)
    $admin_user = 'admin';
    $admin_pass = 'password123';

    // Memeriksa apakah kredensial cocok
    if ($username === $admin_user && $password === $admin_pass) {
        // Jika cocok, set sesi login dan arahkan ke dashboard
        $_SESSION['loggedin'] = true;
        header("location: index.php");
        exit;
    } else {
        // Jika tidak cocok, tampilkan pesan error
        $error = 'Username atau password salah.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | CV Website</title>
    <!-- Link ke CSS Bootstrap untuk desain responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Link ke CSS kustom -->
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: var(--primary-color);
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            background-color: var(--secondary-color);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
        }
    </style>
</head>
<body>
    <!-- Kartu login yang berisi formulir -->
    <div class="login-card">
        <h2 class="text-center mb-4" style="color: var(--text-color);">Admin Login</h2>
        <!-- Menampilkan pesan error jika login gagal -->
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <!-- Formulir login -->
        <form action="login.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" id="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>
            <button type="submit" class="btn btn-custom w-100">Login</button>
        </form>
    </div>
    <script>
        // Skrip sederhana untuk menerapkan mode gelap jika telah diset sebelumnya
        const body = document.body;
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
        }
    </script>
</body>
</html>
