<?php
// 1. Hubungkan ke database
require 'config/db.php';

// 2. Cek apakah request datang dari metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Ambil semua data dari form dengan filter keamanan
    $id_desa = filter_input(INPUT_POST, 'id_desa', FILTER_VALIDATE_INT);
    $nama_proyek = filter_input(INPUT_POST, 'nama_proyek', FILTER_SANITIZE_STRING);
    $deskripsi = filter_input(INPUT_POST, 'deskripsi', FILTER_SANITIZE_STRING);
    $kategori = filter_input(INPUT_POST, 'kategori', FILTER_SANITIZE_STRING);
    $prioritas = filter_input(INPUT_POST, 'prioritas', FILTER_VALIDATE_INT);
    $target_dana = filter_input(INPUT_POST, 'target_dana', FILTER_VALIDATE_FLOAT);
    $gambar_url = filter_input(INPUT_POST, 'gambar_url', FILTER_VALIDATE_URL);
    $lokasi_lat = filter_input(INPUT_POST, 'lokasi_lat', FILTER_VALIDATE_FLOAT);
    $lokasi_lng = filter_input(INPUT_POST, 'lokasi_lng', FILTER_VALIDATE_FLOAT);

    // 4. Validasi data
    if (!$id_desa || !$nama_proyek || !$deskripsi || !$kategori || !$prioritas || $target_dana === false || $lokasi_lat === false || $lokasi_lng === false) {
        die("Data tidak lengkap atau tidak valid. Mohon kembali dan coba lagi.");
    }

    // 5. Siapkan query SQL untuk INSERT data
    try {
        $sql = "INSERT INTO proyek (id_desa, nama_proyek, deskripsi, kategori, prioritas, target_dana, gambar_url, lokasi_lat, lokasi_lng) 
                VALUES (:id_desa, :nama_proyek, :deskripsi, :kategori, :prioritas, :target_dana, :gambar_url, :lokasi_lat, :lokasi_lng)";
        
        $stmt = $pdo->prepare($sql);

        // 6. Bind semua parameter
        $stmt->bindParam(':id_desa', $id_desa);
        $stmt->bindParam(':nama_proyek', $nama_proyek);
        $stmt->bindParam(':deskripsi', $deskripsi);
        $stmt->bindParam(':kategori', $kategori);
        $stmt->bindParam(':prioritas', $prioritas);
        $stmt->bindParam(':target_dana', $target_dana);
        $stmt->bindParam(':gambar_url', $gambar_url);
        $stmt->bindParam(':lokasi_lat', $lokasi_lat);
        $stmt->bindParam(':lokasi_lng', $lokasi_lng);

        // 7. Eksekusi query
        $stmt->execute();

        // 8. Jika berhasil, arahkan kembali ke halaman dasbor dengan notifikasi sukses
        header("Location: dashboard.php?id=" . $id_desa . "&status=sukses");
        exit();

    } catch (PDOException $e) {
        // Jika gagal, tampilkan pesan error
        die("Error: Tidak dapat menyimpan proyek ke database. " . $e->getMessage());
    }

} else {
    // Jika halaman diakses langsung, arahkan ke halaman utama
    header("Location: index.php");
    exit();
}
?>