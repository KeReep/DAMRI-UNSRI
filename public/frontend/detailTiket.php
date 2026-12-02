<?php $pageTitle = 'Detail Perjalanan - DAMRI UNSRI'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'head.php'; ?>

    <!-- Leaflet & Routing Machine -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

    <style>
        :focus-visible { outline: 2px solid #F59E0B; outline-offset: 2px; }

        #map { z-index: 0; }
        @media (max-width: 1023px) { .leaflet-control-zoom { display: none; } }
        .leaflet-control-zoom { border: 0 !important; box-shadow: 0 4px 14px rgba(15,23,42,.18) !important; }
        .leaflet-control-zoom a { color: #1E3A8A !important; }
        .bus-marker, .halte-marker { background: transparent; border: 0; }

        /* Titik status GPS: berdenyut saat bus live */
        .live-dot { position: relative; }
        .is-live .live-dot::after {
            content: ''; position: absolute; inset: 0; border-radius: 9999px;
            background: #34d399; animation: live-ring 1.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }
        @keyframes live-ring { from { transform: scale(1); opacity: .7; } to { transform: scale(3); opacity: 0; } }
        @media (prefers-reduced-motion: reduce) { .is-live .live-dot::after { animation: none; } }

        /* Plat nomor bus umum: dasar kuning, huruf hitam */
        .plat {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: .12em;
            background: linear-gradient(#FDE047, #FACC15);
            border: 2px solid #0f172a;
            box-shadow: inset 0 0 0 2px #FDE047;
        }

        .btn-lift { transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease; }
        .btn-lift:hover { transform: translateY(-2px); }
        .btn-lift:active { transform: translateY(0) scale(.98); }
    </style>
</head>
<body class="bg-[#F0F4F8] min-h-screen text-slate-700 antialiased flex flex-col">
    <?php include 'navbar.php'; ?>

    <!-- Kanvas peta + kartu tiket melayang -->
    <main class="relative w-full lg:h-[calc(100dvh-5rem)] lg:min-h-[640px] flex flex-col lg:block">

        <!-- Peta -->
        <div class="relative h-[56dvh] min-h-[340px] lg:absolute lg:inset-0 lg:h-full">
            <div id="map" class="absolute inset-0" role="region" aria-label="Peta posisi bus"></div>

            <!-- Status GPS & fokus -->
            <div class="absolute z-[500] top-3 inset-x-3 lg:inset-x-auto lg:right-4 lg:top-4 flex items-start justify-between lg:justify-end gap-2 pointer-events-none">
                <div id="gpsChip" class="pointer-events-auto flex items-center gap-2.5 bg-white/95 backdrop-blur border border-slate-200 rounded-full pl-3.5 pr-4 py-2 shadow-md min-w-0" aria-live="polite">
                    <span id="gpsDot" class="live-dot w-2.5 h-2.5 rounded-full bg-slate-400 inline-block shrink-0"></span>
                    <span class="flex flex-col leading-tight min-w-0">
                        <span id="gpsText" class="text-xs font-bold text-slate-800 truncate">Menghubungkan ke bus...</span>
                        <span class="text-[10px] font-medium text-slate-500">Diperbarui <span id="lastUpdate" class="font-mono">–</span></span>
                    </span>
                </div>
                <button type="button" id="focusBus" disabled
                        class="btn-lift pointer-events-auto h-11 px-4 rounded-full bg-damri-navy text-white text-xs font-bold shadow-md hover:bg-damri-navyLight disabled:bg-slate-300 disabled:text-slate-500 disabled:cursor-not-allowed disabled:hover:translate-y-0 flex items-center gap-2 cursor-pointer shrink-0">
                    <i class="fa-solid fa-crosshairs"></i> <span class="hidden sm:inline">Fokus ke bus</span><span class="sm:hidden">Bus</span>
                </button>
            </div>
        </div>

        <!-- Kartu tiket (diisi detailTiket.js) -->
        <aside id="infoPanel" aria-label="Informasi perjalanan"
               class="relative z-[600] -mt-6 lg:mt-0 rounded-t-3xl lg:rounded-3xl bg-white shadow-[0_-8px_30px_rgba(15,23,42,.12)] lg:shadow-2xl lg:border lg:border-slate-200
                      flex flex-col overflow-hidden
                      lg:absolute lg:left-5 lg:top-5 lg:bottom-5 lg:w-[400px]">
            <div class="p-6 text-sm text-slate-500">Memuat informasi bus...</div>
        </aside>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        // Simpan data bus terkini sebelum cariTiket.js menimpanya dengan data awal
        window.__busSnapshot = sessionStorage.getItem('damri_buses_temp');
    </script>
    <script src="js/cariTiket.js"></script>
    <script src="js/detailTiket.js?v=<?= time(); ?>"></script>
</body>
</html>