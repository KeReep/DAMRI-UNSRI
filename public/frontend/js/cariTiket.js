const BKT = 'Halte Unsri Bukit';
const IDL = 'Terminal Unsri Indralaya';
const singkatan = {
    'Halte Unsri Bukit': 'Bukit',
    'Terminal Unsri Indralaya': 'Indralaya'
};

const defaultBuses = [
    { id: 1, asal: BKT, tujuan: IDL, jam: '06:00', tiba: '06:45', sisa: 0,  durasi: 45, via: 'Via Tol Palindra', plat: 'BG 6371 CR', harga: 'Rp 15.000', status: 'Dalam perjalanan', color: 'bg-emerald-500' },
    { id: 2, asal: BKT, tujuan: IDL, jam: '07:00', tiba: '07:45', sisa: 8,  durasi: 45, via: 'Via Tol Palindra', plat: 'BG 2619 GB', harga: 'Rp 15.000', status: 'Dalam perjalanan', color: 'bg-emerald-500' },
    { id: 3, asal: BKT, tujuan: IDL, jam: '08:00', tiba: '08:45', sisa: 15, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 2772 HC', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' },
    { id: 4, asal: BKT, tujuan: IDL, jam: '10:00', tiba: '10:45', sisa: 40, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 9712 HU', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' },
    { id: 5, asal: IDL, tujuan: BKT, jam: '06:30', tiba: '07:15', sisa: 0,  durasi: 45, via: 'Via Tol Palindra', plat: 'BG 1714 BR', harga: 'Rp 15.000', status: 'Dalam perjalanan', color: 'bg-emerald-500' },
    { id: 6, asal: IDL, tujuan: BKT, jam: '07:30', tiba: '08:15', sisa: 12, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 3573 RD', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' },
    { id: 7, asal: IDL, tujuan: BKT, jam: '13:30', tiba: '14:15', sisa: 33, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 5932 SS', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' },
    { id: 8, asal: BKT, tujuan: IDL, jam: '11:00', tiba: '11:45', sisa: 0,  durasi: 45, via: 'Via Tol Palindra', plat: 'BG 4629 WC', harga: 'Rp 15.000', status: 'Dalam perjalanan', color: 'bg-emerald-500' },
    { id: 9, asal: BKT, tujuan: IDL, jam: '12:00', tiba: '12:45', sisa: 8,  durasi: 45, via: 'Via Tol Palindra', plat: 'BG 1489 NY', harga: 'Rp 15.000', status: 'Dalam perjalanan', color: 'bg-emerald-500' },
    { id: 10, asal: BKT, tujuan: IDL, jam: '12:10', tiba: '12:55', sisa: 15, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 6886 JH', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' },
    { id: 11, asal: BKT, tujuan: IDL, jam: '14:10', tiba: '14:55', sisa: 40, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 3425 QP', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' },
    { id: 12, asal: IDL, tujuan: BKT, jam: '08:00', tiba: '08:45', sisa: 0,  durasi: 45, via: 'Via Tol Palindra', plat: 'BG 6852 DQ', harga: 'Rp 15.000', status: 'Dalam perjalanan', color: 'bg-emerald-500' },
    { id: 13, asal: IDL, tujuan: BKT, jam: '09:30', tiba: '10:15', sisa: 12, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 7363 PN', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' },
    { id: 14, asal: IDL, tujuan: BKT, jam: '15:00', tiba: '15:45', sisa: 33, durasi: 45, via: 'Via Tol Palindra', plat: 'BG 1296 KW', harga: 'Rp 15.000', status: 'Menunggu keberangkatan', color: 'bg-slate-400' }
];

let selectedBus = null;

// Sinkronkan data awal agar perubahan pada defaultBuses selalu muncul saat halaman dimuat ulang
sessionStorage.setItem('damri_buses_temp', JSON.stringify(defaultBuses));

function getBusesData() {
    const storedBuses = sessionStorage.getItem('damri_buses_temp');
    return storedBuses ? JSON.parse(storedBuses) : defaultBuses;
}

// Fungsi Utama Menampilkan Bus (Menggunakan Flexbox Penuh, Tanpa Grid)
function renderBuses() {
    const asal = $('#asalSelect').val();
    const tujuan = $('#tujuanSelect').val();
    const jam = $('#jamInput').val();

    const buses = getBusesData();

    const filtered = buses.filter((b) => {
        const matchAsal = !asal || asal === 'SEMUA' || b.asal === asal;
        const matchTujuan = !tujuan || tujuan === 'SEMUA' || b.tujuan === tujuan;
        const matchJam = !jam || b.jam.startsWith(jam);
        return matchAsal && matchTujuan && matchJam;
    });

    $('#resultSubtitle').text(`Menampilkan ${filtered.length} jadwal bus`);

    if (filtered.length === 0) {
        $('#busListContainer').html('<p class="p-6 text-center text-sm text-slate-500 font-medium">Tidak ada jadwal yang sesuai.</p>');
        return;
    }

    $('#busListContainer').html(filtered.map((b) => {
        const isFull = b.sisa === 0;
        const persentaseKursi = Math.max(0, Math.min(100, (b.sisa / 40) * 100));

        return `
<article class="bus-card p-4 sm:p-6 hover:bg-slate-50 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 lg:gap-4">

    <!-- Atas (mobile): DAMRI + status -->
    <div class="flex items-center justify-between gap-2 lg:flex-col lg:items-start lg:justify-center lg:min-w-[170px] lg:order-2">
        <p class="font-bold text-slate-800 lg:ml-[40px]">DAMRI</p>
        <p class="text-xs sm:text-sm text-slate-500 font-medium flex items-center gap-1.5">
            <span class="h-1.5 w-1.5 shrink-0 rounded-full ${b.color}"></span>${b.status}
        </p>
    </div>

    <!-- Jam & Rute -->
    <div class="flex items-center gap-2 sm:gap-4 w-full lg:w-auto lg:order-1">
        <div class="flex flex-col shrink-0 min-w-[52px] sm:min-w-[64px]">
            <p class="text-lg sm:text-xl font-bold text-slate-900">${b.jam}</p>
            <p class="text-xs font-semibold text-slate-500">${singkatan[b.asal] || b.asal}</p>
        </div>
        <div class="flex flex-col items-center flex-1 min-w-0 px-1 sm:px-2">
            <p class="text-xs font-bold text-amber-700">${b.durasi} menit</p>
            <div class="my-1.5 h-px bg-slate-300 w-full lg:w-36"></div>
            <p class="text-[11px] sm:text-xs text-slate-400 truncate max-w-full">${b.via}</p>
        </div>
        <div class="flex flex-col shrink-0 text-right lg:text-left min-w-[52px] sm:min-w-[64px]">
            <p class="text-lg sm:text-xl font-bold text-slate-900">${b.tiba}</p>
            <p class="text-xs font-semibold text-slate-500">${singkatan[b.tujuan] || b.tujuan}</p>
        </div>
    </div>

    <!-- Kursi -->
    <div class="flex flex-col w-full lg:w-[140px] lg:min-w-[140px] lg:order-3">
        <p class="text-sm font-bold ${isFull ? 'text-red-700' : 'text-emerald-700'}">
            ${isFull ? 'Penuh' : 'Sisa ' + b.sisa + ' kursi'}
        </p>
        <div class="mt-1.5 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full ${isFull ? 'bg-red-500' : 'bg-emerald-500'}" style="width: ${persentaseKursi}%"></div>
        </div>
    </div>

    <!-- Harga & Tombol -->
    <div class="flex flex-col sm:flex-row lg:flex-col sm:items-center lg:items-end sm:justify-between gap-3 lg:gap-2 w-full lg:w-auto border-t lg:border-t-0 border-slate-100 pt-3 lg:pt-0 lg:order-4">
        <p class="text-lg font-bold text-amber-700">${b.harga}</p>
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <a href="detailTiket.php?id=${b.id}&asal=${encodeURIComponent(b.asal)}&tujuan=${encodeURIComponent(b.tujuan)}&jam=${b.jam}"
                class="h-11 sm:h-10 flex-1 sm:flex-none px-3 rounded-md text-sm font-semibold border border-slate-300 text-slate-700 hover:bg-slate-100 flex items-center justify-center gap-1.5 transition-colors">
                <i class="fa-solid fa-map-location-dot text-blue-600 text-xs"></i> Detail
            </a>
            <button type="button" ${isFull ? 'disabled' : ''}
                data-bus-id="${b.id}"
                class="pesan-btn h-11 sm:h-10 flex-1 sm:flex-none sm:w-[140px] px-4 rounded-md text-sm font-bold shadow-sm transition-all ${isFull ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-damri-navyLight text-white hover:bg-damri-navy'}">
                ${isFull ? 'Penuh' : 'Pesan tiket'}
            </button>
        </div>
    </div>

</article>`;

    }).join(''));
}

// Event Listeners
$('#asalSelect, #tujuanSelect, #jamInput').on('change', renderBuses);

$('#swapRouteBtn').on('click', function() {
    const asalVal = $('#asalSelect').val();
    const tujuanVal = $('#tujuanSelect').val();

    if (asalVal !== 'SEMUA' && tujuanVal !== 'SEMUA') {
        $('#asalSelect').val(tujuanVal);
        $('#tujuanSelect').val(asalVal);
        renderBuses();
    }
});

// Pesan Tiket
$(document).on('click', '.pesan-btn', function() {
    const busId = $(this).data('bus-id');
    const buses = getBusesData();
    selectedBus = buses.find((b) => b.id == busId);

    if (selectedBus) {
        $('#paymentPrice').text(selectedBus.harga);
        $('#paymentModal').css('display', 'flex');
    }
});

// Konfirmasi Pembayaran
$('#confirmPaymentBtn').on('click', function() {
    if (!selectedBus) return;

    const selectedMethod = $('input[name="metode"]:checked').val();
    $('#paymentModal').hide();

    const buses = getBusesData();
    const targetBus = buses.find((b) => b.id == selectedBus.id);
    if (targetBus && targetBus.sisa > 0) {
        targetBus.sisa -= 1;
        sessionStorage.setItem('damri_buses_temp', JSON.stringify(buses));
    }

    const kodeTiket = 'DMR-' + Math.floor(100000 + Math.random() * 900000);

    const tiketBaru = {
        kode: kodeTiket,
        asal: selectedBus.asal,
        tujuan: selectedBus.tujuan,
        jam: selectedBus.jam,
        harga: selectedBus.harga,
        metode: selectedMethod,
        tanggal: new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })
    };

    const historyList = JSON.parse(localStorage.getItem('damri_history')) || [];
    historyList.unshift(tiketBaru);
    localStorage.setItem('damri_history', JSON.stringify(historyList));

    $('#ticketCodeText').text(kodeTiket);
    $('#ticketAsal').text(singkatan[selectedBus.asal] || selectedBus.asal);
    $('#ticketTujuan').text(singkatan[selectedBus.tujuan] || selectedBus.tujuan);
    $('#ticketJam').text(selectedBus.jam);
    $('#ticketMetode').text(selectedMethod);

    if (typeof JsBarcode === 'function') {
        JsBarcode('#barcodeElement', kodeTiket, {
            format: 'CODE128',
            lineColor: 'black',
            width: 2,
            height: 50,
            displayValue: false
        });
    }

    $('#ticketDetailModal').css('display', 'flex');
    renderBuses();
});

$('#closePaymentModalBtn').on('click', () => $('#paymentModal').hide());
$('#closeTicketModalBtn, #finishTicketBtn').on('click', () => {
    $('#ticketDetailModal').hide();
});

// Jalankan saat pertama buka
renderBuses();

// Dari halaman detail: ?pesan=<id> langsung membuka pembayaran untuk bus itu
(function () {
    const idPesan = new URLSearchParams(window.location.search).get('pesan');
    if (!idPesan) return;
    const bus = getBusesData().find((b) => b.id == idPesan);
    if (bus && bus.sisa > 0) {
        selectedBus = bus;
        $('#paymentPrice').text(bus.harga);
        $('#paymentModal').css('display', 'flex');
    }
})();