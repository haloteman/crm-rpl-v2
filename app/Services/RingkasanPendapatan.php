<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use App\Models\ProfitShareParty;
use App\Models\ProjectSettlement;
use App\Models\ProjectSettlementShare;
use Carbon\Carbon;

class RingkasanPendapatan
{
    // kotor = pembayaran valid, pesanan dibatalkan/ditolak tidak dihitung
    // potongan = bagian Desainer, Kepala Staf, dan Admin dari proyek yang bagi hasilnya dihitung pada periode ini
    // bersih = dasar bagi hasil proyek tersebut dikurangi potongan (sama dengan bagian Kas Perusahaan dan Owner)
    public static function periode($dari, $sampai)
    {
        $kotor = PaymentTransaction::where('status', PaymentTransaction::VALID)
            ->whereBetween('paid_at', [$dari, $sampai])
            ->whereRelation('order.status', fn ($query) => $query->whereNotIn('code', ['dibatalkan', 'ditolak']))
            ->sum('amount');

        $awal = Carbon::parse($dari)->startOfDay();
        $akhir = Carbon::parse($sampai)->endOfDay();

        $dasarBagiHasil = ProjectSettlement::whereBetween('calculated_at', [$awal, $akhir])->sum('net_revenue');

        $potongan = ProjectSettlementShare::whereHas('settlement', fn ($query) => $query->whereBetween('calculated_at', [$awal, $akhir]))
            ->whereRelation('party', 'code', '!=', ProfitShareParty::PERUSAHAAN_OWNER)
            ->sum('amount');

        return [
            'kotor' => $kotor,
            'dasar' => $dasarBagiHasil,
            'potongan' => $potongan,
            'bersih' => $dasarBagiHasil - $potongan,
        ];
    }

    public static function bulan($tahun, $bulan)
    {
        $awal = Carbon::create($tahun, $bulan, 1);

        return self::periode($awal->toDateString(), $awal->copy()->endOfMonth()->toDateString());
    }

    public static function tahun($tahun)
    {
        return self::periode($tahun.'-01-01', $tahun.'-12-31');
    }

    // perbandingan kotor dan bersih tiap bulan dalam satu tahun
    public static function perBulan($tahun)
    {
        $hasil = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $hasil[$bulan] = self::bulan($tahun, $bulan);
        }

        return $hasil;
    }
}
