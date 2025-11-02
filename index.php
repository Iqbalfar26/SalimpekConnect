<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantu Nagari - Peta Interaktif</title>
    
    <!-- Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-50">

    <div class="flex h-screen">
        <!-- KOLOM KIRI: Panel Kontrol -->
        <aside class="w-full md:w-1/3 lg:w-96 h-full control-panel flex-shrink-0">
            <div class="w-full max-w-sm mx-auto">
                <h1 class="text-center text-4xl font-extrabold text-orange-500 mb-8">
                    Cari Nagari Mu!
                </h1>
                <div class="relative">
                    <input type="text" id="search-input" name="q" placeholder="Ketik nama desa..." autocomplete="off" class="w-full text-lg border-2 border-orange-400 rounded-full py-3 px-6 pr-14 focus:outline-none focus:ring-2 focus:ring-orange-300">
                    <button type="button" id="search-button" class="absolute right-2 top-1/2 -translate-y-1/2 bg-orange-500 text-white rounded-full p-2 hover:bg-orange-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    <div id="autocomplete-results" class="hidden absolute top-full mt-1 w-full bg-white rounded-lg shadow-xl overflow-hidden max-h-60 overflow-y-auto z-30 border"></div>
                </div>
            </div>

            <!-- Notifikasi & Instruksi (dipindahkan ke sini agar konsisten) -->
            <div class="w-full max-w-sm mx-auto mt-6 space-y-4">
                <!-- Notifikasi Gagal (Awalnya tersembunyi) -->
                <div id="error-notification" class="hidden p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-center transition-opacity duration-300">
                    <p class="font-semibold">Desa tidak ditemukan</p>
                </div>

                <!-- Instruksi Sukses (Awalnya tersembunyi) -->
                <div id="success-instruction" class="hidden p-4 bg-teal-50 border border-teal-200 text-teal-800 rounded-lg text-center transition-opacity duration-300">
                    <p class="font-semibold">Nagari Ditemukan!</p>
                    <p class="text-sm">Arahkan kursor dan klik area berwarna oranye di peta untuk melanjutkan.</p>
                </div>
            </div>
        </aside>

        <!-- KOLOM KANAN: Peta -->
        <main class="w-full h-full">
            <div id="map"></div>
        </main>
    </div>

    <script src="js/peta.js"></script>
</body>
</html>