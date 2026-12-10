import './bootstrap';

import Alpine from 'alpinejs';

// salin teks ke clipboard (dipakai tombol Salin di user management)
window.copyText = async (text) => {
    try {
        await navigator.clipboard.writeText(text);
    } catch (e) {
        const t = document.createElement('textarea');
        t.value = text;
        document.body.appendChild(t);
        t.select();
        document.execCommand('copy');
        t.remove();
    }
};

// formulir pesanan: peringatan slot penuh sesuai tenggat yang dipilih (tanpa fetch)
Alpine.data('kapasitasForm', (minggu, tenggat = '') => ({
    minggu,
    tenggat,
    get info() {
        if (! this.tenggat) return null;
        return this.minggu.find((m) => this.tenggat >= m.awal && this.tenggat <= m.akhir) ?? null;
    },
    tanggal(iso) {
        return new Date(iso + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
    },
}));

// formulir password: daftar syarat tercentang langsung saat mengetik (server tetap memvalidasi)
Alpine.data('passwordForm', () => ({
    lihat: false,
    lama: '',
    baru: '',
    ulang: '',
    get panjang() { return this.baru.length >= 8; },
    get hurufBesarKecil() { return /[a-z]/.test(this.baru) && /[A-Z]/.test(this.baru); },
    get angka() { return /[0-9]/.test(this.baru); },
    get beda() { return this.baru.length > 0 && this.baru !== this.lama; },
    get sama() { return this.ulang.length > 0 && this.ulang === this.baru; },
    get siap() { return this.panjang && this.hurufBesarKecil && this.angka && this.sama; },
}));

// halaman chat: langsung ke pesan terbaru
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-scroll-bottom]').forEach((el) => { el.scrollTop = el.scrollHeight; });
});

window.Alpine = Alpine;
Alpine.start();