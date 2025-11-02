<?php
// Mulai session di baris paling atas
session_start();

// Panggil file koneksi database
require 'config/db.php';

// 1. Pastikan request berasal dari method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Jika bukan, redirect ke halaman login
    header("Location: login.php");
    exit();
}

// 2. Ambil data dari form dan bersihkan
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

// 3. Validasi dasar: pastikan input tidak kosong
if (empty($email) || empty($password)) {
    // Redirect kembali dengan pesan error
    header("Location: login.php?error=1");
    exit();
}

// 4. Cari user di database berdasarkan email
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // 5. Verifikasi Password
    // Cek apakah user ditemukan DAN password yang dimasukkan cocok dengan hash di database
    if ($user && password_verify($password, $user['password_hash'])) {
        // --- Login Berhasil ---

        // Regenerasi session ID untuk keamanan
        session_regenerate_id(true);

        // Simpan informasi user ke dalam session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_full_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_in'] = true;

        // Redirect ke halaman utama setelah login berhasil
        header("Location: index.php");
        exit();

    } else {
        // --- Login Gagal ---
        // Jika user tidak ditemukan atau password salah
        header("Location: login.php?error=1");
        exit();
    }

} catch (PDOException $e) {
    // Jika terjadi error database, redirect dengan pesan error umum
    // Di aplikasi produksi, ini harus dicatat (logged) bukan ditampilkan
    die("Error database: " . $e->getMessage());
}
?>