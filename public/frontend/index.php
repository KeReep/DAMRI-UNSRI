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
        <section class="relative bg-white pt-6 pb-20 overflow-hidden min-h-[500px] lg:min-h-[560px] flex items-center">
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
       
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10 w-full flex flex-col lg:flex-row items-center gap-8">
                <div class="w-full lg:w-1/2 flex flex-col space-y-5 reveal-item is-visible">
                    <div class="flex flex-col space-y-1">
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.15] text-damri-navy">
                            Perjalanan Nyaman,
                        </h1>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.15] text-amber-500">
                            Untuk Mahasiswa Unsri
                        </h1>
                    </div>

                    <p class="text-slate-600 text-mds sm:text-base leading-relaxed max-w-xl">
                        Layanan pemesanan tiket bus DAMRI khusus untuk mahasiswa Universitas Sriwijaya. Pesan tiket mudah, cepat, dan aman.
                    </p>
 
                    <div class="pt-2 flex flex-col sm:flex-row flex-wrap gap-3 max-w-xl">
                        <div class="flex-1 min-w-[210px] flex items-center gap-3 p-3 rounded-2xl bg-white/90 backdrop-blur-sm border border-slate-100 shadow-sm">
                            <div class="w-[55px] h-[55px] rounded-full bg-damri-navy/10 text-damri-navy flex items-center justify-center shrink-0">
                                <img src="https://iconlogovector.com/uploads/images/2024/02/lg-65dbaf7833649-Universitas-Sriwijaya.webp" alt="" class="">
                            </div>
                            <div class="flex flex-col">
                                <h4 class="font-bold text-xs text-slate-800">RUMAH KITA</h4>
                                <p class="text-[11px] text-slate-500">Universitas Sriwijaya</p>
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
                                    <span class="text-[10px] font-medium text-damri-navy/80">Pilih jam keberangkatan mu</span>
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
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 flex flex-col">
                <div class="flex flex-col md:flex-row md:items-center justify-center mb-8 gap-4 reveal-item">
                    <div class="flex flex-col justify-center items-center text-center">
                        <h2 class="text-2xl font-bold text-damri-navy">Rute Damri Unsri</h2>
                        <p class="text-xs text-slate-500 mt-1">Menghubungkan antara Kampus Bukit dan Kampus Indralaya</p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-6">
                    <div class="flex-1 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-4 reveal-item">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 bg-blue-50 text-damri-navy font-bold text-[11px] rounded-full">Universitas Sriwijaya</span>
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
                            <span class="px-3 py-1 bg-amber-50 text-amber-600 font-bold text-[11px] rounded-full">Universitas Sriwijaya</span>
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
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 flex flex-col">
                <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-10 space-y-2 reveal-item">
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
                    <div class="w-full h-[420px] lg:h-[460px] rounded-2xl overflow-hidden border border-slate-200 shadow-inner flex">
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

        <!-- Section Gabut / Mini Break -->
        <section class="py-10 bg-slate-50/80 border-t border-slate-100">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-10">
                <div class="reveal-item rounded-2xl bg-white border border-slate-200/90 shadow-sm px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                    <div class="flex flex-col space-y-1">
                        <span class="inline-flex items-center justify-center sm:justify-start gap-1.5 text-[11px] font-bold uppercase tracking-wider text-amber-500">
                            <i class="fa-solid fa-sparkles"></i> Haii!
                        </span>
                        <h3 class="text-sm sm:text-base font-extrabold text-damri-navy">
                            Bosen yaa nungguin bisnya dateng?
                        </h3>
                        <p class="text-xs text-slate-500">
                            coba deh klik tombol di samping, siapa tau bisa membantu hihi
                        </p>
                    </div>

                    <a href="easterEgg.php"
                       class="group inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-damri-navy hover:bg-amber-500 text-white hover:text-damri-navy font-bold text-xs shadow-sm transition-all duration-200 shrink-0">
                        <i class="fa-solid fa-earth-americas text-amber-400 group-hover:text-damri-navy transition-colors"></i>
                        <span>pencet aku</span>
                        <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Section Jadwal -->
        <section id="jadwal" class="py-16 bg-slate-100">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-10 flex flex-col">
                <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-12 space-y-2 reveal-item">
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
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="07:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="08:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="10:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="12:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="14:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 15.30 WIB</span>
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
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="07:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="07:35">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="11:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="13:00">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.00 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                    <div class="jadwal-item relative pl-6 reveal-item" data-time="16:15">
                        <div class="dot absolute -left-[9px] top-4 w-4 h-4 rounded-full bg-slate-300 border-2 border-white transition-all"></div>
                        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between gap-2">
                            <div class="flex flex-col space-y-1">
                                <span class="font-bold text-slate-800 text-sm block">06.00 - 16.20 WIB</span>
                                <span class="status-badge hidden text-[10px] px-2.5 py-0.5 rounded-full font-bold"></span>
                            </div>
                            <a href="cariTiket.php" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition-colors shrink-0">Pesan Tiket</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Informasi Keunggulan -->
<section id="informasi" class="py-12 bg-white">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="reveal-item rounded-3xl bg-damri-navy text-white p-6 sm:p-8 lg:p-10 shadow-xl overflow-hidden relative">
            <!-- Aksen dekoratif tipis di pojok -->
            <div class="hidden xl:block absolute -right-16 -top-16 w-64 h-64 rounded-full bg-damri-amber/10 pointer-events-none"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-8 border-b border-white/15">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="px-3 py-1 rounded-full bg-damri-amber text-damri-navy text-[11px] font-black uppercase tracking-wider">
                        DAMRI UNSRI
                    </span>
                    <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                        Ayoo naik DAMRI!
                    </h3>
                </div>
                <p class="text-xs sm:text-sm text-blue-100/90 max-w-xl">
                    Dari cek jadwal, booking kursi, sampai simpan e-tiket buat perjalanan rutin kampus—semuanya dibuat sesimpel mungkin.
                </p>
            </div>

            <div class="relative pt-8 flex flex-wrap gap-4 lg:gap-5">
                <div class="flex-1 min-w-[260px] rounded-2xl bg-white/[0.06] hover:bg-white/[0.1] border border-white/10 p-5 transition-colors flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-widest text-damri-amber">01 · Booking</span>
                        <i class="fa-solid fa-ticket text-damri-amber/80"></i>
                    </div>
                    <p class="text-sm font-semibold leading-snug text-white">
                        Pilih jadwal kapan saja sebelum berangkat ke halte tanpa antre dadakan.
                    </p>
                </div>

                <div class="flex-1 min-w-[260px] rounded-2xl bg-white/[0.06] hover:bg-white/[0.1] border border-white/10 p-5 transition-colors flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-widest text-damri-amber">02 · Jadwal</span>
                        <i class="fa-solid fa-route text-damri-amber/80"></i>
                    </div>
                    <p class="text-sm font-semibold leading-snug text-white">
                        Acuan keberangkatan rutin kampus terhadap jadwal biar estimasi waktu makin jelas.
                    </p>
                </div>

                <div class="flex-1 min-w-[260px] rounded-2xl bg-white/[0.06] hover:bg-white/[0.1] border border-white/10 p-5 transition-colors flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-widest text-damri-amber">03 · Bayar</span>
                        <i class="fa-solid fa-wallet text-damri-amber/80"></i>
                    </div>
                    <p class="text-sm font-semibold leading-snug text-white">
                        Tarif ramah dengan opsi pembayaran digital yang praktis.
                    </p>
                </div>

                <div class="flex-1 min-w-[260px] rounded-2xl bg-white/[0.06] hover:bg-white/[0.1] border border-white/10 p-5 transition-colors flex flex-col justify-between gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-widest text-damri-amber">04 · E-Tiket</span>
                        <i class="fa-solid fa-qrcode text-damri-amber/80"></i>
                    </div>
                    <p class="text-sm font-semibold leading-snug text-white">
                        Barcode langsung siap dicek dari riwayat tiket dan bisa dicetak kapan saja.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- Section Interior Bus -->
        <section id="interior" class="py-20 bg-white">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 flex flex-col">
                <div class="flex flex-col items-center text-center max-w-2xl mx-auto mb-12 space-y-2 reveal-item">
                    <h2 class="text-2xl sm:text-3xl font-bold text-damri-navy">Kenyamanan Interior Bus DAMRI</h2>
                    <p class="text-xs text-slate-500">Rasakan pengalaman perjalanan kampus yang bersih, aman, dan nyaman dengan berbagai fasilitas penunjang.</p>
                </div>

                <div class="flex flex-col md:flex-row flex-wrap gap-6">
                    <div class="group flex-1 min-w-[300px] relative bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col reveal-item">
                        <div class="h-56 lg:h-64 overflow-hidden relative flex">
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
                  
                    <div class="group flex-1 min-w-[300px] relative bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col reveal-item">
                        <div class="h-56 lg:h-64 overflow-hidden relative flex">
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
                
                    <div class="group flex-1 min-w-[300px] relative bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col reveal-item">
                        <div class="h-56 lg:h-64 overflow-hidden relative flex">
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
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
                <div class="flex flex-col lg:flex-row gap-10 lg:gap-14 items-center">
                    <div class="w-full lg:w-1/2 reveal-item">
                        <div class="relative max-w-2xl mx-auto lg:max-w-none flex">
                            <div class="absolute -inset-2 bg-gradient-to-r from-damri-navy to-amber-500 rounded-3xl opacity-20 blur-xl"></div>
                            <img src="../images/damri.jpg" 
                                 alt="Armada Bus DAMRI Universitas Sriwijaya"
                                 class="relative z-10 w-full rounded-2xl object-cover"
                            />
                        </div>
                    </div>

                    <div class="w-full lg:w-1/2 flex flex-col space-y-4 reveal-item">
                        <h2 class="text-2xl sm:text-3xl font-bold text-damri-navy leading-tight">
                            Solusi Transportasi Resmi & Terintegrasi Mahasiswa UNSRI
                        </h2>
                        
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            DAMRI UNSRI merupakan angkutan transportasi umum utama yang menghubungkan Kampus Palembang dan Kampus Indralaya secara terintergrasi. Layanan ini memfasilitasi mahasiswa, dosen, dan staf universitas agar dapat beraktivitas dengan aman, hemat, dan tepat waktu.
                        </p>

                        <div class="pt-3 flex flex-col space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-damri-amber text-damri-navy flex items-center justify-center shrink-0 text-xs font-bold mt-0.5">✓</div>
                                <p class="text-xs text-slate-700 font-medium">Armada bus ber-AC dan terawat secara berkala untuk kenyamanan selama perjalanan.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-damri-amber text-damri-navy flex items-center justify-center shrink-0 text-xs font-bold mt-0.5">✓</div>
                                <p class="text-xs text-slate-700 font-medium">Pilihan titik pemberhentian strategis di lingkungan internal maupun luar kampus.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-damri-amber text-damri-navy flex items-center justify-center shrink-0 text-xs font-bold mt-0.5">✓</div>
                                <p class="text-xs text-slate-700 font-medium">Tarif terjangkau bagi civitas akademika Universitas Sriwijaya.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
     <?php include 'footer.php'?>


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