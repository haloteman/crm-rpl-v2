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

// Peringatan kapasitas saat memilih tenggat.
// daftarMinggu berisi minggu-minggu beserta status kapasitasnya (dikirim dari halaman).
function cekKapasitas(inputTanggal, daftarMinggu) {
    const peringatan = document.getElementById('peringatan-kapasitas');
    const tanggal = inputTanggal.value;

    // cari minggu yang berisi tanggal yang dipilih
    const minggu = daftarMinggu.find(function (m) {
        return tanggal >= m.awal && tanggal <= m.akhir;
    });

    if (minggu && minggu.status !== 'available') {
        document.getElementById('minggu-label').textContent = minggu.label;
        document.getElementById('minggu-status').textContent = minggu.status === 'full' ? 'sudah penuh' : 'hampir penuh';
        peringatan.classList.remove('sembunyi');
    } else {
        peringatan.classList.add('sembunyi');
    }
}

// Skema bagi hasil: jumlahkan semua persen, tampilkan totalnya.
// Kalau totalnya bukan 100, tulisan total jadi merah.
function hitungTotalPersen() {
    let total = 0;

    document.querySelectorAll('.input-persen').forEach(function (input) {
        total = total + Number(input.value);
    });

    const tulisanTotal = document.getElementById('total-persen');
    tulisanTotal.querySelector('span').textContent = total;

    if (total == 100) {
        tulisanTotal.classList.remove('teks-merah');
    } else {
        tulisanTotal.classList.add('teks-merah');
    }
}

// Pilih tahap pengerjaan: isi kolom "stage" dengan tulisan tombol yang diklik,
// lalu tandai tombol itu sebagai yang aktif
function pilihTahap(tombol) {
    document.getElementById('stage').value = tombol.textContent;

    tombol.parentElement.querySelectorAll('button').forEach(function (lain) {
        lain.classList.remove('aktif');
    });
    tombol.classList.add('aktif');
}

// Rating bintang: bintang 1 sampai bintang yang diklik diberi warna kuning
function warnaiBintang(radio) {
    const semuaBintang = radio.closest('.pilih-bintang').querySelectorAll('label');

    semuaBintang.forEach(function (label, urutan) {
        if (urutan < radio.value) {
            label.classList.add('nyala');
        } else {
            label.classList.remove('nyala');
        }
    });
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

    // kalau form dimuat ulang dengan tenggat yang sudah terisi, cek kapasitasnya lagi
    const inputTenggat = document.getElementById('expected_deadline');
    if (inputTenggat && inputTenggat.value && typeof daftarMinggu !== 'undefined') {
        cekKapasitas(inputTenggat, daftarMinggu);
    }
});
