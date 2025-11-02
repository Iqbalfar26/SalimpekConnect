<?php
// Call auth_check and require login for this page
require 'config/auth_check.php';
requireLogin();

// Get user data from the session
$user_name = getUsername();
$user_email = $_SESSION['user_email'] ?? 'No email data';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF--8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - BantuNagari</title>

    <!-- Libraries -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <!-- Linking to both of our custom CSS files -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/aurora.css">

    <!-- Loading Fonts from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
</head>
<body class="bg-white">

    <!-- Container for the Full-Screen Aurora Background Effect -->
    <div class="aurora-container">
        <div class="aurora-blob blob-1"></div>
        <div class="aurora-blob blob-2"></div>
        <div class="aurora-blob blob-3"></div>
        <div class="aurora-blob blob-4"></div>
        <div class="aurora-blob blob-5"></div>
    </div>

    <!-- Header (Sticky) with the "Floating" Glassmorphism Effect -->
    <header class="sticky top-0 z-50 floating-element">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-24">
            <a href="index.php" class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl overflow-hidden">
  <img src="assets/logo.png" alt="Salimpek" class="w-full h-full object-cover" />
</div>
                <span class="text-2xl font-bold text-brand-green-dark">SalimpekConnect</span>
            </a>
            <div class="flex items-center space-x-4">
                <a href="dashboard.php?id=<?php echo $_SESSION['user_id_desa_asal'] ?? '1'; ?>" class="font-semibold text-gray-700 hover:text-brand-orange">Dashboard</a>
                <a href="logout.php" class="bg-red-500 text-white font-semibold py-3 px-6 rounded-full hover:bg-red-600 transition-colors flex items-center">
                    Keluar <ion-icon name="log-out-outline" class="ml-2 text-xl"></ion-icon>
                </a>
            </div>
        </nav>
    </header>

    <!-- Main Page Content -->
    <main class="max-w-4xl mx-auto py-16 px-4">
        <!-- Profile Card with "Floating" Effect -->
        <div class="floating-element p-8 md:p-12 rounded-3xl card-shadow">
            <div class="flex items-center mb-8">
                <div class="w-24 h-24 bg-brand-orange text-white font-bold flex items-center justify-center rounded-full text-5xl mr-6 flex-shrink-0">
                    <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                </div>
                <div>
                    <h1 class="text-4xl font-bold text-brand-green-dark">Profil Saya</h1>
                    <p class="text-gray-600">Selamat datang kembali, <?php echo htmlspecialchars(explode(' ', $user_name)[0]); ?>!</p>
                </div>
            </div>

            <div class="space-y-6 border-t border-gray-200 pt-6">
                <div>
                    <label class="text-sm font-medium text-gray-500">Nama Lengkap</label>
                    <p class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($user_name); ?></p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Email</label>
                    <p class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($user_email); ?></p>
                </div>
                <!-- You can add more profile info here if needed -->
            </div>
           
        </div>
    </main>
</body>
</html>