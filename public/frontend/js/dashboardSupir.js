
const FIREBASE_URL = 'https://bis-tracking-default-rtdb.asia-southeast1.firebasedatabase.app/lokasi.json';
const KIRIM_TIAP_MS = 3000;

const $btn      = $('#toggleTracker');
const $label    = $('#toggleLabel');
const $icon     = $('#toggleIcon');
const $card     = $('#trackerCard');
const $dot      = $('#statusDot');
const $status   = $('#statusText');
const $error    = $('#trackerError');

let watchId = null;
let posisiTerakhir = null;
let timerKirim = null;
let wakeLock = null;

// ---------- Tanggal ----------
$('#tanggalHariIni').text(
    new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
);

// ---------- Tampilan tombol & status ----------
function tampilkanAktif(aktif) {
    $card.toggleClass('is-live', aktif);
    $btn.attr('aria-pressed', aktif);
    if (aktif) {
        $label.text('Nonaktifkan Tracker');
        $icon.attr('class', 'fa-solid fa-stop');
        $btn.removeClass('bg-amber-500 hover:bg-amber-400 text-damri-navy shadow-amber-500/25')
            .addClass('bg-white hover:bg-red-50 text-red-600 shadow-black/10');
        $dot.removeClass('bg-slate-400').addClass('bg-emerald-400');
        $status.text('Aktif, posisi dikirim');
    } else {
        $label.text('Aktifkan Tracker');
        $icon.attr('class', 'fa-solid fa-location-crosshairs');
        $btn.removeClass('bg-white hover:bg-red-50 text-red-600 shadow-black/10')
            .addClass('bg-amber-500 hover:bg-amber-400 text-damri-navy shadow-amber-500/25');
        $dot.removeClass('bg-emerald-400').addClass('bg-slate-400');
        $status.text('Tidak aktif');
    }
}

function tampilkanError(pesan) {
    if (!pesan) { $error.addClass('hidden').text(''); return; }
    $error.removeClass('hidden').text(pesan);
}

function perbaruiAngka(p, waktu) {
    $('#valLat').text(p.latitude.toFixed(5));
    $('#valLng').text(p.longitude.toFixed(5));
    $('#valAkurasi').text('±' + Math.round(p.akurasi) + ' m');
    if (waktu) {
        $('#valWaktu').text(waktu.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }));
    }
}

function resetAngka() {
    $('#valLat, #valLng, #valAkurasi, #valWaktu').text('–');
}

// ---------- Firebase ----------
async function kirimKeFirebase(data) {
    const res = await fetch(FIREBASE_URL, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    if (!res.ok) throw new Error('Firebase menolak (' + res.status + ')');
}

async function kirimPosisi() {
    if (!posisiTerakhir) return;
    try {
        const sekarang = new Date();
        await kirimKeFirebase({
            aktif: true,
            latitude: posisiTerakhir.latitude,
            longitude: posisiTerakhir.longitude,
            akurasi: posisiTerakhir.akurasi,
            waktu: sekarang.toISOString()
        });
        perbaruiAngka(posisiTerakhir, sekarang);
        tampilkanError('');
        $status.text('Aktif, posisi dikirim');
    } catch (err) {
        console.error(err);
        tampilkanError('Gagal mengirim ke server. Cek koneksi internet, pengiriman dicoba lagi otomatis.');
        $status.text('Aktif, koneksi bermasalah');
    }
}

// ---------- GPS ----------
function mulaiTracker() {
    if (!('geolocation' in navigator)) {
        tampilkanError('Perangkat ini tidak mendukung GPS.');
        return;
    }
    tampilkanError('');
    $btn.prop('disabled', true);
    $label.text('Mencari sinyal GPS...');

    watchId = navigator.geolocation.watchPosition(
        (pos) => {
            posisiTerakhir = {
                latitude: pos.coords.latitude,
                longitude: pos.coords.longitude,
                akurasi: pos.coords.accuracy
            };
            if (!timerKirim) {
                // Posisi pertama: nyalakan tampilan dan kirim langsung
                $btn.prop('disabled', false);
                tampilkanAktif(true);
                kirimPosisi();
                timerKirim = setInterval(kirimPosisi, KIRIM_TIAP_MS);
                tahanLayar();
            }
        },
        (err) => {
            console.error(err);
            const pesan = err.code === 1
                ? 'Izin lokasi ditolak. Izinkan lokasi di pengaturan browser lalu coba lagi.'
                : 'Sinyal GPS belum didapat. Pindah ke area terbuka lalu coba lagi.';
            hentikanLokal();
            tampilkanError(pesan);
        },
        { enableHighAccuracy: true, maximumAge: 1000, timeout: 10000 }
    );
}

function hentikanLokal() {
    if (watchId !== null) navigator.geolocation.clearWatch(watchId);
    clearInterval(timerKirim);
    watchId = null;
    timerKirim = null;
    posisiTerakhir = null;
    lepasLayar();
    $btn.prop('disabled', false);
    tampilkanAktif(false);
}

async function hentikanTracker() {
    hentikanLokal();
    resetAngka();
    try {
        await kirimKeFirebase({ aktif: false, waktu: new Date().toISOString() });
    } catch (err) {
        console.error(err);
        tampilkanError('Tracker mati di perangkat ini, tapi server belum menerima kabar. Cek koneksi.');
    }
}

// ---------- Jaga layar tetap menyala ----------
async function tahanLayar() {
    try {
        if ('wakeLock' in navigator) wakeLock = await navigator.wakeLock.request('screen');
    } catch (e) { /* tidak wajib */ }
}
function lepasLayar() {
    try { if (wakeLock) wakeLock.release(); } catch (e) {}
    wakeLock = null;
}
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible' && watchId !== null) tahanLayar();
});

$btn.on('click', () => {
    if (watchId === null) mulaiTracker();
    else hentikanTracker();
});

// ---------- Status jadwal ----------
function menit(hhmm) {
    const [h, m] = hhmm.split(':').map(Number);
    return h * 60 + m;
}

function perbaruiJadwal() {
    const now = new Date();
    const nowMin = now.getHours() * 60 + now.getMinutes();
    let sudahAdaBerikutnya = false;

    $('#listJadwal .jadwal-item').each(function () {
        const $it = $(this);
        const mulai = menit($it.data('berangkat'));
        const selesai = menit($it.data('tiba'));
        const $badge = $it.find('.status-badge');
        const $dotJ = $it.find('.dot');
        const $kartu = $it.find('.card');

        $badge.removeClass('bg-slate-200 text-slate-600 bg-emerald-100 text-emerald-700 bg-amber-100 text-amber-700 bg-slate-100 text-slate-400');
        $dotJ.removeClass('bg-slate-300 bg-emerald-500 bg-amber-500');
        $kartu.removeClass('bg-slate-50 border-slate-100 bg-emerald-50 border-emerald-200 bg-amber-50 border-amber-200 opacity-60');

        if (nowMin >= mulai && nowMin <= selesai) {
            $badge.text('Berlangsung').addClass('bg-emerald-100 text-emerald-700');
            $dotJ.addClass('bg-emerald-500');
            $kartu.addClass('bg-emerald-50 border-emerald-200');
        } else if (nowMin > selesai) {
            $badge.text('Selesai').addClass('bg-slate-100 text-slate-400');
            $dotJ.addClass('bg-slate-300');
            $kartu.addClass('bg-slate-50 border-slate-100 opacity-60');
        } else if (!sudahAdaBerikutnya) {
            sudahAdaBerikutnya = true;
            $badge.text('Berikutnya').addClass('bg-amber-100 text-amber-700');
            $dotJ.addClass('bg-amber-500');
            $kartu.addClass('bg-amber-50 border-amber-200');
        } else {
            $badge.text('Menunggu').addClass('bg-slate-200 text-slate-600');
            $dotJ.addClass('bg-slate-300');
            $kartu.addClass('bg-slate-50 border-slate-100');
        }
    });
}

perbaruiJadwal();
setInterval(perbaruiJadwal, 30000);

// Kalau tab ditutup saat aktif, tandai tidak aktif (best effort)
window.addEventListener('pagehide', () => {
    if (watchId !== null) {
        navigator.sendBeacon && navigator.sendBeacon(FIREBASE_URL + '?x-http-method-override=PATCH',
            new Blob([JSON.stringify({ aktif: false })], { type: 'text/plain' }));
    }
});