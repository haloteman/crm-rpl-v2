<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;
use App\Models\PromoSend;
use App\Models\PromoTemplate;
use App\Services\RingkasanMarketing;

// Owner hanya melihat, tidak ada tombol kirim di halaman ini
class PantauMarketingController extends Controller
{
    public function index()
    {
        $ringkasan = RingkasanMarketing::data();

        $bernilaiTinggi = CustomerRfmScore::with('customer')->orderByDesc('monetary')->take(10)->get();

        $templates = PromoTemplate::with('creator')->withCount([
            'sends as terkirim_count' => fn ($q) => $q->where('status', 'terkirim'),
            'sends as antre_count' => fn ($q) => $q->where('status', 'antre'),
            'sends as gagal_count' => fn ($q) => $q->where('status', 'gagal'),
        ])->latest()->get();

        $riwayatPromo = PromoSend::with('customer', 'template', 'sender')->latest('id')->paginate(15);

        return view('marketing.pantau', compact('ringkasan', 'bernilaiTinggi', 'templates', 'riwayatPromo'));
    }
}
