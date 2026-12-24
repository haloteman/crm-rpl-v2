<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;
use App\Models\PromoSend;
use App\Models\PromoTemplate;
use App\Models\Role;
use App\Models\User;
use App\Services\LaporanSegmentasiXlsx;
use App\Services\SegmentasiRfm;
use Illuminate\Http\Request;

class SegmentasiController extends Controller
{
    // Owner dan Admin hanya melihat skor, segmen, dan kategori belanja, nominal tidak dikirim ke halaman
    public function index(Request $request)
    {
        $jumlahPerSegmen = CustomerRfmScore::selectRaw('segment, COUNT(*) as jumlah')->groupBy('segment')->pluck('jumlah', 'segment');

        $pelanggan = $this->pelangganTerfilter($request)->paginate(15)->withQueryString();

        $terakhirDihitung = CustomerRfmScore::max('calculated_at');

        return view('marketing.segmentasi', compact('jumlahPerSegmen', 'pelanggan', 'terakhirDihitung'));
    }

    // kolom monetary (nominal) sengaja tidak diambil
    private function pelangganTerfilter(Request $request)
    {
        return CustomerRfmScore::with('customer')
            ->select('customer_id', 'last_order_at', 'frequency', 'r_score', 'f_score', 'm_score', 'segment', 'calculated_at')
            ->when($request->segmen, fn ($query) => $query->where('segment', $request->segmen))
            ->when($request->cari, fn ($query) => $query->whereRelation('customer', 'name', 'like', '%'.$request->cari.'%'))
            ->orderByDesc('r_score')
            ->orderByDesc('f_score');
    }

    // isi sama dengan tabel di halaman (ikut filter)
    public function ekspor(Request $request)
    {
        $data = $this->pelangganTerfilter($request)->get();
        $filter = array_filter([
            $request->segmen ? 'Segmen: '.(CustomerRfmScore::SEGMEN[$request->segmen] ?? $request->segmen) : null,
            $request->cari ? 'Pencarian: '.$request->cari : null,
        ]);

        $berkas = LaporanSegmentasiXlsx::buat($data, array_values($filter), $request->user()->name);

        return response()->download($berkas, 'segmentasi-rfm-'.now()->format('Ymd').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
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
