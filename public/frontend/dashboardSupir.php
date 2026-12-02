<?php
// dashboardSupir.php — Dashboard supir DAMRI UNSRI
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hanya supir yang boleh masuk
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'driver') {
    header('Location: loginPage.php');
    exit;
}

$namaSupir = $_SESSION['nama'] ?? 'Supir';

// Jadwal tetap supir: 4 perjalanan setiap hari, tidak berubah.
// Ganti isi array ini kalau jam atau rute supir berbeda.
$jadwalSupir = [
    ['berangkat' => '06:15', 'tiba' => '07:00', 'asal' => 'Halte Unsri Bukit',        'tujuan' => 'Terminal Unsri Indralaya'],
    ['berangkat' => '08:00', 'tiba' => '08:45', 'asal' => 'Terminal Unsri Indralaya', 'tujuan' => 'Halte Unsri Bukit'],
    ['berangkat' => '12:00', 'tiba' => '12:45', 'asal' => 'Halte Unsri Bukit',        'tujuan' => 'Terminal Unsri Indralaya'],
    ['berangkat' => '15:00', 'tiba' => '15:45', 'asal' => 'Terminal Unsri Indralaya', 'tujuan' => 'Halte Unsri Bukit'],
];

$pageTitle = 'Dashboard Supir - DAMRI UNSRI';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'head.php'; ?>
    <style>
        :focus-visible { outline: 2px solid #F59E0B; outline-offset: 2px; }

        .tracker-banner {
            background: linear-gradient(135deg, #1E3A8A 0%, #024CAA 55%, #2563EB 100%);
        }

        /* Titik status: berdenyut saat tracker aktif */
        .pulse-dot { position: relative; }
        .is-live .pulse-dot::after {
            content: '';
            position: absolute; inset: 0;
            border-radius: 9999px;
            background: #34d399;
            animation: pulse-ring 1.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }
        @keyframes pulse-ring {
            0%   { transform: scale(1);   opacity: 0.7; }
            100% { transform: scale(3.2); opacity: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .is-live .pulse-dot::after { animation: none; }
        }

        .btn-track { transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease; }
        .btn-track:hover  { transform: translateY(-2px); }
        .btn-track:active { transform: translateY(0) scale(0.98); }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen p-3 sm:p-5 lg:p-6">
<div class="max-w-[1200px] mx-auto flex flex-col gap-5 sm:gap-6">

    <!-- Header -->
    <header class="bg-white border border-slate-200 rounded-[2rem] p-4 sm:p-5 flex items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3 min-w-0">
            <img src="../images/logo_damri.png" alt="DAMRI" class="w-[110px] h-[38px] object-contain shrink-0">
            <span class="text-2xl font-black tracking-tight text-amber-500 hidden sm:inline">UNSRI</span>
            <div class="hidden md:block h-8 w-px bg-slate-200 mx-2"></div>
            <div class="hidden md:block min-w-0">
                <h1 class="text-lg font-black tracking-tight text-damri-navy leading-tight">Dashboard Supir</h1>
                <p id="tanggalHariIni" class="text-[11px] font-medium text-slate-500">&nbsp;</p>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <div class="text-right hidden sm:block">
                <p class="text-xs font-bold text-slate-800 leading-tight"><?= htmlspecialchars($namaSupir) ?></p>
                <p class="text-[11px] text-slate-500">Supir DAMRI</p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-damri-navy text-white flex items-center justify-center shrink-0" aria-hidden="true">
                <i class="fa-solid fa-id-card-clip"></i>
            </div>
            <a href="../backend/auth/logout.php"
               class="h-10 px-4 rounded-2xl bg-slate-100 border border-slate-200 text-xs font-bold text-red-600 hover:bg-red-50 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-right-from-bracket"></i><span class="hidden sm:inline">Logout</span>
            </a>
        </div>
    </header>

    <main class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">

        <!-- Tracker -->
        <section id="trackerCard" class="lg:col-span-7 tracker-banner text-white rounded-[2.5rem] p-6 sm:p-8 relative overflow-hidden shadow-xl"
                 aria-labelledby="trackerTitle">
            <div class="absolute -right-12 -bottom-12 w-72 h-72 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col gap-6">
                <div class="flex items-center justify-between gap-3">
                    <span class="px-3 py-1 bg-amber-500 text-damri-navy font-black text-[10px] uppercase tracking-wider rounded-full">
                        Tracker Posisi
                    </span>
                    <span class="flex items-center gap-2 text-xs font-semibold text-blue-100" aria-live="polite">
                        <span class="pulse-dot w-2.5 h-2.5 rounded-full bg-slate-400 inline-block" id="statusDot"></span>
                        <span id="statusText">Tidak aktif</span>
                    </span>
                </div>

                <div class="space-y-2">
                    <h2 id="trackerTitle" class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                        Bagikan posisi bus ke penumpang
                    </h2>
                    <p id="trackerHint" class="text-sm text-slate-200 leading-relaxed max-w-xl">
                        Aktifkan saat bus mulai berangkat. Posisi dikirim tiap 3 detik dan tampil di peta penumpang. Biarkan halaman ini terbuka selama perjalanan.
                    </p>
                </div>

                <button type="button" id="toggleTracker" aria-pressed="false"
                        class="btn-track w-full sm:w-auto sm:self-start px-7 py-4 rounded-2xl bg-amber-500 hover:bg-amber-400 text-damri-navy font-extrabold text-sm shadow-lg shadow-amber-500/25 flex items-center justify-center gap-3 cursor-pointer">
                    <i id="toggleIcon" class="fa-solid fa-location-crosshairs"></i>
                    <span id="toggleLabel">Aktifkan Tracker</span>
                </button>

                <p id="trackerError" role="alert" class="hidden text-xs font-semibold text-red-100 bg-red-500/30 border border-red-300/30 rounded-xl px-4 py-2.5"></p>

                <!-- Data terakhir -->
                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    <div class="bg-white/10 border border-white/15 backdrop-blur-md rounded-2xl p-3.5">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-blue-200">Latitude</dt>
                        <dd id="valLat" class="mt-1 font-mono text-sm font-bold">–</dd>
                    </div>
                    <div class="bg-white/10 border border-white/15 backdrop-blur-md rounded-2xl p-3.5">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-blue-200">Longitude</dt>
                        <dd id="valLng" class="mt-1 font-mono text-sm font-bold">–</dd>
                    </div>
                    <div class="bg-white/10 border border-white/15 backdrop-blur-md rounded-2xl p-3.5">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-blue-200">Akurasi</dt>
                        <dd id="valAkurasi" class="mt-1 font-mono text-sm font-bold">–</dd>
                    </div>
                    <div class="bg-white/10 border border-white/15 backdrop-blur-md rounded-2xl p-3.5">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-blue-200">Terkirim</dt>
                        <dd id="valWaktu" class="mt-1 font-mono text-sm font-bold">–</dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- Jadwal -->
        <section class="lg:col-span-5 bg-white border border-slate-200 rounded-[2.5rem] p-6 sm:p-8 shadow-sm" aria-labelledby="jadwalTitle">
            <div class="flex items-start justify-between gap-3 mb-6">
                <div>
                    <h2 id="jadwalTitle" class="text-xl font-black tracking-tight text-damri-navy">Jadwal Anda</h2>
                    <p class="text-xs text-slate-500 mt-1">4 perjalanan, sama setiap hari Senin sampai Jumat.</p>
                </div>
                <span class="w-10 h-10 rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center shrink-0" aria-hidden="true">
                    <i class="fa-regular fa-calendar-check"></i>
                </span>
            </div>

            <ol id="listJadwal" class="relative border-l-2 border-slate-200 ml-3 flex flex-col gap-4">
                <?php foreach ($jadwalSupir as $i => $j): ?>
                <li class="jadwal-item relative pl-6"
                    data-berangkat="<?= $j['berangkat'] ?>" data-tiba="<?= $j['tiba'] ?>">
                    <span class="dot absolute -left-[9px] top-5 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-colors"></span>
                    <div class="card rounded-2xl border border-slate-100 bg-slate-50 p-4 transition-colors">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-black text-slate-800 text-base tracking-tight">
                                <?= str_replace(':', '.', $j['berangkat']) ?> – <?= str_replace(':', '.', $j['tiba']) ?> <span class="text-[11px] font-bold text-slate-400">WIB</span>
                            </span>
                            <span class="status-badge text-[10px] px-2.5 py-0.5 rounded-full font-bold bg-slate-200 text-slate-600">Perjalanan <?= $i + 1 ?></span>
                        </div>
                        <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-slate-600 font-medium">
                            <span><?= htmlspecialchars($j['asal']) ?></span>
                            <i class="fa-solid fa-arrow-right text-amber-500 text-[10px] shrink-0"></i>
                            <span><?= htmlspecialchars($j['tujuan']) ?></span>
                        </div>
                    </div>
                </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </main>

    <p class="text-center text-[11px] text-slate-400 pb-2">&copy; 2026 DAMRI UNSRI. Kelompok 6 L3 2026.</p>
</div>

<script src="js/dashboardSupir.js"></script>
</body>
</html>