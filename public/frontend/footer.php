    <!DOCTYPE html>
    <html lang="en">
    <head>
        <?php include 'head.php'?>
    </head>
    <body>
        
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
    
                    <div class="w-full sm:w-auto mdgi:flex-1 lg:max-w-[200px] flex flex-col space-y-2">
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
    </body>
    </html>
    