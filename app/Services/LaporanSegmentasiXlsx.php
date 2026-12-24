<?php

namespace App\Services;

// menyusun file Excel "Segmentasi RFM": kop, keterangan, lalu tabel pelanggan
class LaporanSegmentasiXlsx
{
    // $data: koleksi CustomerRfmScore (tanpa nominal belanja); $filter: daftar teks filter aktif
    // mengembalikan path file sementara, hapus setelah dikirim
    public static function buat($data, array $filter, string $pencetak): string
    {
        $x = new XlsxWriter('Segmentasi RFM');
        $akhirKolom = 9; // A..I
        $gelap = '111827';

        $sKop = $x->gaya(['tebal' => true, 'ukuran' => 11, 'warna' => '6B7280']);
        $sJudul = $x->gaya(['tebal' => true, 'ukuran' => 18, 'warna' => $gelap]);
        $sInfo = $x->gaya(['ukuran' => 10, 'warna' => '374151']);
        $sHead = $x->gaya(['tebal' => true, 'warna' => 'FFFFFF', 'isi' => $gelap, 'rata' => 'center', 'garis' => 'semua', 'warnaGaris' => $gelap, 'bungkus' => true]);
        $sTengah = $x->gaya(['garis' => 'semua', 'rata' => 'center']);
        $sTeks = $x->gaya(['garis' => 'semua', 'rata' => 'left', 'indent' => 1]);
        $sTgl = $x->gaya(['garis' => 'semua', 'rata' => 'center', 'format' => 'dd/mm/yyyy']);

        foreach ([6, 28, 18, 16, 16, 6, 6, 6, 22] as $i => $lebar) {
            $x->lebarKolom($i + 1, $lebar);
        }

        $kop = [
            ['PT MEDIA CREATIVE', $sKop, 18],
            ['SEGMENTASI PELANGGAN (RFM)', $sJudul, 28],
            ['Filter: '.($filter ? implode('  |  ', $filter) : 'Semua pelanggan'), $sInfo, 16],
            ['Dicetak: '.now('Asia/Jakarta')->format('d/m/Y H:i').' WIB, oleh '.$pencetak, $sInfo, 16],
        ];

        $b = 1;
        foreach ($kop as [$teks, $gaya, $tinggi]) {
            $x->isi($b, 1, $teks, $gaya);
            $x->gabung($b, 1, $akhirKolom, $gaya);
            $x->tinggiBaris($b++, $tinggi);
        }
        $b++;

        $barisHead = $b;
        foreach (['No', 'Pelanggan', 'Pesanan terakhir', 'Jumlah pesanan', 'Nilai belanja', 'R', 'F', 'M', 'Segmen'] as $i => $judul) {
            $x->isi($b, $i + 1, $judul, $sHead);
        }
        $x->tinggiBaris($b++, 22);

        $no = 1;
        foreach ($data as $s) {
            $x->isi($b, 1, $no++, $sTengah);
            $x->isi($b, 2, $s->customer->name, $sTeks);
            $x->tanggal($b, 3, $s->last_order_at, $sTgl);
            $x->isi($b, 4, (int) $s->frequency, $sTengah);
            $x->isi($b, 5, $s->kategoriBelanja(), $sTengah);
            $x->isi($b, 6, (int) $s->r_score, $sTengah);
            $x->isi($b, 7, (int) $s->f_score, $sTengah);
            $x->isi($b, 8, (int) $s->m_score, $sTengah);
            $x->isi($b, 9, $s->namaSegmen(), $sTeks);
            $b++;
        }

        if ($no === 1) {
            $x->isi($b, 1, 'Tidak ada pelanggan pada filter ini.', $sTengah);
            $x->gabung($b, 1, $akhirKolom, $sTengah);
        } else {
            $x->saringan($barisHead, 1, $akhirKolom, $b - 1);
        }
        $x->judulCetak($barisHead);

        $path = tempnam(sys_get_temp_dir(), 'rfm');
        $x->simpan($path);

        return $path;
    }
}