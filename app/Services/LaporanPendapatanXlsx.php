<?php

namespace App\Services;

use App\Models\PaymentTransaction;

// menyusun file Excel "Laporan Riwayat Pendapatan": kop, periode, ringkasan, lalu tabel rincian dengan total
class LaporanPendapatanXlsx
{
    // $periode: ['label', 'dari', 'sampai']; $ringkasan: hasil RingkasanPendapatan::periode
    // $filter: daftar teks filter aktif; $transaksi: koleksi PaymentTransaction urut tanggal naik
    // mengembalikan path file sementara, hapus setelah dikirim
    public static function buat(array $periode, array $ringkasan, $transaksi, array $filter, string $pencetak): string
    {
        $x = new XlsxWriter('Riwayat Pendapatan');
        $akhirKolom = 8; // A..H

        $abu = '6B7280';
        $gelap = '111827';
        $lime = 'D9F55C';
        $limeMuda = 'F1FAC8';

        $sKop = $x->gaya(['tebal' => true, 'ukuran' => 11, 'warna' => $abu]);
        $sJudul = $x->gaya(['tebal' => true, 'ukuran' => 18, 'warna' => $gelap]);
        $sInfo = $x->gaya(['ukuran' => 10, 'warna' => '374151']);
        $sInfoTebal = $x->gaya(['ukuran' => 10, 'tebal' => true, 'warna' => $gelap]);
        $sCatatan = $x->gaya(['ukuran' => 9, 'miring' => true, 'warna' => $abu]);
        $sBagian = $x->gaya(['tebal' => true, 'ukuran' => 10, 'warna' => 'FFFFFF', 'isi' => $gelap, 'indent' => 1, 'rata' => 'left']);
        $sLabel = $x->gaya(['ukuran' => 10, 'garis' => 'bawah', 'indent' => 1, 'rata' => 'left']);
        $sRp = $x->gaya(['ukuran' => 10, 'garis' => 'bawah', 'rata' => 'right', 'format' => '"Rp" #,##0']);
        $sLabelBersih = $x->gaya(['tebal' => true, 'isi' => $lime, 'indent' => 1, 'rata' => 'left', 'garis' => 'bawah']);
        $sRpBersih = $x->gaya(['tebal' => true, 'isi' => $lime, 'rata' => 'right', 'garis' => 'bawah', 'format' => '"Rp" #,##0']);
        $sHead = $x->gaya(['tebal' => true, 'warna' => 'FFFFFF', 'isi' => $gelap, 'rata' => 'center', 'garis' => 'semua', 'warnaGaris' => $gelap, 'bungkus' => true]);
        $sNo = $x->gaya(['garis' => 'semua', 'rata' => 'center']);
        $sTgl = $x->gaya(['garis' => 'semua', 'rata' => 'center', 'format' => 'dd/mm/yyyy']);
        $sTeks = $x->gaya(['garis' => 'semua', 'rata' => 'left', 'indent' => 1]);
        $sTengah = $x->gaya(['garis' => 'semua', 'rata' => 'center']);
        $sAngka = $x->gaya(['garis' => 'semua', 'rata' => 'right', 'format' => '#,##0']);
        $sKosong = $x->gaya(['garis' => 'semua', 'rata' => 'center', 'miring' => true, 'warna' => $abu]);
        $sTotalLabel = $x->gaya(['tebal' => true, 'isi' => $limeMuda, 'garis' => 'semua', 'rata' => 'right', 'warnaGaris' => $gelap]);
        $sTotalAngka = $x->gaya(['tebal' => true, 'isi' => $limeMuda, 'garis' => 'semua', 'rata' => 'right', 'format' => '#,##0', 'warnaGaris' => $gelap]);

        foreach ([6, 13, 16, 28, 26, 13, 16, 18] as $i => $lebar) {
            $x->lebarKolom($i + 1, $lebar);
        }

        // kop dan identitas laporan
        $b = 1;
        $x->isi($b, 1, 'PT MEDIA CREATIVE', $sKop);
        $x->gabung($b, 1, $akhirKolom, $sKop);
        $x->tinggiBaris($b++, 18);
        $x->isi($b, 1, 'LAPORAN RIWAYAT PENDAPATAN', $sJudul);
        $x->gabung($b, 1, $akhirKolom, $sJudul);
        $x->tinggiBaris($b++, 28);

        $info = [
            ['Periode', $periode['label']],
            ['Filter', $filter ? implode('  |  ', $filter) : 'Semua transaksi'],
            ['Dicetak', now('Asia/Jakarta')->format('d/m/Y H:i').' WIB, oleh '.$pencetak],
        ];
        foreach ($info as [$nama, $isi]) {
            $x->isi($b, 1, $nama, $sInfoTebal);
            $x->gabung($b, 1, 2, $sInfoTebal);
            $x->isi($b, 3, ': '.$isi, $sInfo);
            $x->gabung($b, 3, $akhirKolom, $sInfo);
            $b++;
        }
        $b++; // baris kosong

        // ringkasan periode
        $x->isi($b, 1, 'RINGKASAN PERIODE', $sBagian);
        $x->gabung($b, 1, 4, $sBagian);
        $x->tinggiBaris($b++, 20);

        $ringkas = [
            ['Pendapatan kotor', $ringkasan['kotor'], false],
            ['Bagian Desainer, Kepala Staf, dan Admin', $ringkasan['potongan'], false],
            ['Pendapatan bersih', $ringkasan['bersih'], true],
        ];
        foreach ($ringkas as [$label, $nilai, $tebal]) {
            $x->isi($b, 1, $label, $tebal ? $sLabelBersih : $sLabel);
            $x->gabung($b, 1, 3, $tebal ? $sLabelBersih : $sLabel);
            $x->isi($b, 4, (float) $nilai, $tebal ? $sRpBersih : $sRp);
            $x->tinggiBaris($b++, 20);
        }
        $x->isi($b, 1, 'Ringkasan mencakup seluruh transaksi pada periode. Pendapatan bersih dihitung dari proyek yang selesai dan lunas pada periode ini.', $sCatatan);
        $x->gabung($b, 1, $akhirKolom, $sCatatan);
        $b += 2;

        // rincian transaksi
        $x->isi($b, 1, 'RINCIAN TRANSAKSI', $sBagian);
        $x->gabung($b, 1, $akhirKolom, $sBagian);
        $x->tinggiBaris($b++, 20);

        $barisHead = $b;
        foreach (['No', 'Tanggal', 'Kode Pesanan', 'Pelanggan', 'Layanan', 'Jenis', 'Metode', 'Nominal (Rp)'] as $i => $judul) {
            $x->isi($b, $i + 1, $judul, $sHead);
        }
        $x->tinggiBaris($b++, 22);

        $awalData = $b;
        $no = 1;
        $jumlah = 0;
        foreach ($transaksi as $t) {
            $x->isi($b, 1, $no++, $sNo);
            $x->tanggal($b, 2, $t->paid_at, $sTgl);
            $x->isi($b, 3, $t->order->order_code, $sTeks);
            $x->isi($b, 4, $t->order->contact_name, $sTeks);
            $x->isi($b, 5, $t->order->service->name, $sTeks);
            $x->isi($b, 6, $t->payment_type === PaymentTransaction::DP ? 'DP' : 'Pelunasan', $sTengah);
            $x->isi($b, 7, $t->method === 'qris' ? 'QRIS' : 'Transfer bank', $sTengah);
            $x->isi($b, 8, (int) $t->amount, $sAngka);
            $jumlah += (int) $t->amount;
            $b++;
        }

        if ($no === 1) {
            $x->isi($b, 1, 'Tidak ada transaksi pada periode dan filter ini.', $sKosong);
            $x->gabung($b, 1, $akhirKolom, $sKosong);
            $x->tinggiBaris($b++, 24);
        }
        $akhirData = $b - 1;

        // total memakai rumus SUM supaya ikut berubah kalau angka diedit
        $x->isi($b, 1, 'TOTAL', $sTotalLabel);
        $x->gabung($b, 1, 7, $sTotalLabel);
        if ($no > 1) {
            $x->rumus($b, 8, 'SUM(H'.$awalData.':H'.$akhirData.')', $jumlah, $sTotalAngka);
        } else {
            $x->isi($b, 8, 0, $sTotalAngka);
        }
        $x->tinggiBaris($b++, 22);

        $x->isi($b, 1, 'Jumlah transaksi: '.($no - 1), $sCatatan);
        $x->gabung($b, 1, $akhirKolom, $sCatatan);

        if ($no > 1) {
            $x->saringan($barisHead, 1, $akhirKolom, $akhirData);
        }
        $x->judulCetak($barisHead);

        $path = tempnam(sys_get_temp_dir(), 'lap');
        $x->simpan($path);

        return $path;
    }
}
