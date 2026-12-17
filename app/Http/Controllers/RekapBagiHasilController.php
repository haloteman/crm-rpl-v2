<?php

namespace App\Http\Controllers;

use App\Models\ProfitShareParty;
use App\Models\ProjectSettlementShare;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapBagiHasilController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', now()->year);
        $bulan = $request->input('bulan');

        if ($bulan) {
            $dari = Carbon::create($tahun, $bulan, 1)->startOfDay();
            $sampai = $dari->copy()->endOfMonth();
        } else {
            $dari = Carbon::create($tahun, 1, 1)->startOfDay();
            $sampai = $dari->copy()->endOfYear();
        }

        $bagian = ProjectSettlementShare::with('party', 'recipient', 'settlement.project.order')
            ->whereHas('settlement', fn ($query) => $query->whereBetween('calculated_at', [$dari, $sampai]))
            ->get();

        $perPihak = $bagian->groupBy('party_id')->map(fn ($grup) => [
            'pihak' => $grup->first()->party,
            'total' => $grup->sum('amount'),
        ])->sortBy('pihak.sort_order')->values();

        // bagian setiap Desainer berdasarkan proyek yang dikerjakannya
        $perDesainer = $bagian->where('party.code', ProfitShareParty::DESAINER)->groupBy('recipient_user_id')->map(fn ($grup) => [
            'desainer' => $grup->first()->recipient,
            'jumlah_proyek' => $grup->count(),
            'total' => $grup->sum('amount'),
            'proyek' => $grup,
        ])->values();

        return view('bagi-hasil.rekap', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'perPihak' => $perPihak,
            'perDesainer' => $perDesainer,
        ]);
    }
}
