import './bootstrap';
import Alpine from 'alpinejs';

document.documentElement.classList.add('js');

/* Animasi muncul saat elemen masuk layar. */
const pengamat = 'IntersectionObserver' in window
    ? new IntersectionObserver((daftar) => daftar.forEach((e) => {
        if (!e.isIntersecting) return;
        e.target.classList.add('tampak');
        pengamat.unobserve(e.target);
    }), { threshold: 0.08 })
    : null;
document.querySelectorAll('[data-muncul]').forEach((el) => (pengamat ? pengamat.observe(el) : el.classList.add('tampak')));

/* Angka yang menghitung naik (dashboard). */
const gerakKurang = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
document.querySelectorAll('[data-hitung]').forEach((el) => {
    const target = Number(el.dataset.hitung);
    const format = (n) => (el.dataset.rupiah !== undefined ? 'Rp ' : '') + Math.round(n).toLocaleString('id-ID');
    if (gerakKurang || !target) return;
    const mulai = performance.now();
    const jalan = (waktu) => {
        const p = Math.min((waktu - mulai) / 900, 1);
        el.textContent = format(target * (1 - (1 - p) ** 3));
        if (p < 1) requestAnimationFrame(jalan);
    };
    requestAnimationFrame(jalan);
});

/* Cegah kirim ganda pada formulir. */
document.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return;
    const tombol = e.submitter;
    if (tombol && e.target.method === 'post') setTimeout(() => { tombol.disabled = true; }, 0);
});
window.addEventListener('pageshow', (e) => {
    if (e.persisted) document.querySelectorAll('button:disabled').forEach((t) => { t.disabled = false; });
});

/* Tombol bayar Midtrans Snap. Status akhir hanya berasal dari webhook. */
Alpine.data('bayarSnap', (url) => ({
    memuat: false,
    galat: '',
    async bayar() {
        this.memuat = true;
        this.galat = '';
        try {
            const { data } = await window.axios.post(url, {}, { headers: { Accept: 'application/json' } });
            if (!window.snap) throw new Error('Halaman pembayaran gagal dimuat. Periksa koneksi lalu muat ulang.');
            const ulang = () => window.location.reload();
            window.snap.pay(data.snap_token, { onSuccess: ulang, onPending: ulang, onClose: ulang, onError: ulang });
        } catch (e) {
            this.galat = e.response?.data?.message || e.message;
            this.memuat = false;
        }
    },
}));

/* Sisa waktu bayar, memakai jam server agar tidak terpengaruh jam perangkat. */
Alpine.data('hitungMundur', (batas, sekarangServer) => ({
    teks: '--:--',
    init() {
        const selisih = sekarangServer - Date.now() / 1000;
        const tik = () => {
            const sisa = Math.max(0, Math.round(batas - (Date.now() / 1000 + selisih)));
            this.teks = `${String(Math.floor(sisa / 60)).padStart(2, '0')}:${String(sisa % 60).padStart(2, '0')}`;
            if (sisa === 0) {
                clearInterval(pewaktu);
                setTimeout(() => window.location.reload(), 1500);
            }
        };
        const pewaktu = setInterval(tik, 1000);
        tik();
    },
}));

Alpine.data('salin', (teks) => ({
    sudah: false,
    async salin() {
        try {
            await navigator.clipboard.writeText(teks);
            this.sudah = true;
            setTimeout(() => { this.sudah = false; }, 2000);
        } catch {
            window.prompt('Salin teks berikut:', teks);
        }
    },
}));

/* Badge pesanan dikirim, diperiksa berkala tanpa memuat ulang halaman. */
Alpine.data('notifPesanan', (awal, url) => ({
    jumlah: awal,
    baru: false,
    init() {
        setInterval(async () => {
            if (document.hidden) return;
            try {
                const { data } = await window.axios.get(url, { headers: { Accept: 'application/json' } });
                if (data.jumlah > this.jumlah) {
                    this.baru = true;
                    setTimeout(() => { this.baru = false; }, 8000);
                }
                this.jumlah = data.jumlah;
            } catch { /* coba lagi pada putaran berikutnya */ }
        }, 20000);
    },
}));

window.Alpine = Alpine;
Alpine.start();

/* Chart.js hanya diunduh di halaman dashboard. */
const kanvas = document.getElementById('grafik-penjualan');
if (kanvas) {
    import('chart.js/auto').then(({ default: Chart }) => {
        const data = JSON.parse(kanvas.dataset.grafik);
        new Chart(kanvas, {
            type: 'bar',
            data: { labels: data.label, datasets: [{ label: 'Penjualan', data: data.data, backgroundColor: '#25832F', hoverBackgroundColor: '#FF6D12', borderRadius: 6 }] },
            options: {
                maintainAspectRatio: false,
                animation: gerakKurang ? false : { duration: 900, easing: 'easeOutQuart' },
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => 'Rp ' + c.parsed.y.toLocaleString('id-ID') } } },
                scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0, callback: (v) => 'Rp ' + v.toLocaleString('id-ID') } } },
            },
        });
    });
}

/* Pustaka QR hanya diunduh di halaman pembayaran QRIS. */
const kanvasQr = document.querySelector('canvas[data-qr]');
if (kanvasQr) {
    import('qrcode').then(({ default: QRCode }) => QRCode.toCanvas(kanvasQr, kanvasQr.dataset.qr, { width: 512, margin: 2, color: { dark: '#1F2A1F', light: '#FFFFFF' } }));
}
