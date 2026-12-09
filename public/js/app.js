// =========================================================
// JS CRM Media Creative
// Isinya fungsi-fungsi kecil yang dipanggil dari tombol (onclick).
// =========================================================

// Buka popup <dialog> berdasarkan id-nya
function bukaPopup(id) {
    document.getElementById(id).showModal();
}

// Tutup popup <dialog> berdasarkan id-nya
function tutupPopup(id) {
    document.getElementById(id).close();
}

// Tampilkan / sembunyikan elemen (dipakai untuk menu di HP)
function tukarTampil(id) {
    document.getElementById(id).classList.toggle('terbuka');
}

// Tampilkan elemen (id) hanya kalau isi pilihan sama dengan nilai tertentu.
// Contoh: pilihan keahlian hanya muncul kalau role Desainer dipilih.
function tampilKalauDipilih(pilihan, nilai, id) {
    const elemen = document.getElementById(id);

    if (pilihan.value == nilai) {
        elemen.classList.remove('sembunyi');
    } else {
        elemen.classList.add('sembunyi');
    }
}

// Tampilkan / sembunyikan password di satu form.
// Dipanggil dari checkbox "Tampilkan password" atau tombol mata.
function lihatPassword(tombol) {
    const form = tombol.closest('form');
    const semuaInput = form.querySelectorAll('.input-password');

    semuaInput.forEach(function (input) {
        input.type = input.type === 'password' ? 'text' : 'password';
    });

    // ganti ikon mata (kalau ada)
    form.querySelectorAll('.ikon-mata, .ikon-mata-coret').forEach(function (ikon) {
        ikon.classList.toggle('sembunyi');
    });
}

// Salin teks ke clipboard, lalu tulisan tombol jadi "Tersalin" sebentar
function salinTeks(teks, tombol) {
    navigator.clipboard.writeText(teks);

    const tulisan = tombol.querySelector('.tulisan-salin');
    const tulisanAwal = tulisan.textContent;
    tulisan.textContent = 'Tersalin';

    setTimeout(function () {
        tulisan.textContent = tulisanAwal;
    }, 1500);
}

// Saat halaman selesai dimuat:
// popup yang punya atribut data-buka-otomatis langsung dibuka
// (misalnya form di popup gagal disimpan, jadi popup-nya dibuka lagi)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('dialog[data-buka-otomatis]').forEach(function (popup) {
        popup.showModal();
    });
});
