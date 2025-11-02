<?php
// Mulai session untuk penggunaan di masa depan (jika perlu)
session_start();

// Panggil file koneksi database
require 'config/db.php';

// 1. Pastikan request berasal dari method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.php");
    exit();
}

// 2. Ambil data dari form dan bersihkan
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

// 3. Lakukan Validasi Input
if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
    header("Location: signup.php?error=empty");
    exit();
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: signup.php?error=email_invalid");
    exit();
}
if (strlen($password) < 8) {
    header("Location: signup.php?error=password_short");
    exit();
}
if ($password !== $confirm_password) {
    header("Location: signup.php?error=password_mismatch");
    exit();
}

// 4. Proses data ke database
try {
    // Cek apakah email sudah ada di database
    $stmt_check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt_check->execute([$email]);
    if ($stmt_check->fetch()) {
        // Jika email sudah ada, redirect dengan pesan error
        header("Location: signup.php?error=email_exists");
        exit();
    }

    // --- Jika semua validasi lolos dan email unik ---

    // 5. Hash password sebelum disimpan ke database
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 6. Masukkan user baru ke database
    // id_desa_asal akan di-set NULL karena tidak ada di form pendaftaran
    $stmt = $pdo->prepare(
        "INSERT INTO users (full_name, email, password_hash, id_desa_asal) VALUES (?, ?, ?, NULL)"
    );
    $stmt->execute([$full_name, $email, $password_hash]);

    // 7. Redirect ke halaman login dengan pesan sukses
    header("Location: login.php?success=1");
    exit();

} catch (PDOException $e) {
    // Jika terjadi error database, redirect dengan pesan error umum
    die("Error database saat pendaftaran: " . $e->getMessage());
}
?>