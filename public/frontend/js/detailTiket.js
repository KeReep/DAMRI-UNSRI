// detailTiket.js — detail perjalanan + posisi bus live dari Firebase (ditulis dashboard supir)
// Bergantung pada cariTiket.js (defaultBuses, singkatan) yang dimuat sebelumnya.

$(document).ready(function () {
    const KAPASITAS = 40;
    const FIREBASE_URL = 'https://bis-tracking-default-rtdb.asia-southeast1.firebasedatabase.app/lokasi.json';
    const POLL_MS = 3000;
    const BATAS_USANG_MS = 30000; // tanpa update lebih dari ini = sinyal terputus

    // ---------- 1. Data bus ----------
    // Pulihkan data terkini (sisa kursi setelah pemesanan) yang tadi ditimpa cariTiket.js
    let buses = defaultBuses;
    if (window.__busSnapshot) {
        try {
            buses = JSON.parse(window.__busSnapshot);
            sessionStorage.setItem('damri_buses_temp', window.__busSnapshot);
        } catch (e) { buses = defaultBuses; }
    }

    const params = new URLSearchParams(window.location.search);
    const idParam = params.get('id');
    const asalParam = params.get('asal');
    const tujuanParam = params.get('tujuan');
    const jamParam = params.get('jam');

    const bus =
        buses.find((b) => idParam && String(b.id) === idParam) ||
        buses.find((b) => b.asal === asalParam && b.tujuan === tujuanParam && b.jam === jamParam);

    const asalNama = bus ? bus.asal : (asalParam || BKT);
    const tujuanNama = bus ? bus.tujuan : (tujuanParam || IDL);
    const jamBerangkat = bus ? bus.jam : (jamParam || '');

    // ---------- 2. Kartu tiket ----------
    const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

    function renderInfo() {
        if (!bus) {
            $('#infoPanel').html(`
                <div class="p-6 flex flex-col gap-4">
                    <a href="cariTiket.php" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-damri-navy w-fit"><i class="fa-solid fa-arrow-left"></i> Kembali ke jadwal</a>
                    <h1 class="text-xl font-bold text-slate-900">Jadwal tidak ditemukan</h1>
                    <p class="text-sm text-slate-500">Bus yang kamu buka tidak ada di daftar jadwal. Kembali ke daftar dan pilih lagi.</p>
                    <a href="cariTiket.php" class="btn-lift h-12 rounded-xl bg-damri-navyLight hover:bg-damri-navy text-white text-sm font-bold flex items-center justify-center">Lihat jadwal bus</a>
                </div>`);
            return;
        }

        const penuh = bus.sisa === 0;
        const SEGMEN = 20;
        let terisi = Math.round((bus.sisa / KAPASITAS) * SEGMEN);
        if (bus.sisa > 0 && terisi === 0) terisi = 1;
        const segmen = Array.from({ length: SEGMEN }, (_, i) =>
            `<span class="h-2.5 flex-1 rounded-full ${i < terisi ? (penuh ? 'bg-red-500' : 'bg-emerald-500') : 'bg-slate-200'}"></span>`).join('');

        $('#infoPanel').html(`
            <!-- Kepala tiket: rute -->
            <header class="shrink-0 bg-gradient-to-br from-damri-navy via-damri-blue to-damri-navyLight text-white px-6 pt-5 pb-6 relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-red blur-2xl pointer-events-none"></div>

                <div class="relative flex items-center justify-between gap-3">
                    <a href="cariTiket.php" class="inline-flex items-center gap-2 text-xs font-semibold text-blue-100 hover:text-white transition-colors">
                        <i class="fa-solid fa-arrow-left"></i> Jadwal
                    </a>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 border border-white/20 px-3 py-1 text-[11px] font-semibold">
                        <span class="h-2 w-2 rounded-full ${bus.color}"></span>${bus.status}
                    </span>
                </div>

                <h1 class="relative mt-4 text-2xl font-black tracking-tight leading-tight">
                    ${singkatan[bus.asal] || bus.asal}
                    <i class="fa-solid fa-arrow-right text-amber-400 text-lg mx-1"></i>
                    ${singkatan[bus.tujuan] || bus.tujuan}
                </h1>

                <!-- Garis waktu -->
                <ol class="relative mt-5 grid grid-cols-[14px_1fr] gap-x-4">
                    <li class="contents">
                        <div class="flex flex-col items-center">
                            <span class="mt-1.5 h-3.5 w-3.5 shrink-0 rounded-full bg-amber-400 ring-4 ring-amber-400/25"></span>
                            <span class="flex-1 border-l-2 border-dashed border-white/35"></span>
                        </div>
                        <div class="pb-2">
                            <p class="text-3xl font-black tracking-tight leading-none">${bus.jam}</p>
                            <p class="mt-1.5 text-sm font-semibold text-blue-50">${bus.asal}</p>
                        </div>
                    </li>
                    <li class="contents">
                        <div class="flex justify-center"><span class="h-full border-l-2 border-dashed border-white/35"></span></div>
                        <p class="py-3 text-[11px] font-bold text-amber-300 flex items-center gap-2">
                            <i class="fa-solid fa-bus-simple"></i> ${bus.durasi} menit <span class="text-white/40">•</span> <span class="font-medium text-blue-100">${bus.via}</span>
                        </p>
                    </li>
                    <li class="contents">
                        <div class="flex flex-col items-center">
                            <span class="mt-1 h-3.5 w-3.5 shrink-0 rounded-sm bg-white ring-4 ring-white/25"></span>
                        </div>
                        <div>
                            <p class="text-3xl font-black tracking-tight leading-none">${bus.tiba}</p>
                            <p class="mt-1.5 text-sm font-semibold text-blue-50">${bus.tujuan}</p>
                        </div>
                    </li>
                </ol>
            </header>

            <!-- Badan: armada & kursi -->
            <div class="flex-1 lg:overflow-y-auto px-6 py-5 flex flex-col gap-5">
                <section aria-label="Armada" class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-damri-navy/10 text-damri-navy flex items-center justify-center shrink-0" aria-hidden="true">
                            <i class="fa-solid fa-bus-simple"></i>
                        </span>
                        <div class="flex flex-col min-w-0">
                            <p class="font-bold text-slate-900 leading-tight whitespace-nowrap">DAMRI</p>
                            <p class="text-xs text-slate-500 whitespace-nowrap">Bus kampus</p>
                        </div>
                    </div>
                    <span class="plat shrink-0 rounded-md px-3 py-1 text-base font-black text-slate-900 leading-tight" aria-label="Plat nomor ${bus.plat}">${bus.plat}</span>
                </section>

                <div class="border-t border-dashed border-slate-300"></div>

                <section aria-label="Ketersediaan kursi">
                    <div class="flex items-baseline justify-between gap-3">
                        <p class="text-base font-bold ${penuh ? 'text-red-700' : 'text-emerald-700'}">${penuh ? 'Penuh' : 'Sisa ' + bus.sisa + ' kursi'}</p>
                        <p class="text-xs font-medium text-slate-400">dari ${KAPASITAS} kursi</p>
                    </div>
                    <div class="mt-2.5 flex gap-1" role="img" aria-label="${bus.sisa} dari ${KAPASITAS} kursi tersedia">${segmen}</div>
                </section>
            </div>

            <!-- Kaki: tarif & aksi -->
            <footer class="shrink-0 border-t border-slate-200 bg-slate-50 px-6 py-4 flex items-center gap-4">
                <div class="flex flex-col shrink-0">
                    <span class="text-[11px] text-slate-500 font-semibold">Tarif mahasiswa</span>
                    <span class="text-2xl font-black text-amber-700 leading-tight">${bus.harga}</span>
                </div>
                ${penuh
                    ? `<button type="button" disabled class="h-12 flex-1 rounded-xl bg-slate-200 text-slate-400 text-sm font-bold cursor-not-allowed">Penuh</button>`
                    : `<a href="cariTiket.php?pesan=${bus.id}" class="btn-lift h-12 flex-1 rounded-xl bg-amber-500 hover:bg-amber-400 text-damri-navy text-sm font-extrabold shadow-md shadow-amber-500/25 flex items-center justify-center gap-2">
                           <i class="fa-solid fa-ticket"></i> Pesan tiket
                       </a>`}
            </footer>
        `);
    }
    renderInfo();

    // ---------- 3. Peta ----------
    const koordinatBukit = L.latLng(-2.9862900391795524, 104.73358453588199);
    const koordinatIndralaya = L.latLng(-3.219026701484382, 104.64995106202615);

    function koordinatHalte(nama) {
        const t = (nama || '').toLowerCase();
        if (t.includes('bukit')) return koordinatBukit;
        if (t.includes('indralaya')) return koordinatIndralaya;
        return koordinatBukit;
    }
    const titikAsal = koordinatHalte(asalNama);
    const titikTujuan = koordinatHalte(tujuanNama);

    const map = L.map('map', { zoomControl: false }).setView([-3.0973, 104.6978], 11);
    L.control.zoom({ position: 'bottomright' }).addTo(map);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    function haltePin(warnaBg, warnaIkon, ikon) {
        return L.divIcon({
            className: 'halte-marker',
            html: `<div style="width:32px;height:32px;border-radius:9999px;background:${warnaBg};border:3px solid #fff;color:${warnaIkon};display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(15,23,42,.3);font-size:13px"><i class="fa-solid ${ikon}"></i></div>`,
            iconSize: [32, 32], iconAnchor: [16, 16], popupAnchor: [0, -16]
        });
    }
    L.marker(titikAsal, { icon: haltePin('#F59E0B', '#1E3A8A', 'fa-location-dot') })
        .addTo(map).bindPopup(`<b>Keberangkatan</b><br>${asalNama}`);
    L.marker(titikTujuan, { icon: haltePin('#1E3A8A', '#FBBF24', 'fa-flag-checkered') })
        .addTo(map).bindPopup(`<b>Tujuan</b><br>${tujuanNama}`);

    // Sisakan ruang di kiri untuk kartu tiket (desktop)
    map.fitBounds(L.latLngBounds([titikAsal, titikTujuan]), isDesktop()
        ? { paddingTopLeft: [460, 80], paddingBottomRight: [80, 80] }
        : { padding: [50, 50] });

    // Pusatkan titik di area peta yang tidak tertutup kartu
    function fokusKe(latlng, zoom, animasi) {
        const geser = isDesktop() ? 210 : 0;
        const pusat = map.unproject(map.project(latlng, zoom).subtract([geser, 0]), zoom);
        if (animasi) map.flyTo(pusat, zoom, { duration: 1.2 });
        else map.setView(pusat, zoom);
    }

    // Garis rute jalan
    if (L.Routing && typeof L.Routing.control === 'function') {
        const rute = L.Routing.control({
            waypoints: [titikAsal, titikTujuan],
            routeWhileDragging: false,
            addWaypoints: false,
            draggableWaypoints: false,
            fitSelectedRoutes: false,
            show: false,
            createMarker: () => null,
            lineOptions: {
                addWaypoints: false,
                styles: [
                    { color: '#172554', opacity: 0.25, weight: 9 },
                    { color: '#1E3A8A', opacity: 0.95, weight: 5 }
                ]
            }
        }).addTo(map);
        rute.on('routingerror', (e) => console.warn('Gagal memuat jalur rute:', e));
    }

    // ---------- 4. Bus live dari Firebase ----------
    const busIcon = L.divIcon({
        className: 'bus-marker',
        html: `<div style="width:44px;height:44px;border-radius:9999px;background:#1E3A8A;border:3px solid #F59E0B;color:#FBBF24;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(15,23,42,.35);font-size:19px"><i class="fa-solid fa-bus"></i></div>`,
        iconSize: [44, 44], iconAnchor: [22, 22], popupAnchor: [0, -22]
    });

    let busMarker = null;
    let accuracyCircle = null;
    let sudahFokus = false;

    const $chip = $('#gpsChip');
    const $dot = $('#gpsDot');
    const $text = $('#gpsText');
    const $focus = $('#focusBus');

    function setStatus(teks, warna, live) {
        $text.text(teks);
        $dot.removeClass('bg-slate-400 bg-emerald-400 bg-amber-500 bg-red-500').addClass(warna);
        $chip.toggleClass('is-live', !!live);
    }

    function hapusBus() {
        if (busMarker) { map.removeLayer(busMarker); busMarker = null; }
        if (accuracyCircle) { map.removeLayer(accuracyCircle); accuracyCircle = null; }
        sudahFokus = false;
        $focus.prop('disabled', true);
        $('#lastUpdate').text('–');
    }

    function tampilkanBus(lat, lng, akurasi, waktu) {
        const ak = Number.isFinite(akurasi) && akurasi > 0 ? akurasi : 20;
        const pos = [lat, lng];
        const popup = `<b>Bus DAMRI UNSRI</b><br>${bus ? bus.plat : ''}<br><small>Akurasi ±${Math.round(ak)} m</small>`;

        if (busMarker) {
            busMarker.setLatLng(pos).setPopupContent(popup);
        } else {
            busMarker = L.marker(pos, { icon: busIcon }).addTo(map).bindPopup(popup);
        }
        if (accuracyCircle) {
            accuracyCircle.setLatLng(pos).setRadius(ak);
        } else {
            accuracyCircle = L.circle(pos, { radius: ak, color: '#1E3A8A', fillColor: '#3B82F6', fillOpacity: 0.18, weight: 1 }).addTo(map);
        }
        if (!sudahFokus) {
            fokusKe(L.latLng(pos), 14, false);
            sudahFokus = true;
        }
        $focus.prop('disabled', false);
        if (waktu) {
            $('#lastUpdate').text(new Date(waktu).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }));
        }
    }

    $focus.on('click', () => {
        if (busMarker) fokusKe(busMarker.getLatLng(), 16, true);
    });

    async function ambilLokasiBus() {
        try {
            const res = await fetch(FIREBASE_URL, { cache: 'no-store' });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            // Supir belum / tidak mengaktifkan tracker
            if (!data || data.aktif === false) {
                hapusBus();
                setStatus('Bus belum berangkat', 'bg-slate-400', false);
                return;
            }

            const lat = Number(data.latitude);
            const lng = Number(data.longitude);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                setStatus('Koordinat tidak valid', 'bg-amber-500', false);
                return;
            }

            tampilkanBus(lat, lng, Number(data.akurasi), data.waktu);

            const umur = data.waktu ? Date.now() - new Date(data.waktu).getTime() : 0;
            if (umur > BATAS_USANG_MS) {
                setStatus('Sinyal bus terputus', 'bg-amber-500', false);
            } else {
                setStatus('Bus aktif · live GPS', 'bg-emerald-400', true);
            }
        } catch (err) {
            console.error('Gagal mengambil lokasi bus:', err);
            setStatus('Gagal terhubung ke server', 'bg-red-500', false);
        }
    }

    ambilLokasiBus();
    setInterval(ambilLokasiBus, POLL_MS);
});