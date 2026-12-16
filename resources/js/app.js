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
