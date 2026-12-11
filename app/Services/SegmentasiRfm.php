<?php

namespace App\Services;

use App\Models\CustomerRfmScore;
use App\Models\RfmSetting;
use Illuminate\Support\Carbon;

class SegmentasiRfm
{
    // dipanggil tombol Hitung Ulang dan saat Owner mengubah pengaturan
    public static function hitungSemua()
    {
        $pengaturan = RfmSetting::aktif();
        $data = DataRfm::semuaPelanggan(now()->subMonths($pengaturan->evaluation_months)->toDateString());

        // pelanggan yang tidak punya transaksi pada periode evaluasi tidak dihitung
        CustomerRfmScore::whereNotIn('customer_id', $data->pluck('customer_id'))->delete();

        foreach ($data as $baris) {
            self::simpan($baris, $pengaturan);
        }
    }

    // dipanggil setiap ada transaksi baru atau status pembayaran berubah
    public static function hitungPelanggan($customerId)
    {
        $pengaturan = RfmSetting::aktif();
        $baris = DataRfm::untukPelanggan($customerId, now()->subMonths($pengaturan->evaluation_months)->toDateString());

        if (! $baris) {
            CustomerRfmScore::where('customer_id', $customerId)->delete();

            return;
        }

        self::simpan($baris, $pengaturan);
    }

    private static function simpan($baris, $pengaturan)
    {
        $hari = (int) Carbon::parse($baris->recency)->diffInDays(today());

        // recency makin kecil makin bagus, frequency dan monetary makin besar makin bagus
        $r = self::skorRecency($hari, $pengaturan->recency_limits);
        $f = self::skorFrequency($baris->frequency, $pengaturan->frequency_limits);
        $m = self::skorMonetary($baris->monetary, $pengaturan->monetary_limits);

        CustomerRfmScore::updateOrCreate(['customer_id' => $baris->customer_id], [
            'last_order_at' => $baris->recency,
            'frequency' => $baris->frequency,
            'monetary' => $baris->monetary,
            'r_score' => $r,
            'f_score' => $f,
            'm_score' => $m,
            'segment' => self::segmen($r, $f, $m),
            'calculated_at' => now(),
        ]);
    }

    // batas = [skor 5, skor 4, skor 3, skor 2], contoh [30, 60, 120, 240] hari
    public static function skorRecency($hari, $batas)
    {
        foreach ($batas as $i => $nilai) {
            if ($hari <= $nilai) {
                return 5 - $i;
            }
        }

        return 1;
    }

    // batas = jumlah pesanan minimal, contoh [6, 4, 3, 2]
    public static function skorFrequency($jumlah, $batas)
    {
        foreach ($batas as $i => $nilai) {
            if ($jumlah >= $nilai) {
                return 5 - $i;
            }
        }

        return 1;
    }

    // batas = nominal yang harus dilewati, contoh di atas 10 juta = skor 5
    public static function skorMonetary($total, $batas)
    {
        foreach ($batas as $i => $nilai) {
            if ($total > $nilai) {
                return 5 - $i;
            }
        }

        return 1;
    }

    // dicek berurutan, FM = rata-rata skor F dan M
    public static function segmen($r, $f, $m)
    {
        $fm = ($f + $m) / 2;

        if ($r >= 4 && $fm >= 4) {
            return CustomerRfmScore::CHAMPIONS;
        }
        if ($r <= 2 && $m >= 4) {
            return CustomerRfmScore::CANT_LOSE;
        }
        if ($r <= 2 && $f >= 3) {
            return CustomerRfmScore::AT_RISK;
        }
        if ($r >= 3 && $fm >= 3) {
            return CustomerRfmScore::LOYAL;
        }
        if ($r >= 3) {
            return CustomerRfmScore::POTENTIAL;
        }

        return CustomerRfmScore::HIBERNATING;
    }
}
