<?php
require 'config/auth_check.php';
require 'config/db.php';
requireLogin();

try {
    $stmt = $pdo->query("SELECT id, nama_desa, kecamatan, kabupaten FROM desa WHERE nama_desa != '' ORDER BY nama_desa ASC");
    $desa_list = $stmt->fetchAll();
} catch (PDOException $e) { die("Error: " . $e->getMessage()); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung Komunitas - BantuNagari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="bg-brand-gray">
    <header class="bg-white shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-20">
            <a href="index.php" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-brand-green text-white font-bold flex items-center justify-center rounded-lg text-xl">BN</div>
                <span class="text-xl font-bold text-brand-green-dark">BantuNagari</span>
            </a>
            <a href="profile.php" class="flex items-center space-x-2 font-semibold text-gray-700 hover:text-brand-orange">
                <ion-icon name="person-circle-outline" class="text-3xl"></ion-icon><span>Profil Saya</span>
            </a>
        </nav>
    </header>
    <main class="max-w-4xl mx-auto py-12 px-4">
        <div class="text-center mb-10">
            <ion-icon name="people-circle-outline" class="text-6xl text-brand-green mx-auto"></ion-icon>
            <h1 class="text-4xl font-bold text-brand-green-dark mt-2">Gabung Forum Komunitas</h1>
            <p class="text-gray-600 mt-2">Pilih desa Anda untuk mulai berdiskusi dengan komunitas lokal.</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-md">
            <div class="space-y-4">
                <?php if (count($desa_list) > 0): foreach ($desa_list as $desa): ?>
                    <a href="forum.php?id=<?php echo $desa['id']; ?>" class="block p-4 border rounded-lg hover:bg-gray-50 hover:border-brand-green transition-colors">
                        <h2 class="font-bold text-lg text-brand-green-dark"><?php echo htmlspecialchars($desa['nama_desa']); ?></h2>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($desa['kecamatan']); ?>, <?php echo htmlspecialchars($desa['kabupaten']); ?></p>
                    </a>
                <?php endforeach; else: ?>
                    <p class="text-center text-gray-500 py-8">Tidak ada data desa yang tersedia.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>