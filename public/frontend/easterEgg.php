<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'head.php'; ?>
    <title>Solar System Scope — Istirahat Sebentar</title>
</head>
<body class="bg-slate-950 font-sans text-slate-100 antialiased min-h-screen flex flex-col justify-between">


    <main class="flex-grow py-6 sm:py-8">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-500/15 text-amber-400 text-[11px] font-bold mb-1.5">
                        Selamat datang di easter egg pada web ini!!
                    </span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white">
                        Solar System Scope
                    </h1>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Geser untuk memutar pandangan, scroll untuk zoom, dan klik objek langit untuk melihat detailnya.
                    </p>
                </div>

                <a href="index.php#lokasi"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-amber-500 text-white hover:text-slate-950 font-bold text-xs border border-white/10 transition-colors self-start sm:self-auto">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke Halaman Utama</span>
                </a>
            </div>

            <div class="w-full h-[72vh] min-h-[600px] sm:h-[78vh] lg:h-[82vh] rounded-2xl overflow-hidden border-2 border-[#0f5c6e] bg-slate-900 shadow-2xl">
                <iframe
                    src="https://www.solarsystemscope.com/iframe"
                    class="w-full h-full border-0"
                    loading="lazy"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </main>

   
</body>
</html>