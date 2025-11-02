<?php
// --- proses_kirim_pesan.php (Versi Perbaikan) ---

// Aktifkan laporan error untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'config/auth_check.php';
require 'config/db.php';

// Wajib login untuk bisa mengirim pesan
requireLogin();

// 1. Pastikan request berasal dari method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Jika bukan, tendang ke halaman utama
    header("Location: index.php");
    exit();
}

// 2. Ambil data dari form dan dari SESSION
$id_desa = filter_input(INPUT_POST, 'id_desa', FILTER_VALIDATE_INT);
$message = trim($_POST['message'] ?? '');

// Pastikan data session ada sebelum digunakan
$id_user = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_full_name'] ?? null; // <-- NAMA YANG BENAR

// 3. Validasi semua data yang dibutuhkan
if (!$id_desa || empty($message) || !$id_user || !$user_name) {
    // Jika ada data yang hilang, hentikan proses dengan pesan error
    // Ini membantu kita tahu jika masalahnya ada di data SESSION
    die("Error: Data tidak lengkap. Pastikan Anda sudah login dan semua field terisi. id_desa: $id_desa, message: $message, id_user: $id_user, user_name: $user_name");
}

// 4. Proses data ke database
try {
    $stmt = $pdo->prepare(
        "INSERT INTO forum_messages (id_desa, id_user, user_name, message) VALUES (?, ?, ?, ?)"
    );
    // Eksekusi query dengan data yang sudah divalidasi
    $stmt->execute([$id_desa, $id_user, $user_name, $message]);

    // Jika berhasil, redirect kembali ke halaman forum
    header("Location: forum.php?id=" . $id_desa);
    exit();

} catch (PDOException $e) {
    // Jika terjadi error saat INSERT ke database, tampilkan pesan error yang jelas
    die("Error Database: Tidak dapat mengirim pesan. " . $e->getMessage());
}
?>