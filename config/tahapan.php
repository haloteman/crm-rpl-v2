<?php

// template tahapan progres per layanan (slug => [nama tahap => bobot %]), total tiap layanan harus 100
// proyek menyalin template saat ditugaskan, jadi mengubah file ini tidak mengubah proyek yang sudah berjalan
return [
    'desain-logo' => ['Riset dan konsep' => 20, 'Sketsa alternatif' => 25, 'Digitalisasi logo' => 30, 'Warna dan tipografi' => 15, 'Finalisasi file' => 10],
    'desain-kaos' => ['Konsep dan referensi' => 15, 'Sketsa ilustrasi' => 25, 'Desain digital' => 35, 'Mockup kaos' => 15, 'File siap sablon' => 10],
    'editing-video' => ['Pilah footage dan konsep' => 15, 'Potong dan susun (rough cut)' => 30, 'Transisi, teks, dan efek' => 25, 'Audio dan color grading' => 20, 'Render akhir' => 10],
    'editing-foto' => ['Seleksi foto' => 15, 'Koreksi warna dan cahaya' => 35, 'Retouch' => 35, 'Ekspor hasil akhir' => 15],
    'poster' => ['Konsep dan referensi' => 15, 'Sketsa layout' => 20, 'Desain visual' => 40, 'Revisi dan penyempurnaan' => 15, 'Finalisasi file' => 10],
    'flyer' => ['Konsep dan isi pesan' => 15, 'Sketsa layout' => 25, 'Desain visual' => 35, 'Revisi dan penyempurnaan' => 15, 'Finalisasi file' => 10],
    'banner' => ['Konsep dan referensi' => 10, 'Sketsa layout' => 20, 'Desain visual' => 40, 'Revisi dan penyempurnaan' => 15, 'Finalisasi ukuran cetak' => 15],
    // dipakai layanan baru yang belum punya template sendiri
    'default' => ['Konsep awal' => 20, 'Pengerjaan desain' => 50, 'Revisi dan penyempurnaan' => 20, 'Hasil akhir' => 10],
];
