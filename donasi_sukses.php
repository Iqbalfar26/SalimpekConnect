<?php
// 1. Hubungkan ke database
require 'config/db.php';

// 2. Ambil proyek_id dari URL
$proyek_id = intval($_GET['proyek_id'] ?? 0);
$desa_id = null;

// 3. Cari id_desa dari proyek yang baru saja didonasikan
if ($proyek_id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT id_desa FROM proyek WHERE id = ?");
        $stmt->execute([$proyek_id]);
        $proyek = $stmt->fetch();
        if ($proyek) {
            $desa_id = $proyek['id_desa'];
        }
    } catch (PDOException $e) {
        // Biarkan desa_id null jika terjadi error
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi Berhasil!</title>
    
    <!-- Libraries -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    <!-- Memanggil CSS Tema -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/aurora.css">
    
    <!-- Font dari Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
</head>
<body class="bg-white">

    <!-- Background Aurora -->
    <div class="aurora-container">
        <div class="aurora-blob blob-1"></div>
        <div class="aurora-blob blob-2"></div>
        <div class="aurora-blob blob-3"></div>
        <div class="aurora-blob blob-4"></div>
    </div>

    <main class="min-h-screen flex items-center justify-center p-4">
        <!-- Kartu "Terima Kasih" dengan Efek "Mengambang" -->
        <div class="floating-element p-10 rounded-3xl shadow-2xl text-center max-w-md w-full">
            <div class="w-24 h-24 mx-auto bg-brand-green rounded-full flex items-center justify-center mb-6">
                <ion-icon name="checkmark-done-outline" class="text-6xl text-white"></ion-icon>
            </div>
            <h1 class="text-4xl font-bold text-brand-green-dark mb-4">Terima Kasih!</h1>
            <p class="text-gray-700 mb-8">Donasi Anda telah berhasil kami terima. Kebaikan Anda sangat berarti untuk membantu sesama.</p>
            <div class="space-y-4">
                <?php if ($desa_id): ?>
                    <!-- Tombol ini sekarang mengarah ke dasbor desa yang benar -->
                    <a href="dashboard.php?id=<?php echo $desa_id; ?>" class="block w-full bg-brand-green text-white font-semibold py-3 rounded-full hover:bg-brand-green-dark transition">
                        Kembali ke Dasbor Desa
                    </a>
                <?php endif; ?>
                <a href="index.php" class="block w-full bg-gray-200 text-gray-700 font-semibold py-3 rounded-full hover:bg-gray-300 transition">
                    Kembali ke Peta Utama
                </a>
            </div>
        </div>
    </main>

</body>
</html>