<?php

namespace App\Http\Controllers;

use App\Models\ProfitShareParty;
use App\Models\ProjectSettlementShare;
use App\Models\Role;
use App\Models\User;
use App\Services\PembagianHasil;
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

        // gaji per orang dari semua perannya, beserta kinerja sebagai desainer
        $bagian->load('settlement.project.rating');

        // bagian Owner disimpan tanpa nama penerima; dipasangkan ke akun Owner hanya untuk tampilan rekap
        if ($owner = User::role(Role::OWNER)->first()) {
            $bagian->filter(fn ($b) => ! $b->recipient_user_id && $b->party->code === ProfitShareParty::PERUSAHAAN_OWNER)
                ->each(fn ($b) => $b->setAttribute('recipient_user_id', $owner->id)->setRelation('recipient', $owner));
        }

        $perStaf = $bagian->whereNotNull('recipient_user_id')->groupBy('recipient_user_id')->map(function ($grup) {
            $desain = $grup->where('party.code', ProfitShareParty::DESAINER);
            $proyek = $desain->map(fn ($b) => $b->settlement->project);

            return [
                'orang' => $grup->first()->recipient,
                'peran' => $grup->groupBy('party.label')->map->sum('amount'),
                'jumlah_proyek' => $desain->count(),
                'kontribusi' => $desain->avg('contribution_percent'),
                'rating' => $proyek->map(fn ($p) => $p->rating?->rating)->filter()->avg(),
                'tepat' => $proyek->filter(fn ($p) => $p->completed_at && $p->completed_at->copy()->startOfDay()->lte($p->deadline))->count(),
                'total' => $grup->sum('amount'),
            ];
        })->sortByDesc('total')->values();

        return view('bagi-hasil.rekap', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'perPihak' => $perPihak,
            'perStaf' => $perStaf,
            'menunggu' => PembagianHasil::menunggu()->with('order.service', 'members')->orderBy('completed_at')->get(),
        ]);
    }
}