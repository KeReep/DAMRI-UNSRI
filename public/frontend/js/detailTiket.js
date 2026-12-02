$(document).ready(function () {
    // 1. Ambil parameter dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const asal = urlParams.get('asal') || 'Halte Unsri Bukit';
    const tujuan = urlParams.get('tujuan') || 'Terminal Unsri Indralaya';
    const jam = urlParams.get('jam') || '08:00';

    // Tampilkan info rute di header
    $('#headerTitle').html(`<div class = "flex justify-center items-center gap-[10px]">
        ${asal} <div class = "h-[1.5px] w-[50px] bg-white "></div> ${tujuan}
        </div>`);
    $('#routeSub').text(`Jadwal Berangkat: ${jam} WIB`);

    // 2. Koordinat halte utama
    const koordinatBukit = L.latLng(-2.9761, 104.7455);
    const koordinatIndralaya = L.latLng(-3.2185, 104.6502);

    function resolveKoordinat(namaHalte, fallback) {
        const teks = (namaHalte || '').toLowerCase();
        if (teks.includes('bukit')) return koordinatBukit;
        if (teks.includes('indralaya')) return koordinatIndralaya;
        return fallback;
    }

    const titikAsal = resolveKoordinat(asal, koordinatBukit);
    const titikTujuan = resolveKoordinat(tujuan, koordinatIndralaya);

    // 3. Inisialisasi peta Leaflet
    const map = L.map('map').setView([-3.0973, 104.6978], 13);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Garis rute perjalanan berwarna kuning
    if (L.Routing && typeof L.Routing.control === 'function') {
        const routingControl = L.Routing.control({
            waypoints: [titikAsal, titikTujuan],
            routeWhileDragging: false,
            addWaypoints: false,
            draggableWaypoints: false,
            fitSelectedRoutes: true,
            show: false,
            lineOptions: {
                styles: [
                    { color: '#172554', opacity: 0.35, weight: 9 },
                    { color: '#00008B', opacity: 0.95, weight: 6 }
                ]
            }
        }).addTo(map);

        routingControl.on('routingerror', function (err) {
            console.warn('Gagal memuat jalur rute:', err);
        });
    }

    // Ikon bus kustom menggunakan Leaflet divIcon + Font Awesome
    const busIcon = L.divIcon({
        className: 'custom-bus-marker',
        html: `
            <div style="
                width: 40px;
                height: 40px;
                border-radius: 9999px;
                background-color: #1E3A8A;
                border: 3px solid #F59E0B;
                color: #FBBF24;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 6px 14px rgba(15, 23, 42, 0.35);
                font-size: 18px;
            ">
                <i class="fa-mosaic fa-solid fa-bus"></i>
            </div>
        `,
        iconSize: [40, 40],
        iconAnchor: [20, 20],
        popupAnchor: [0, -20]
    });

    let busMarker = null;
    let accuracyCircle = null;
    let firstReload = true;

    function setBusStatus(text, badgeClass) {
        $('#busStatusBadge')
            .text(text)
            .removeClass('bg-slate-400 bg-emerald-500 bg-red-500 bg-amber-500')
            .addClass(badgeClass);
    }

    function perbaruiIconBusDariGPS(lat, lng, akurasiMeter) {
        const akurasi = Number.isFinite(akurasiMeter) && akurasiMeter > 0 ? akurasiMeter : 20;
        const posisiGPS = [lat, lng];
        const popupHtml = `
            <b>Bus DAMRI UNSRI</b><br>
            Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}<br>
            <small>Akurasi: ±${Math.round(akurasi)} m</small>
        `;

        // Pindahkan atau buat ikon bus di posisi terbaru dari supir
        if (busMarker) {
            busMarker.setLatLng(posisiGPS).setPopupContent(popupHtml);
        } else {
            busMarker = L.marker(posisiGPS, { icon: busIcon })
                .addTo(map)
                .bindPopup(popupHtml)
                .openPopup();
        }

        // Perbarui atau buat lingkaran radius akurasi di titik GPS yang sama
        if (accuracyCircle) {
            accuracyCircle.setLatLng(posisiGPS);
            accuracyCircle.setRadius(akurasi);
        } else {
            accuracyCircle = L.circle(posisiGPS, {
                radius: akurasi,
                color: '#1E3A8A',
                fillColor: '#3B82F6',
                fillOpacity: 0.2
            }).addTo(map);
        }

        if (firstReload) {
            map.setView(posisiGPS, 15);
            firstReload = false;
        }

        setBusStatus('Bus Aktif (Live)', 'bg-emerald-500');
    }

    // 4. Ambil posisi bus dari Firebase (ditulis oleh dashboard supir)
    const FIREBASE_URL = 'https://bis-tracking-default-rtdb.asia-southeast1.firebasedatabase.app/lokasi.json';
    const POLL_MS = 3000;
    const BATAS_USANG_MS = 30000; // lebih dari ini tanpa update = sinyal terputus

    function hapusMarkerBus() {
        if (busMarker) { map.removeLayer(busMarker); busMarker = null; }
        if (accuracyCircle) { map.removeLayer(accuracyCircle); accuracyCircle = null; }
        firstReload = true;
    }

    async function ambilLokasiBus() {
        try {
            const res = await fetch(FIREBASE_URL, { cache: 'no-store' });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();

            // Belum ada data, atau supir menonaktifkan tracker
            if (!data || data.aktif === false) {
                hapusMarkerBus();
                setBusStatus('Bus Belum Berangkat', 'bg-slate-400');
                return;
            }

            const lat = Number(data.latitude);
            const lng = Number(data.longitude);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                setBusStatus('Koordinat Tidak Valid', 'bg-amber-500');
                return;
            }

            perbaruiIconBusDariGPS(lat, lng, Number(data.akurasi));

            // Posisi sudah lama tidak diperbarui supir
            const umur = data.waktu ? Date.now() - new Date(data.waktu).getTime() : 0;
            if (umur > BATAS_USANG_MS) {
                setBusStatus('Sinyal Bus Terputus', 'bg-amber-500');
            }
        } catch (error) {
            console.error('Gagal mengambil lokasi bus:', error);
            setBusStatus('Gagal Terhubung ke Server', 'bg-red-500');
        }
    }

    setBusStatus('Menghubungkan ke Bus...', 'bg-slate-400');
    ambilLokasiBus();
    setInterval(ambilLokasiBus, POLL_MS);
});