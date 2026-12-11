<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;
use App\Services\SegmentasiRfm;
use Illuminate\Http\Request;

class SegmentasiController extends Controller
{
    // Owner dan Admin hanya melihat skor, segmen, dan kategori belanja, nominal tidak dikirim ke halaman
    public function index(Request $request)
    {
        $jumlahPerSegmen = CustomerRfmScore::selectRaw('segment, COUNT(*) as jumlah')->groupBy('segment')->pluck('jumlah', 'segment');

        $pelanggan = CustomerRfmScore::with('customer')
            ->select('customer_id', 'last_order_at', 'frequency', 'r_score', 'f_score', 'm_score', 'segment', 'calculated_at')
            ->when($request->segmen, fn ($query) => $query->where('segment', $request->segmen))
            ->orderByDesc('r_score')
            ->orderByDesc('f_score')
            ->paginate(15)
            ->withQueryString();

        $terakhirDihitung = CustomerRfmScore::max('calculated_at');

        return view('marketing.segmentasi', compact('jumlahPerSegmen', 'pelanggan', 'terakhirDihitung'));
    }

    public function hitungUlang()
    {
        SegmentasiRfm::hitungSemua();

        return back()->with('status', 'Hitung ulang selesai, '.CustomerRfmScore::count().' pelanggan dihitung');
    }
}
