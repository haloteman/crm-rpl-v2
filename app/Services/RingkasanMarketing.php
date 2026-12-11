<?php

namespace App\Services;

use App\Models\CustomerRfmScore;
use App\Models\PromoSend;
use App\Models\PromoTemplate;

// ringkasan marketing untuk halaman pantau Owner, nanti juga dipakai Dashboard (Modul 5)
class RingkasanMarketing
{
    public static function data()
    {
        return [
            'jumlah_per_segmen' => CustomerRfmScore::selectRaw('segment, COUNT(*) as jumlah')->groupBy('segment')->pluck('jumlah', 'segment'),
            'total_pelanggan' => CustomerRfmScore::count(),
            'jumlah_template' => PromoTemplate::count(),
            'promo_bulan_ini' => PromoSend::whereBetween('sent_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
        ];
    }
}
