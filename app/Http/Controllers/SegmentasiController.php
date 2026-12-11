<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;
use App\Models\PromoSend;
use App\Models\PromoTemplate;
use App\Models\Role;
use App\Models\User;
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
            ->when($request->cari, fn ($query) => $query->whereRelation('customer', 'name', 'like', '%'.$request->cari.'%'))
            ->orderByDesc('r_score')
            ->orderByDesc('f_score')
            ->paginate(15)
            ->withQueryString();

        $terakhirDihitung = CustomerRfmScore::max('calculated_at');

        return view('marketing.segmentasi', compact('jumlahPerSegmen', 'pelanggan', 'terakhirDihitung'));
    }

    public function show(Request $request, User $pelanggan)
    {
        abort_unless($pelanggan->hasRole(Role::CUSTOMER), 404);

        $skor = CustomerRfmScore::select('customer_id', 'last_order_at', 'frequency', 'r_score', 'f_score', 'm_score', 'segment', 'calculated_at')->find($pelanggan->id);

        $riwayatPromo = PromoSend::with('template', 'sender')
            ->where('customer_id', $pelanggan->id)
            ->when($request->template, fn ($query) => $query->where('template_id', $request->template))
            ->when($request->dari, fn ($query) => $query->whereDate('sent_at', '>=', $request->dari))
            ->when($request->sampai, fn ($query) => $query->whereDate('sent_at', '<=', $request->sampai))
            ->latest('sent_at')
            ->get();

        // template yang sudah dihapus tetap bisa dipilih di filter riwayat
        $templates = PromoTemplate::withTrashed()->orderBy('title')->get();

        return view('marketing.detail-rfm', compact('pelanggan', 'skor', 'riwayatPromo', 'templates'));
    }

    public function hitungUlang()
    {
        SegmentasiRfm::hitungSemua();

        return back()->with('status', 'Hitung ulang selesai, '.CustomerRfmScore::count().' pelanggan dihitung');
    }
}
