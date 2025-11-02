<?php
/**
 * =================================================================
 * PROSES BACKEND UNTUK DONASI
 * =================================================================
 */

// Panggil file auth_check dan config dengan path yang benar
require 'config/auth_check.php'; // <-- PERBAIKAN DI SINI
require 'config/db.php';

// 1. Validasi Method Request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// 2. Ambil dan Bersihkan Data dari Form
$id_proyek = intval($_POST['id_proyek'] ?? 0);
$jumlah = floatval($_POST['jumlah'] ?? 0);
$nama_donatur = trim($_POST['nama_donatur'] ?? '');
$email_donatur = trim($_POST['email_donatur'] ?? '');
$metode_pembayaran = trim($_POST['metode_pembayaran'] ?? 'tidak diketahui');
$is_anonim = isset($_POST['is_anonim']) ? 1 : 0;
$id_user = isLoggedIn() ? $_SESSION['user_id'] : null;

// 3. Validasi Data Sederhana
if ($id_proyek <= 0 || $jumlah <= 0 || empty($nama_donatur) || empty($email_donatur)) {
    die("Data tidak valid. Silakan kembali dan isi formulir dengan benar.");
}

// 4. Mulai Transaksi Database
$pdo->beginTransaction();

try {
    // Query 1: Masukkan data ke tabel 'donations'
    $stmt_insert = $pdo->prepare(
        "INSERT INTO donasi (id_proyek, id_user, nama_donatur, email_donatur, jumlah, metode_pembayaran, is_anonim) 
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt_insert->execute([$id_proyek, $id_user, $nama_donatur, $email_donatur, $jumlah, $metode_pembayaran, $is_anonim]);

    // Query 2: Update jumlah dana terkumpul di tabel 'proyek'
    $stmt_update = $pdo->prepare(
        "UPDATE proyek SET dana_terkumpul = dana_terkumpul + ? WHERE id = ?"
    );
    $stmt_update->execute([$jumlah, $id_proyek]);

    // Commit transaksi
    $pdo->commit();

    // 5. Redirect ke Halaman Sukses
    header("Location: donasi_sukses.php?proyek_id=" . $id_proyek);
    exit();

} catch (PDOException $e) {
    // Batalkan transaksi jika ada error
    $pdo->rollBack();
    die("Terjadi kesalahan saat memproses donasi: " . $e->getMessage());
}
?>