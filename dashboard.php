<?php
/**
 * =================================================================
 * VILLAGE DASHBOARD PAGE - Final Version with Separate Donation Page
 * =================================================================
 * This version is integrated with a dedicated donation page (donasi.php).
 * =================================================================
 */

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Connect to the database
require 'config/db.php';
require 'config/auth_check.php';

// 2. Validate the village ID and check for notifications
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Error: ID Desa tidak valid.");
}
$desa_id = intval($_GET['id']);
$notif_sukses_tambah = isset($_GET['status']) && $_GET['status'] == 'sukses';
$notif_sukses_donasi = isset($_GET['donasi']) && $_GET['donasi'] == 'sukses';

$_SESSION['last_visited_desa_id'] = $desa_id;

// Initialize variables
$desa = null;
$berita_proyek = [];
$pilihan_berkah = [];
$proyek_json = '[]';

try {
    // 3. Fetch village details
    $stmt_desa = $pdo->prepare("SELECT * FROM desa WHERE id = ?");
    $stmt_desa->execute([$desa_id]);
    $desa = $stmt_desa->fetch();
    if (!$desa) { die("Error: Village with ID $desa_id not found."); }

    // 4. Fetch all projects for the JavaScript Map
    $stmt_all_proyek = $pdo->prepare("SELECT * FROM proyek WHERE id_desa = ? ORDER BY id DESC");
    $stmt_all_proyek->execute([$desa_id]);
    $proyek_list = $stmt_all_proyek->fetchAll();
    $proyek_json = json_encode($proyek_list);

    // 5. Fetch recent projects for "Recent Activity"
    $stmt_berita = $pdo->prepare("SELECT * FROM proyek WHERE id_desa = ? ORDER BY id DESC LIMIT 2");
    $stmt_berita->execute([$desa_id]);
    $berita_proyek = $stmt_berita->fetchAll();

    // 6. Fetch top-funded projects for "Featured Blessings"
    $stmt_berkah = $pdo->prepare("SELECT * FROM proyek WHERE id_desa = ? ORDER BY dana_terkumpul DESC LIMIT 2");
    $stmt_berkah->execute([$desa_id]);
    $pilihan_berkah = $stmt_berkah->fetchAll();

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Desa <?php echo htmlspecialchars($desa['nama_desa']); ?></title>
    
    <!-- Libraries -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/aurora.css">
    <link rel="stylesheet" href="assets/css/thunderstorm.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
</head>
<body class="bg-white">

    <div class="aurora-container">
        <div class="aurora-blob blob-1"></div><div class="aurora-blob blob-2"></div><div class="aurora-blob blob-3"></div><div class="aurora-blob blob-4"></div><div class="aurora-blob blob-5"></div>
    </div>

    <header class="sticky top-0 z-50 floating-element">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-24">
            <a href="index.php" class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl overflow-hidden">
  <img src="assets/logo.png" alt="Salimpek" class="w-full h-full object-cover" />
</div>
                <span class="text-2xl font-bold text-brand-green-dark">SalimpekConnect</span>
            </a>
            <div class="hidden md:flex items-center space-x-8 font-semibold text-gray-700">
                <a href="index.php" class="hover:text-brand-orange">Peta Utama</a>
                <a href="#fitur-interaktif" class="hover:text-brand-orange">Fitur</a>
                <a href="#peta-program" class="hover:text-brand-orange">Program</a>
            </div>
            <!-- =============================================================== -->
        <!-- BAGIAN HEADER YANG TELAH DIPERBARUI DENGAN LOGIKA LOGIN      -->
        <!-- =============================================================== -->
        
            <?php if (isLoggedIn()): ?>
                <!-- TAMPILAN JIKA PENGGUNA SUDAH LOGIN -->
                <div class="relative group">
                    <a href="profile.php" class="flex items-center space-x-2 font-semibold text-gray-700">
                        <div class="w-10 h-10 bg-orange-400 rounded-full flex items-center justify-center font-bold text-white">
                            <?php echo strtoupper(substr(getUsername(), 0, 1)); ?>
                        </div>
                        <span class="hidden md:block"><?php echo getUsername(); ?></span>
                        
                    </a>
                </div>
            <?php else: ?>
                <!-- TAMPILAN JIKA PENGGUNA ADALAH TAMU (BELUM LOGIN) -->
                <a href="login.php" class="font-semibold text-gray-700 hover:text-brand-orange">Masuk</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- ======================================================= -->
    <!-- SECTION BARU: Animasi Thunderstorm                      -->
    <!-- ======================================================= -->
    <section class="thunderstorm-container">
        <!-- Elemen untuk efek kilat dan hujan -->
        <div class="rain"></div>
        <div class="lightning"></div>
        
        <!-- Konten di atas animasi -->
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-white drop-shadow-lg">Badai Perubahan Telah Tiba</h2>
            <p class="mt-4 text-lg text-white/80 max-w-2xl mx-auto">Setiap kontribusi, sekecil apa pun, akan menciptakan dampak besar bagi <?php echo htmlspecialchars($desa['nama_desa']); ?>.</p>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10">
        
        <section class="text-center mb-24">
            <h1 class="text-5xl md:text-7xl font-extrabold text-brand-green-dark leading-tight">Mari Membangun</h1>
            <h1 class="text-5xl md:text-7xl font-extrabold text-brand-green-dark leading-tight"><span class="scribble-highlight"><?php echo htmlspecialchars($desa['nama_desa']); ?></span> Bersama</h1>
            <p class="max-w-2xl mx-auto mt-6 text-lg text-gray-500">Temukan berbagai program dan kegiatan interaktif untuk mendukung pertumbuhan komunitas nagari kita.</p>
            <div class="mt-8">
                <a href="#peta-program" class="bg-brand-green text-white font-bold py-4 px-10 rounded-full shadow-lg hover:bg-brand-green-dark transition-all transform hover:scale-105 text-lg">
                    Lihat Program <ion-icon name="arrow-down" class="ml-2"></ion-icon>
                </a>
            </div>
        </section>

        <section id="fitur-interaktif" class="mb-24">
            <h2 class="text-4xl font-bold text-center text-brand-green-dark mb-12">Fitur <span class="scribble-highlight">Interaktif</span> Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <a href="#peta-program" class="floating-element rounded-3xl p-8 text-center md:text-left hover:-translate-y-2 transition-transform duration-300 card-shadow-hover"><ion-icon name="map-outline" class="text-5xl mb-4 text-brand-green"></ion-icon><h3 class="text-2xl font-bold mb-2 text-brand-green-dark">Peta Program</h3><p class="text-gray-600">Lihat persebaran program nagari melalui peta interaktif.</p></a>
                <a href="forum.php?id=<?php echo $desa_id; ?>" class="bg-brand-orange-light rounded-3xl p-8 text-center md:text-left hover:-translate-y-2 transition-transform duration-300 card-shadow-hover md:-translate-y-8"><ion-icon name="people-outline" class="text-5xl mb-4 text-brand-orange"></ion-icon><h3 class="text-2xl font-bold mb-2 text-brand-green-dark">Forum Komunitas</h3><p class="text-gray-600">Berdiskusi dan berbagi ide untuk kemajuan desa.</p></a>
                <a href="tambah_proyek.php?desa_id=<?php echo $desa_id; ?>" class="floating-element rounded-3xl p-8 text-center md:text-left hover:-translate-y-2 transition-transform duration-300 card-shadow-hover"><ion-icon name="add-circle-outline" class="text-5xl mb-4 text-brand-green"></ion-icon><h3 class="text-2xl font-bold mb-2 text-brand-green-dark">Tambah Program</h3><p class="text-gray-600">Ajukan program atau ide baru untuk nagari Anda.</p></a>
            </div>
        </section>
        
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-24">
            <div class="lg:col-span-2">
                <h2 class="text-4xl font-bold text-brand-green-dark mb-8"><span class="scribble-highlight">Aktivitas</span> Terkini</h2>
                <div class="space-y-8">
                    <?php if (!empty($berita_proyek)): foreach($berita_proyek as $proyek): ?>
                        <a href="#" class="floating-element p-6 rounded-3xl flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 card-shadow-hover transition-all duration-300">
                            <img src="<?php echo htmlspecialchars($proyek['gambar_url'] ?? 'https://placehold.co/400x300'); ?>" class="w-full sm:w-56 h-48 sm:h-full object-cover rounded-2xl flex-shrink-0">
                            <div><span class="text-sm font-semibold text-brand-orange">PROYEK BARU</span><h3 class="text-2xl font-bold text-gray-800 leading-tight mt-1 hover:text-brand-green-dark transition-colors"><?php echo htmlspecialchars($proyek['nama_proyek']); ?></h3><p class="text-gray-600 mt-2 line-clamp-3"><?php echo htmlspecialchars($proyek['deskripsi'] ?? 'Deskripsi belum tersedia.'); ?></p></div>
                        </a>
                    <?php endforeach; else: ?>
                        <div class="floating-element rounded-3xl p-8 text-center text-gray-500">Belum ada aktivitas terkini di nagari ini.</div>
                    <?php endif; ?>
                </div>
            </div>
            <aside class="lg:col-span-1 floating-element p-6 rounded-3xl card-shadow sticky top-28">
                <h2 class="text-3xl font-bold text-brand-green-dark mb-6">Pilihan Berkah</h2>
                <div class="space-y-6">
                    <?php if (!empty($pilihan_berkah)): foreach($pilihan_berkah as $proyek): ?>
                        <div class="border border-gray-200/50 rounded-2xl overflow-hidden group">
                            <img src="<?php echo htmlspecialchars($proyek['gambar_url'] ?? 'https://placehold.co/400x300'); ?>" class="w-full h-32 object-cover transition-transform group-hover:scale-105">
                            <div class="p-4">
                                <h3 class="font-bold text-lg text-brand-green truncate"><?php echo htmlspecialchars($proyek['nama_proyek']); ?></h3>
                                <?php $percentage = ($proyek['target_dana'] > 0) ? ($proyek['dana_terkumpul'] / $proyek['target_dana']) * 100 : 0; ?>
                                <div class="w-full bg-gray-200 rounded-full h-2.5 my-2"><div class="bg-brand-orange h-2.5 rounded-full" style="width: <?php echo min(100, $percentage); ?>%"></div></div>
                                <p class="text-sm text-gray-500">Terkumpul <span class="font-bold text-brand-green-dark">Rp <?php echo number_format($proyek['dana_terkumpul']); ?></span></p>
                                <a href="donasi.php?proyek_id=<?php echo $proyek['id']; ?>" class="w-full mt-3 bg-brand-orange text-white font-bold py-2 rounded-lg hover:bg-brand-orange-hover transition-colors text-center block">Donasi</a>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <p class="text-center text-gray-500 py-8">Belum ada proyek unggulan.</p>
                    <?php endif; ?>
                </div>
            </aside>
        </section>

        <section id="peta-program" class="scroll-mt-28">
            <h2 class="text-4xl font-bold text-center text-brand-green-dark mb-12">Peta Program <span class="scribble-highlight">Interaktif</span></h2>
            <div class="floating-element rounded-3xl p-4 sm:p-6 card-shadow-hover">
                
                <?php if ($notif_sukses_tambah): ?>
                    <div id="success-alert" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg relative mb-4" role="alert"><p class="font-bold">Proyek Ditambahkan!</p><p class="text-sm">Proyek baru telah berhasil dibuat.</p></div>
                <?php endif; ?>
                <?php if ($notif_sukses_donasi): ?>
                    <div id="success-alert" class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-lg relative mb-4" role="alert"><p class="font-bold">Terima Kasih!</p><p class="text-sm">Donasi Anda telah berhasil diproses.</p></div>
                <?php endif; ?>
                
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="relative w-full h-[600px] md:w-2/3 rounded-2xl z-0 border border-white/30 overflow-hidden"><div id="map-dashboard" class="w-full h-full"></div><button id="reset-view-btn" class="absolute top-14 right-4 z-[1000] bg-white text-gray-700 font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-gray-100 transition-colors">Reset View</button></div>
                    <div class="w-full md:w-1/3 bg-gray-50 bg-opacity-50 p-6 rounded-2xl border border-white/30 overflow-y-auto h-[600px]"><div id="panel-content"></div></div>
                </div>
                <div class="text-center mt-6"><a href="tambah_proyek.php?desa_id=<?php echo $desa_id; ?>" class="inline-block bg-brand-orange text-white font-bold py-3 px-8 rounded-full hover:bg-brand-orange-hover transition shadow-lg">+ Tambah Program Baru</a></div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let projects = <?php echo $proyek_json; ?>;
            const villageBoundsString = <?php echo json_encode($desa['batas_wilayah_geojson']) ?? 'null'; ?>;
            const map = L.map('map-dashboard');
            const resetButton = document.getElementById('reset-view-btn');
            const panelContent = document.getElementById('panel-content');
            let villageLayer = null;
            let projectMarkers = L.layerGroup().addTo(map);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            if (villageBoundsString && villageBoundsString !== 'null') {
                try {
                    const villageGeoJSON = JSON.parse(villageBoundsString);
                    villageLayer = L.geoJSON(villageGeoJSON, { style: { color: "var(--brand-green)", weight: 3, fillOpacity: 0.1, dashArray: '5, 5', interactive: false } }).addTo(map);
                    map.fitBounds(villageLayer.getBounds());
                } catch (e) { console.error("Gagal parse GeoJSON:", e); map.setView([-0.91, 100.36], 10); }
            } else if (projects && projects.length > 0 && projects[0].lokasi_lat) { map.setView([projects[0].lokasi_lat, projects[0].lokasi_lng], 14); } else { map.setView([-0.91, 100.36], 10); }

            if (resetButton && villageLayer) { resetButton.addEventListener('click', () => { map.fitBounds(villageLayer.getBounds()); }); }
            
            const legend = L.control({ position: 'topright' });
            legend.onAdd = function (map) {
                const div = L.DomUtil.create('div', 'info legend');
                const colors = ['#86efac', '#00A383', '#008C70'];
                let legendHTML = '<div class="bg-white/80 backdrop-blur-md p-3 rounded-lg shadow-md flex items-center space-x-2"><span class="text-sm font-semibold text-gray-600">Prioritas Rendah</span>';
                for (let i = 0; i < colors.length; i++) { legendHTML += `<i style="background:${colors[i]}; width: 18px; height: 18px; border-radius: 50%; display: inline-block; border: 1px solid rgba(0,0,0,0.1);"></i>`; }
                legendHTML += '<span class="text-sm font-semibold text-gray-600">Prioritas Tinggi</span></div>';
                div.innerHTML = legendHTML;
                return div;
            };
            legend.addTo(map);

            function getProjectIcon(kategori, prioritas) {
                let iconUrl = 'assets/icons/default.png';
                kategori = kategori ? kategori.toLowerCase() : 'lainnya'; prioritas = parseInt(prioritas) || 1;
                if (kategori === 'market') { if (prioritas === 3) iconUrl = 'assets/icons/market-high.png'; else if (prioritas === 2) iconUrl = 'assets/icons/market-medium.png'; else iconUrl = 'assets/icons/market-low.png'; }
                else if (kategori === 'building') { if (prioritas === 3) iconUrl = 'assets/icons/building-high.png'; else if (prioritas === 2) iconUrl = 'assets/icons/building-medium.png'; else iconUrl = 'assets/icons/building-low.png'; }
                else if (kategori === 'education') { if (prioritas === 3) iconUrl = 'assets/icons/education-high.png'; else if (prioritas === 2) iconUrl = 'assets/icons/education-medium.png'; else iconUrl = 'assets/icons/education-low.png'; }
                return L.icon({ iconUrl: iconUrl, iconSize: [38, 38], iconAnchor: [19, 38], popupAnchor: [0, -40] });
            }

            function showProjectDetails(project) {
                const target = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(project.target_dana);
                const terkumpul = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(project.dana_terkumpul);
                const percentage = (project.target_dana > 0) ? (project.dana_terkumpul / project.target_dana) * 100 : 0;
                panelContent.innerHTML = `<div class="relative"><img src="${project.gambar_url || 'https://placehold.co/400x250/e0f2f1/008C70?text=Proyek'}" class="w-full h-48 object-cover rounded-xl mb-4"><button id="delete-project-btn" data-project-id="${project.id}" title="Hapus Proyek Ini" class="absolute top-2 right-2 bg-red-600 text-white w-10 h-10 flex items-center justify-center rounded-full shadow-lg hover:bg-red-700 transition-transform hover:scale-110"><ion-icon name="trash-outline" class="text-xl"></ion-icon></button></div><h3 class="text-2xl font-bold text-brand-green-dark">${project.nama_proyek}</h3><p class="text-gray-600 my-4">${project.deskripsi || 'Deskripsi belum tersedia.'}</p><div class="w-full bg-gray-200 rounded-full h-3 my-2"><div class="bg-brand-orange h-3 rounded-full" style="width: ${Math.min(100, percentage)}%"></div></div><div class="flex justify-between text-sm mb-4"><span class="font-semibold text-gray-700">Terkumpul</span><span class="font-bold text-brand-green">${terkumpul}</span></div><a href="donasi.php?proyek_id=${project.id}" class="block w-full text-center bg-brand-orange text-white font-bold py-3 rounded-full hover:bg-brand-orange-hover transition">Donasi Sekarang</a>`;
                document.getElementById('delete-project-btn').addEventListener('click', handleDeleteProject);
            }

            async function handleDeleteProject(event) {
                const button = event.currentTarget; const projectId = button.dataset.projectId;
                const projectName = projects.find(p => p.id == projectId)?.nama_proyek || 'Proyek ini';
                if (confirm(`Apakah Anda yakin ingin menghapus proyek "${projectName}"?`)) {
                    try {
                        const response = await fetch(`api/hapus_proyek.php?id=${projectId}`, { method: 'DELETE' });
                        const result = await response.json();
                        if (!response.ok) { throw new Error(result.error || 'Gagal menghapus.'); }
                        alert(result.message);
                        updateUIAfterDeletion(projectId);
                    } catch (error) { console.error('Error:', error); alert(`Error: ${error.message}`); }
                }
            }

            function updateUIAfterDeletion(deletedProjectId) {
                projects = projects.filter(p => p.id != deletedProjectId);
                drawProjectMarkers();
                if (projects.length > 0) { showProjectDetails(projects[0]); }
                else { panelContent.innerHTML = '<div class="text-center py-16"><ion-icon name="map-outline" class="text-6xl text-gray-400 mb-4"></ion-icon><h3 class="text-xl font-bold text-gray-700">Belum Ada Program</h3><p class="text-gray-500 mt-2">Semua program telah dihapus.</p></div>'; }
            }

            function drawProjectMarkers() {
                projectMarkers.clearLayers();
                projects.forEach(project => {
                    if (project.lokasi_lat && project.lokasi_lng) {
                        const customIcon = getProjectIcon(project.kategori, project.prioritas);
                        const marker = L.marker([project.lokasi_lat, project.lokasi_lng], { icon: customIcon });
                        const tooltipContent = `<div class="font-sans"><b>${project.nama_proyek}</b><br>Klik untuk detail</div>`;
                        marker.bindTooltip(tooltipContent);
                        marker.on('click', () => { showProjectDetails(project); });
                        projectMarkers.addLayer(marker);
                    }
                });
            }

            drawProjectMarkers();
            if (projects && projects.length > 0) { showProjectDetails(projects[0]); }
            else { panelContent.innerHTML = '<div class="text-center py-16"><ion-icon name="map-outline" class="text-6xl text-gray-400 mb-4"></ion-icon><h3 class="text-xl font-bold text-gray-700">Belum Ada Program</h3><p class="text-gray-500 mt-2">Klik tombol di bawah untuk memulai.</p></div>'; }

            document.querySelectorAll('a[href^="#"]').forEach(anchor => { anchor.addEventListener('click', function (e) { e.preventDefault(); document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' }); }); });
            const successAlert = document.getElementById('success-alert');
            if (successAlert) { setTimeout(() => { successAlert.style.transition = 'opacity 500ms'; successAlert.style.opacity = '0'; setTimeout(() => successAlert.remove(), 500); }, 5000); }
        });

        document.addEventListener('DOMContentLoaded', () => {
            // --- Logika Animasi Hujan ---
            const rainContainer = document.querySelector('.rain');
            if (rainContainer) {
                let drops = '';
                for (let i = 0; i < 100; i++) { // Jumlah tetesan hujan
                    const left = Math.floor(Math.random() * window.innerWidth);
                    const duration = Math.random() * 0.5 + 0.3; // Durasi jatuh 0.3s - 0.8s
                    const delay = Math.random() * 5; // Mulai jatuh dalam 0-5 detik
                    drops += `<i style="left: ${left}px; animation-duration: ${duration}s; animation-delay: ${delay}s;"></i>`;
                }
                rainContainer.innerHTML = drops;
            }

            // --- Logika Animasi Kilat ---
            const lightningContainer = document.querySelector('.lightning');
            if (lightningContainer) {
                function triggerLightning() {
                    lightningContainer.classList.add('flash');
                    
                    // Hapus kelas setelah animasi selesai agar bisa dipicu lagi
                    setTimeout(() => {
                        lightningContainer.classList.remove('flash');
                    }, 5000); // 5000ms cocok dengan durasi animasi di CSS

                    // Jadwalkan kilatan berikutnya secara acak
                    const randomDelay = Math.random() * 8000 + 4000; // Antara 4-12 detik
                    setTimeout(triggerLightning, randomDelay);
                }
                
                // Mulai kilatan pertama setelah beberapa saat
                setTimeout(triggerLightning, 3000);
            }
        });
    </script>
</body>
</html>