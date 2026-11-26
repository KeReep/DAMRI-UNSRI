<!DOCTYPE html>
<html lang="id">
<head>
   <?php include 'head.php';?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }
        .href {
            font-size : 1rem;
        }
        .footer{
            font-size : 0.875rem;
        }

        /* Animasi muncul perlahan saat di-scroll */
        .reveal-item {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .reveal-item {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen flex flex-col justify-between">
   <?php include 'navbar.php';?>
    <main id="beranda" class="flex-grow flex flex-col">
        <!-- Hero Section -->
        <section class="relative bg-white pt-6 pb-20 overflow-hidden min-h-[480px] lg:min-h-[520px] flex items-center">
            <div class="absolute inset-0 z-0 flex justify-end pointer-events-none">
                <div class="relative w-full lg:w-3/4 h-full">
                    <img src="../images/lnding-page.jpeg" 
                         alt="Bus DAMRI Universitas Sriwijaya" 
                         class="w-full h-full object-cover object-right"
                         />
                    <div class="absolute inset-0 bg-gradient-to-r from-white via-white/95 via-10% to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
                </div>
            </div>
       
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full flex flex-col lg:flex-row items-center gap-8">
                <div class="w-full lg:w-1/2 flex flex-col space-y-5 reveal-item is-visible">
                    <div class="flex flex-col space-y-1">
                        <h1 class="text-4xl sm:text-5xl lg:text-5xl font-black tracking-tight leading-[1.15] text-damri-navy">
                            Perjalanan Nyaman,
                        </h1>
                        <h1 class="text-4xl sm:text-5xl lg:text-5xl font-black tracking-tight leading-[1.15] text-amber-500">
                            Untuk Mahasiswa Unsri
                        </h1>
                    </div>

                    <p class="text-slate-600 text-mds sm:text-base leading-relaxed max-w-md">
                        Layanan pemesanan tiket bus DAMRI khusus untuk mahasiswa Universitas Sriwijaya. Pesan tiket mudah, cepat, dan aman.
                    </p>
 
                    <div class="pt-2 flex flex-col sm:flex-row flex-wrap gap-3 max-w-lg">
                        <div class="flex-1 min-w-[210px] flex items-center gap-3 p-3 rounded-2xl bg-white/90 backdrop-blur-sm border border-slate-100 shadow-sm">
                            <div class="w-9 h-9 rounded-full bg-damri-navy/10 text-damri-navy flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-shield-halved text-base"></i>
                            </div>
                            <div class="flex flex-col">
                                <h4 class="font-bold text-xs text-slate-800">Aman & Terpercaya</h4>
                                <p class="text-[11px] text-slate-500">Layanan resmi DAMRI</p>
                            </div>
                        </div>

                        <a href="cariTiket.php"
                           class="group flex-1 min-w-[230px] flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-gradient-to-r from-amber-400 to-damri-amber hover:from-amber-500 hover:to-amber-500 text-damri-navy font-extrabold text-xs sm:text-sm shadow-md shadow-amber-500/25 hover:shadow-lg hover:shadow-amber-500/35 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer">
                            <span class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-damri-navy text-amber-400 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                                    <i class="fa-solid fa-ticket text-sm"></i>
                                </span>
                                <span class="flex flex-col text-left">
                                    <span>Pesan Tiket Sekarang</span>
                                    <span class="text-[10px] font-medium text-damri-navy/80">Pilih jadwal & kursi</span>
                                </span>
                            </span>
                            <i class="fa-solid fa-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bagian Rute dan Map -->
        <section id="rute" class="py-16 bg-slate-50/70 border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col">
                <div class="flex flex-col md:flex-row md:items-center justify-center mb-8 gap-4 reveal-item">
                    <div class="flex flex-col justify-center items-center text-center">
                        <h2 class="text-2xl font-bold text-damri-navy">Rute Damri Unsri</h2>
                        <p class="text-xs text-slate-500 mt-1">Menghubungkan antara Kampus Bukit dan Kampus Indralaya</p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-6">
                    <div class="flex-1 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-4 reveal-item">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 bg-blue-50 text-damri-navy font-bold text-[11px] rounded-full">Rute tol Palindra</span>
                            <span class="text-amber-500 font-extrabold text-md">Rp 15.000</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex flex-col">
                                <h4 class="font-bold text-md text-slate-800">Kampus Bukit Palembang</h4>
                                <p class="text-xs text-slate-400">Penjemputan Kumpul Halte Bukit</p>
                            </div>
                            <div class="flex-grow flex items-center justify-center px-2">
                                <div class="h-0.5 bg-slate-200 w-full relative">
                                    <i class="fa-solid fa-bus text-damri-navy text-xs absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 bg-white px-1"></i>
                                </div>
                            </div>
                            <div class="text-right flex flex-col">
                                <h4 class="font-bold text-md text-slate-800">Kampus Indralaya</h4>
                                <p class="text-xs text-slate-400">Terminal Bus UNSRI</p>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                            <span class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-amber-500"></i> Estimasi ±45 menit
                            </span>
                            <a href="cariTiket.php"
                               class="group inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-damri-navy hover:bg-amber-500 text-white hover:text-damri-navy font-bold text-xs shadow-sm transition-all duration-200">
                                <span>Pesan Sekarang</span>
                                <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="flex-1 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-4 reveal-item">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 bg-amber-50 text-amber-600 font-bold text-[11px] rounded-full">Rute tol Palindra</span>
                            <span class="text-amber-500 font-extrabold text-md">Rp 15.000</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="flex flex-col">
                                <h4 class="font-bold text-md text-slate-800">Kampus Indralaya</h4>
                                <p class="text-xs text-slate-400">Terminal Bus UNSRI</p>
                            </div>
                            <div class="flex-grow flex items-center justify-center px-2">
                                <div class="h-0.5 bg-slate-200 w-full relative">
                                    <i class="fa-solid fa-bus text-amber-500 text-xs absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 bg-white px-1"></i>
                                </div>
                            </div>
                            <div class="text-right flex flex-col">
                                <h4 class="font-bold text-md text-slate-800">Kampus Bukit Palembang</h4>
                                <p class="text-xs text-slate-400">Halte Bukit</p>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                            <span class="text-[11px] text-slate-400 flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-amber-500"></i> Estimasi ±45 menit
                            </span>
                            <a href="cariTiket.php"
                               class="group inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-damri-navy hover:bg-amber-500 text-white hover:text-damri-navy font-bold text-xs shadow-sm transition-all duration-200">
                                <span>Pesan Sekarang</span>
                                <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Lokasi Kampus -->
        <section id="lokasi" class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col">
                <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-10 space-y-2 reveal-item">
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-xs rounded-full inline-block">Lokasi</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-damri-navy">Titik Kampus UNSRI</h2>
                    <p class="text-xs text-slate-500">Lihat lokasi Kampus Indralaya dan Kampus Bukit Palembang.</p>
                </div>

                <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-4 pb-5 sm:p-6 flex flex-col space-y-4 reveal-item">
                    <!-- Tombol pilih lokasi -->
                    <div class="flex flex-wrap justify-center gap-3">
                        <button type="button" data-lokasi="indralaya"
                            class="btn-lokasi px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-damri-navy text-white transition-colors">
                            <i class="fa-solid fa-location-dot mr-1"></i> Kampus Indralaya
                        </button>
                        <button type="button" data-lokasi="bukit"
                            class="btn-lokasi px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-slate-50 text-slate-700 transition-colors">
                            <i class="fa-solid fa-location-dot mr-1"></i> Kampus Bukit
                        </button>
                    </div>

                    <!-- Peta (embed Google Maps) -->
                    <div class="w-full h-[400px] rounded-2xl overflow-hidden border border-slate-200 shadow-inner flex">
                        <iframe id="mapFrame"
                            src="https://maps.google.com/maps?q=Universitas+Sriwijaya+Indralaya&output=embed"
                            class="w-full h-full border-0 flex-1"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section Jadwal -->
        <section id="jadwal" class="py-16 bg-slate-100">
            <div class="max-w-xl mx-auto px-4 sm:px-6 flex flex-col">
                <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-12 space-y-2 reveal-item">
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-xs rounded-full inline-block">Jadwal</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-damri-navy">Operasional DAMRI UNSRI</h2>
                    <p class="text-xs text-slate-500">Jadwal DAMRI UNSRI berlaku Senin - Jumat.</p>
                </div>

                <div class="relative flex mb-8 bg-white p-1.5 rounded-2xl shadow-sm border border-slate-200 overflow-hidden reveal-item">
                    <div id="tabIndicator" class="absolute top-1.5 bottom-1.5 left-1.5 w-[calc(50%-0.375rem)] bg-damri-navy rounded-xl transition-transform duration-300 ease-in-out shadow"></div>
    
                    <button id="tabBukit" type="button" class="relative z-10 flex-1 py-2.5 text-center font-bold text-xs text-white transition-colors duration-300">
                        Bukit → Indralaya
                    </button>
                    
                    <button id="tabIndralaya" type="button" class="relative z-10 flex-1 py-2.5 text-center font-bold text-xs text-slate-500 hover:text-slate-700 transition-colors duration-300">
                        Indralaya → Bukit
                    </button>
                </div>

                <!-- TIMELINE 1: Bukit -> Indralaya -->
                <div id="timelineBukit" class="relative border-l-2 border-slate-200 ml-4 flex flex-col space-y-5">
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="06:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.15 - 07.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="07:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">07.00 - 07.45 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="08:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">08.00 - 08.45 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="10:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">10.15 - 11.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="12:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">12.15 - 13.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="14:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">14.00 - 14.45 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                </div>

                <!-- TIMELINE 2: Indralaya -> Bukit (Default hidden) -->
                <div id="timelineIndralaya" class="relative border-l-2 border-slate-200 ml-4 flex flex-col space-y-5 hidden">
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="06:30">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.30 - 07.15 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="07:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">07.15 - 08.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="07:35">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">08.00 - 08.45 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="11:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">11.00 - 11.45 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="13:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">13.00 - 13.45 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="16:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">16.15 - 17.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Informasi Keunggulan -->
        <section id="informasi" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap gap-6">
                    <div class="flex-1 min-w-[230px] p-6 rounded-2xl bg-slate-50/70 border border-slate-100 flex items-start gap-4 shadow-sm reveal-item">
                        <div class="w-12 h-12 rounded-xl bg-damri-navy/10 text-damri-navy flex items-center justify-center shrink-0 text-lg">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <div class="flex flex-col space-y-1">
                            <h4 class="font-bold text-sm text-slate-800">Pemesanan Online</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Pesan tiket kapan saja dan di mana saja.</p>
                        </div>
                    </div>

                    <div class="flex-1 min-w-[230px] p-6 rounded-2xl bg-slate-50/70 border border-slate-100 flex items-start gap-4 shadow-sm reveal-item">
                        <div class="w-12 h-12 rounded-xl bg-damri-navy/10 text-damri-navy flex items-center justify-center shrink-0 text-lg">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="flex flex-col space-y-1">
                            <h4 class="font-bold text-sm text-slate-800">Jadwal Terpercaya</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Jadwal keberangkatan tepat waktu.</p>
                        </div>
                    </div>

                    <div class="flex-1 min-w-[230px] p-6 rounded-2xl bg-slate-50/70 border border-slate-100 flex items-start gap-4 shadow-sm reveal-item">
                        <div class="w-12 h-12 rounded-xl bg-damri-navy/10 text-damri-navy flex items-center justify-center shrink-0 text-lg">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <div class="flex flex-col space-y-1">
                            <h4 class="font-bold text-sm text-slate-800">Pembayaran Aman</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Transaksi aman dengan berbagai metode pembayaran.</p>
                        </div>
                    </div>

                    <div class="flex-1 min-w-[230px] p-6 rounded-2xl bg-slate-50/70 border border-slate-100 flex items-start gap-4 shadow-sm reveal-item">
                        <div class="w-12 h-12 rounded-xl bg-damri-navy/10 text-damri-navy flex items-center justify-center shrink-0 text-lg">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <div class="flex flex-col space-y-1">
                            <h4 class="font-bold text-sm text-slate-800">Bantuan 24/7</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Layanan pelanggan siap membantu Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Interior Bus -->
        <section id="interior" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col">
                <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-12 space-y-2 reveal-item">
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-xs rounded-full inline-block">Fasilitas Bus</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-damri-navy">Kenyamanan Interior Bus DAMRI</h2>
                    <p class="text-xs text-slate-500">Rasakan pengalaman perjalanan kampus yang bersih, aman, dan nyaman dengan berbagai fasilitas penunjang.</p>
                </div>

                <div class="flex flex-col md:flex-row flex-wrap gap-6">
                    <div class="group flex-1 min-w-[280px] relative bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col reveal-item">
                        <div class="h-52 overflow-hidden relative flex">
                            <img src="../images/interior_damri.jpg" alt="Kursi & Suasana Cabin DAMRI" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 cursor-pointer"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <span class="text-xs text-white font-medium flex items-center gap-1.5"><i class="fa-solid fa-expand"></i> Perbesar Gambar</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col space-y-1">
                            <h4 class="font-bold text-xs text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-chair text-amber-500"></i> Kursi Ergonomis & AC SEJUK
                            </h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Tempat duduk empuk dengan leg-room luas untuk istirahat nyaman selama perjalanan.
                            </p>
                        </div>
                    </div>
                  
                    <div class="group flex-1 min-w-[280px] relative bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col reveal-item">
                        <div class="h-52 overflow-hidden relative flex">
                            <img src="../images/interior2.jpg" 
                                 alt="Kapasitas & Kebersihan Bus" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 cursor-pointer">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <span class="text-xs text-white font-medium flex items-center gap-1.5"><i class="fa-solid fa-expand"></i> Perbesar Gambar</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col space-y-1">
                            <h4 class="font-bold text-xs text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-broom text-amber-500"></i> Kabin Bersih & Steril
                            </h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Armada rutin dibersihkan sebelum jadwal keberangkatan demi kesehatan civitas akademika.
                            </p>
                        </div>
                    </div>
                
                    <div class="group flex-1 min-w-[280px] relative bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col reveal-item">
                        <div class="h-52 overflow-hidden relative flex">
                            <img src="../images/interior3.jpg" 
                                 alt="Fasilitas Keselamatan Interior Bus" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 cursor-pointer">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <span class="text-xs text-white font-medium flex items-center gap-1.5"><i class="fa-solid fa-expand"></i> Perbesar Gambar</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col space-y-1">
                            <h4 class="font-bold text-xs text-slate-800 flex items-center gap-2">
                                <i class="fa-solid fa-shield-cat text-amber-500"></i> Standar Keamanan Tinggi
                            </h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Dilengkapi palu pemecah kaca darurat, APAR, dan sabuk pengaman di setiap kursi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Tentang Layanan -->
        <section id="tentang" class="py-20 bg-slate-50/60 border-t border-slate-100 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-10 items-center">
                    <div class="w-full lg:w-1/2 reveal-item">
                        <div class="relative max-w-lg mx-auto lg:max-w-none flex">
                            <div class="absolute -inset-2 bg-gradient-to-r from-damri-navy to-amber-500 rounded-3xl opacity-20 blur-xl"></div>
                            <img src="../images/damri.jpg" 
                                 alt="Armada Bus DAMRI Universitas Sriwijaya"
                                 class="relative z-10 w-full rounded-2xl object-cover"
                            />
                        </div>
                    </div>

                    <div class="w-full lg:w-1/2 flex flex-col space-y-4 reveal-item">
                        <span class="px-3 py-1 bg-amber-100 text-amber-700 font-bold text-xs rounded-full inline-block self-start">Tentang Layanan</span>
                        <h2 class="text-2xl sm:text-3xl font-bold text-damri-navy leading-tight">
                            Solusi Transportasi Resmi & Terintegrasi Mahasiswa UNSRI
                        </h2>
                        
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            DAMRI UNSRI merupakan angkutan transportasi umum utama yang menghubungkan Kampus Palembang dan Kampus Indralaya secara terintergrasi. Layanan ini memfasilitasi mahasiswa, dosen, dan staf universitas agar dapat beraktivitas dengan aman, hemat, dan tepat waktu.
                        </p>

                        <div class="pt-3 flex flex-col space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 text-xs font-bold mt-0.5">✓</div>
                                <p class="text-xs text-slate-700 font-medium">Armada bus ber-AC dan terawat secara berkala untuk kenyamanan selama perjalanan.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 text-xs font-bold mt-0.5">✓</div>
                                <p class="text-xs text-slate-700 font-medium">Pilihan titik pemberhentian strategis di lingkungan internal maupun luar kampus.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 text-xs font-bold mt-0.5">✓</div>
                                <p class="text-xs text-slate-700 font-medium">Tarif subsidi khusus mahasiswa Universitas Sriwijaya.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer id="kontak" class="bg-damri-navy pt-12 pb-6 border-t border-slate-800 reveal-item">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col">
            <div class="flex flex-col md:flex-row flex-wrap gap-8 pb-10 border-b border-slate-700/50 justify-between">
                <div class="w-full lg:w-5/12 flex flex-col space-y-3">
                    <div class="flex items-center gap-2">
                        <img src="../images/logo_damri.png" class="w-[130px] h-[45px] object-contain shrink-0" />
                        <span class="text-3xl font-black tracking-tight font-[700] text-amber-500">UNSRI</span>     
                    </div>
                    <p class="text-xs text-white max-w-sm leading-relaxed">
                        Layanan resmi DAMRI untuk mahasiswa Universitas Sriwijaya. Nikmati perjalanan nyaman dengan harga terjangkau.
                    </p>
                </div>

                <div class="w-full sm:w-auto md:flex-1 lg:max-w-[200px] flex flex-col space-y-2">
                    <h5 class="text-damri-amber font-bold text-xs tracking-wider uppercase">Tautan Cepat</h5>
                    <ul class="flex flex-col space-y-1.5 text-xs text-slate-400">
                        <li><a href="#beranda" class="footer text-white hover:text-gray-400 transition-colors text-xs">Beranda</a></li>
                        <li><a href="cariTiket.php" class="footer text-white hover:text-gray-400 text-md transition-colors text-xs">Pesan Tiket</a></li>
                        <li><a href="#jadwal" class="footer text-white hover:text-gray-400 transition-colors text-xs">Jadwal</a></li>
                        <li><a href="#rute" class="footer text-white hover:text-gray-400 transition-colors text-xs">Rute</a></li>
                    </ul>
                </div>

                <div class="w-full sm:w-auto md:flex-1 lg:max-w-[260px] flex flex-col space-y-2">
                    <h5 class="text-damri-amber font-bold text-xs tracking-wider uppercase">Kontak Kami</h5>
                    <ul class="flex flex-col space-y-2 text-xs text-slate-400">
                        <li class="flex text-white hover:text-gray-400 transition-colors items-center gap-2.5">
                            <i class="fa-solid fa-phone text-amber-500 text-xs"></i>
                            <span>0711-1234567</span>
                        </li>
                        <li class="flex text-white hover:text-gray-400 transition-colors items-center gap-2.5">
                            <i class="fa-solid fa-envelope text-amber-500 text-xs"></i>
                            <span>info@damriunsri.ac.id</span>
                        </li>
                        <li class="flex text-white hover:text-gray-400 transition-colors items-center gap-2.5">
                            <i class="fa-solid fa-location-dot text-amber-500 text-xs"></i>
                            <span>Palembang, Sumatera Selatan</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 text-center text-[11px] text-slate-400">
                <p>&copy; 2026 DAMRI UNSRI. Kelompok 6 L3 2026.</p>
            </div>
        </div>
    </footer>

    <div id="toast" class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-4 py-2.5 rounded-xl shadow-xl flex items-center gap-2.5 transform translate-y-16 opacity-0 transition-all duration-300 pointer-events-none text-xs">
        <i class="fa-solid fa-circle-check text-emerald-400"></i>
        <span id="toastMsg">Notifikasi</span>
    </div>

    <script src="js/mapLandingPage.js"></script>
    <script src="js/index.js"></script>
    <script>
        (function () {
            const items = document.querySelectorAll('.reveal-item');
            if (!items.length) return;

            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReduced || !('IntersectionObserver' in window)) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry, idx) => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('is-visible');
                            }, Math.min(idx * 70, 280));
                            obs.unobserve(entry.target);
                        }
                    });
                },
                {
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
                }
            );

            items.forEach(el => {
                if (!el.classList.contains('is-visible')) {
                    observer.observe(el);
                }
            });
        })();
    </script>
</body>
</html>