<!-- login.php -->

<!-- ... (di dalam <form>) ... -->

<!-- Notifikasi Sukses (jika redirect dari signup) -->
<?php if (isset($_GET['success'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 text-center" role="alert">
        <span class="block sm:inline">Pendaftaran berhasil! Silakan masuk.</span>
    </div>
<?php endif; ?>

<!-- Notifikasi Error (jika login gagal) -->
<?php if (isset($_GET['error'])): ?>
    <!-- ... (kode notifikasi error yang sudah ada) ... -->
<?php endif; ?>

<!-- ... (sisa form input) ... -->
<?php
// Cek apakah ada pesan error atau sukses dari URL
$error_msg = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'empty':
            $error_msg = 'Semua kolom wajib diisi.';
            break;
        case 'email_invalid':
            $error_msg = 'Format email tidak valid.';
            break;
        case 'password_mismatch':
            $error_msg = 'Konfirmasi password tidak cocok.';
            break;
        case 'password_short':
            $error_msg = 'Password minimal harus 8 karakter.';
            break;
        case 'email_exists':
            $error_msg = 'Email ini sudah terdaftar. Silakan login.';
            break;
        default:
            $error_msg = 'Terjadi kesalahan. Silakan coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - BantuNagari</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    <!-- Memanggil file CSS yang sama -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/aurora.css">
</head>
<body class="bg-white">

    <!-- Container untuk Efek Background Aurora -->
    <div class="aurora-container">
        <div class="aurora-blob blob-1"></div>
        <div class="aurora-blob blob-2"></div>
        <div class="aurora-blob blob-3"></div>
        <div class="aurora-blob blob-4"></div>
    </div>

    <main class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <form action="proses_signup.php" method="POST" class="floating-element p-8 md:p-12 rounded-3xl card-shadow">
                <!-- Header Form -->
                <div class="text-center mb-8">
                    <a href="index.php" class="inline-block mb-4">
                        <div class="w-16 h-16 bg-brand-green text-white font-bold flex items-center justify-center rounded-2xl text-3xl">BN</div>
                    </a>
                    <h1 class="text-3xl font-bold text-brand-green-dark">Buat Akun Baru</h1>
                    <p class="text-gray-600 mt-2">Bergabunglah dengan gerakan BantuNagari.</p>
                </div>

                <!-- Tampilkan Notifikasi Error jika ada -->
                <?php if (!empty($error_msg)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 text-center" role="alert">
                        <span class="block sm:inline"><?php echo $error_msg; ?></span>
                    </div>
                <?php endif; ?>

                <!-- Form Input -->
                <div class="space-y-6">
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"><ion-icon name="person-outline"></ion-icon></span>
                        <input type="text" name="full_name" placeholder="Nama Lengkap" required class="w-full bg-white/50 border-2 border-gray-200 rounded-lg py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-brand-orange focus:border-transparent">
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"><ion-icon name="mail-outline"></ion-icon></span>
                        <input type="email" name="email" placeholder="Email" required class="w-full bg-white/50 border-2 border-gray-200 rounded-lg py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-brand-orange focus:border-transparent">
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"><ion-icon name="lock-closed-outline"></ion-icon></span>
                        <input type="password" name="password" placeholder="Password" required class="w-full bg-white/50 border-2 border-gray-200 rounded-lg py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-brand-orange focus:border-transparent">
                    </div>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"><ion-icon name="lock-closed-outline"></ion-icon></span>
                        <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required class="w-full bg-white/50 border-2 border-gray-200 rounded-lg py-3 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-brand-orange focus:border-transparent">
                    </div>
                </div>

                <!-- Tombol Submit dan Link Login -->
                <div class="mt-8">
                    <button type="submit" class="w-full bg-brand-green text-white font-bold py-3 px-6 rounded-lg hover:bg-brand-green-dark transition-colors text-lg">
                        Daftar
                    </button>
                    <p class="text-center text-sm text-gray-500 mt-4">
                        Sudah punya akun? <a href="login.php" class="font-semibold text-brand-green hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </main>

</body>
</html>