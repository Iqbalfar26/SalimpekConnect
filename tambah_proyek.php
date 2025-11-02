<?php
// 1. Hubungkan ke database untuk mengambil data desa
require 'config/db.php';

// 2. Validasi ID desa dari URL
if (!isset($_GET['desa_id']) || !is_numeric($_GET['desa_id'])) {
    die("Error: ID Desa tidak valid atau tidak ditemukan.");
}
$desa_id = intval($_GET['desa_id']);

// 3. Ambil data desa, terutama batas wilayahnya untuk peta
try {
    $stmt_desa = $pdo->prepare("SELECT nama_desa, batas_wilayah_geojson FROM desa WHERE id = ?");
    $stmt_desa->execute([$desa_id]);
    $desa = $stmt_desa->fetch();
    if (!$desa) { die("Error: Desa tidak ditemukan."); }
    // Siapkan data GeoJSON untuk JavaScript
    $desa_geojson = $desa['batas_wilayah_geojson'];
} catch (PDOException $e) {
    die("Error Database: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Proyek Baru di <?php echo htmlspecialchars($desa['nama_desa']); ?></title>
    
    <!-- Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- CSS Kustom untuk Peta -->
    <style>
        #map-picker { height: 400px; cursor: crosshair; }
    </style>
</head>
<body class="bg-gray-100">

    <div class="container mx-auto max-w-3xl p-8 my-10 bg-white rounded-lg shadow-md">
        <h1 class="text-3xl font-bold text-teal-600 mb-2">Buat Proyek Baru</h1>
        <p class="text-gray-600 mb-6">Untuk desa: <span class="font-semibold"><?php echo htmlspecialchars($desa['nama_desa']); ?></span></p>
        
        <!-- Form akan mengirim data ke 'proses_tambah_proyek.php' -->
        <form action="proses_tambah_proyek.php" method="POST">
            
            <!-- Input tersembunyi untuk menyimpan ID desa -->
            <input type="hidden" name="id_desa" value="<?php echo $desa_id; ?>">

            <!-- Detail Proyek -->
            <div class="space-y-4">
                <div>
                    <label for="nama_proyek" class="block text-gray-700 font-semibold mb-2">Nama Proyek</label>
                    <input type="text" id="nama_proyek" name="nama_proyek" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                </div>
                <div>
                    <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">Deskripsi Singkat</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" required></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kategori" class="block text-gray-700 font-semibold mb-2">Kategori Proyek</label>
                        <select id="kategori" name="kategori" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                            <option value="building">Pembangunan</option>
                            <option value="education">Pendidikan</option>
                            <option value="market">Pasar/UMKM</option>
                        </select>
                    </div>
                    <div>
                        <label for="prioritas" class="block text-gray-700 font-semibold mb-2">Tingkat Prioritas</label>
                        <select id="prioritas" name="prioritas" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                            <option value="1">Rendah</option>
                            <option value="2">Sedang</option>
                            <option value="3">Tinggi</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="target_dana" class="block text-gray-700 font-semibold mb-2">Target Dana (Rp)</label>
                        <input type="number" id="target_dana" name="target_dana" placeholder="Contoh: 50000000" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500" required>
                    </div>
                     <div>
                        <label for="gambar_url" class="block text-gray-700 font-semibold mb-2">URL Gambar Proyek</label>
                        <input type="url" id="gambar_url" name="gambar_url" placeholder="https://..." class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500">
                    </div>
                </div>
            </div>

            <!-- Pemilih Lokasi di Peta -->
            <div class="mt-8">
                <h2 class="text-xl font-bold text-gray-800">Pilih Lokasi Proyek</h2>
                <p class="text-sm text-gray-500 mb-3">Klik satu kali pada peta di bawah ini untuk menempatkan pin lokasi proyek.</p>
                <div id="map-picker" class="w-full rounded-lg border z-0"></div>
            </div>

            <!-- Input Koordinat (diisi otomatis) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div>
                    <label for="lokasi_lat" class="block text-gray-700 font-semibold mb-2">Latitude (Otomatis)</label>
                    <input type="text" id="lokasi_lat" name="lokasi_lat" class="w-full px-4 py-2 border rounded-lg bg-gray-100" readonly required>
                </div>
                <div>
                    <label for="lokasi_lng" class="block text-gray-700 font-semibold mb-2">Longitude (Otomatis)</label>
                    <input type="text" id="lokasi_lng" name="lokasi_lng" class="w-full px-4 py-2 border rounded-lg bg-gray-100" readonly required>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-8 text-right">
                <a href="dashboard.php?id=<?php echo $desa_id; ?>" class="text-gray-600 mr-4 font-semibold hover:underline">Batal</a>
                <button type="submit" class="bg-teal-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-teal-600 transition shadow-lg">Simpan Proyek</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const map = L.map('map-picker');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            const villageBoundsGeoJSON = <?php echo $desa_geojson ?? 'null'; ?>;
            
            if (villageBoundsGeoJSON) {
                const villageLayer = L.geoJSON(villageBoundsGeoJSON, { 
                    style: { color: "#14b8a6", weight: 2, fillOpacity: 0.1, interactive: false } 
                }).addTo(map);
                map.fitBounds(villageLayer.getBounds());
            } else { map.setView([-0.91, 100.36], 10); }

            const latInput = document.getElementById('lokasi_lat');
            const lngInput = document.getElementById('lokasi_lng');
            let projectMarker = null;

            map.on('click', function(e) {
                const { lat, lng } = e.latlng;
                latInput.value = lat.toFixed(6);
                lngInput.value = lng.toFixed(6);
                if (projectMarker) { map.removeLayer(projectMarker); }
                projectMarker = L.marker([lat, lng]).addTo(map);
                projectMarker.bindPopup("Lokasi proyek akan ditempatkan di sini.").openPopup();
            });
        });
    </script>
</body>
</html>