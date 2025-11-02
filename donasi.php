<?php
// 1. Panggil SEMUA file yang dibutuhkan
require 'config/db.php';
require 'config/auth_check.php';

// 2. Validasi ID Proyek dari URL
if (!isset($_GET['proyek_id']) || !is_numeric($_GET['proyek_id'])) {
    die("Error: ID Proyek tidak valid.");
}
$proyek_id = intval($_GET['proyek_id']);

// 3. Ambil detail proyek dari database
try {
    $stmt = $pdo->prepare("SELECT * FROM proyek WHERE id = ?");
    $stmt->execute([$proyek_id]);
    $proyek = $stmt->fetch();
    if (!$proyek) { die("Error: Proyek tidak ditemukan."); }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// 4. Jika pengguna sudah login, siapkan data mereka untuk diisi otomatis
$nama_prefill = isLoggedIn() ? getUsername() : '';
$email_prefill = isLoggedIn() ? ($_SESSION['user_email'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi untuk <?php echo htmlspecialchars($proyek['nama_proyek']); ?></title>
    
    <!-- Libraries -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    <!-- CSS Tema -->
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/aurora.css">
    
    <!-- Font dari Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body class="bg-white">

    <div class="aurora-container">
        <!-- ... (aurora blobs) ... -->
    </div>

    <main class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-lg">
            <!-- Kartu Donasi -->
            <div class="floating-element rounded-3xl shadow-2xl overflow-hidden">
                <!-- Header Halaman -->
                <header class="bg-brand-green text-white p-5 flex items-center space-x-4">
                    <a href="dashboard.php?id=<?php echo $proyek['id_desa']; ?>" class="text-3xl text-white/80 hover:text-white transition-colors">&larr;</a>
                    <div>
                        <p class="text-xs uppercase opacity-80">Anda Berdonasi Untuk</p>
                        <h1 class="text-lg font-bold truncate"><?php echo htmlspecialchars($proyek['nama_proyek']); ?></h1>
                    </div>
                </header>

                <form action="proses_donasi.php" method="POST" class="p-6 space-y-6">
                    <input type="hidden" name="id_proyek" value="<?php echo $proyek_id; ?>">
                    
                    <!-- Isi Nominal Donasi -->
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-2">Isi Nominal Donasi</label>
                        <div class="relative bg-brand-orange-light p-4 rounded-lg flex items-center">
                            <span class="font-bold text-2xl text-brand-orange">Rp</span>
                            <input type="number" id="donation-amount" name="jumlah" value="50000" class="w-full bg-transparent text-right text-3xl font-bold text-brand-dark border-none focus:ring-0" placeholder="0">
                        </div>
                    </div>

                    <!-- Tombol Nominal Cepat -->
                    <div class="grid grid-cols-4 gap-3 text-center">
                        <button type="button" class="preset-amount-btn bg-gray-100 text-gray-700 font-semibold py-2 rounded-lg hover:bg-gray-200 transition" data-amount="25000">25rb</button>
                        <button type="button" class="preset-amount-btn bg-gray-100 text-gray-700 font-semibold py-2 rounded-lg hover:bg-gray-200 transition" data-amount="50000">50rb</button>
                        <button type="button" class="preset-amount-btn bg-gray-100 text-gray-700 font-semibold py-2 rounded-lg hover:bg-gray-200 transition" data-amount="100000">100rb</button>
                        <button type="button" class="preset-amount-btn bg-gray-100 text-gray-700 font-semibold py-2 rounded-lg hover:bg-gray-200 transition" data-amount="250000">250rb</button>
                    </div>

                    <!-- Pilih Metode Pembayaran -->
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-3">Pilih Metode Pembayaran</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <div>
                                <input type="radio" name="metode_pembayaran" id="mbanking" value="m-banking" class="hidden peer" checked>
                                <label for="mbanking" class="block p-3 border-2 rounded-lg cursor-pointer text-center peer-checked:border-brand-green peer-checked:bg-teal-50 transition">
                                    <ion-icon name="wallet-outline" class="text-3xl text-brand-green mx-auto"></ion-icon>
                                    <span class="block text-sm font-semibold mt-1">M-Banking</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="metode_pembayaran" id="qris" value="qris" class="hidden peer">
                                <label for="qris" class="block p-3 border-2 rounded-lg cursor-pointer text-center peer-checked:border-brand-green peer-checked:bg-teal-50 transition">
                                    <ion-icon name="qr-code-outline" class="text-3xl text-brand-green mx-auto"></ion-icon>
                                    <span class="block text-sm font-semibold mt-1">QRIS</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="metode_pembayaran" id="gopay" value="gopay" class="hidden peer">
                                <label for="gopay" class="block p-3 border-2 rounded-lg cursor-pointer text-center peer-checked:border-brand-green peer-checked:bg-teal-50 transition">
                                    <ion-icon name="card-outline" class="text-3xl text-brand-green mx-auto"></ion-icon>
                                    <span class="block text-sm font-semibold mt-1">GoPay</span>
                                </label>
                            </div>
                            <div>
                                <input type="radio" name="metode_pembayaran" id="pulsa" value="pulsa" class="hidden peer">
                                <label for="pulsa" class="block p-3 border-2 rounded-lg cursor-pointer text-center peer-checked:border-brand-green peer-checked:bg-teal-50 transition">
                                    <ion-icon name="phone-portrait-outline" class="text-3xl text-brand-green mx-auto"></ion-icon>
                                    <span class="block text-sm font-semibold mt-1">Pulsa</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Data Donatur -->
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-2">Lengkapi data di bawah ini</label>
                        <div class="space-y-4">
                            <input type="text" name="nama_donatur" value="<?php echo htmlspecialchars($nama_prefill); ?>" placeholder="Nama Lengkap" required class="w-full bg-white/50 border-2 border-gray-200 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-brand-orange focus:border-transparent">
                            <input type="email" name="email_donatur" value="<?php echo htmlspecialchars($email_prefill); ?>" placeholder="Alamat Email" required class="w-full bg-white/50 border-2 border-gray-200 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-brand-orange focus:border-transparent">
                        </div>
                        <div class="flex items-center mt-4">
                            <input id="is_anonim" name="is_anonim" type="checkbox" value="1" class="h-4 w-4 text-brand-green rounded focus:ring-brand-green border-gray-300">
                            <label for="is_anonim" class="ml-2 block text-sm text-gray-600">Sembunyikan nama saya (donasi sebagai anonim)</label>
                        </div>
                    </div>

                    <!-- Footer Pembayaran (Sticky) -->
                    <div class="sticky bottom-0 bg-white/80 backdrop-blur-sm -m-6 mt-8 p-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500">Total Donasi</p>
                                <p id="total-display" class="font-bold text-2xl text-brand-dark">Rp 50.000</p>
                            </div>
                            <button type="submit" class="bg-brand-orange text-white font-bold py-3 px-8 rounded-full hover:bg-brand-orange-hover transition shadow-lg">Lanjut Pembayaran</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const amountInput = document.getElementById('donation-amount');
            const totalDisplay = document.getElementById('total-display');
            const presetButtons = document.querySelectorAll('.preset-amount-btn');
            const formatter = new Intl.NumberFormat('id-ID');

            function updateTotal() {
                const amount = parseInt(amountInput.value) || 0;
                totalDisplay.textContent = `Rp ${formatter.format(amount)}`;
            }

            presetButtons.forEach(button => {
                button.addEventListener('click', () => {
                    amountInput.value = button.dataset.amount;
                    updateTotal();
                });
            });

            amountInput.addEventListener('input', updateTotal);
            updateTotal();
        });
    </script>
</body>
</html>