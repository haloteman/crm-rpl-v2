<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\ProfitShareParty;
use App\Models\ProfitShareScheme;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PembagianHasil
{
    // proyek Selesai dan lunas yang belum dibagi Owner
    public static function menunggu()
    {
        return Project::whereRelation('status', 'code', 'selesai')
            ->whereRelation('order', 'payment_status', Order::LUNAS)
            ->doesntHave('settlement');
    }

    public static function bisaDibagi(Project $project)
    {
        return self::menunggu()->whereKey($project->id)->exists();
    }

    // orang yang berhak atas bagian Desainer: tim sekarang dan yang pernah mengisi progres
    public static function kontributor(Project $project)
    {
        $ids = $project->members()->pluck('users.id')
            ->merge($project->progressUpdates()->where('points', '>', 0)->pluck('updated_by'))
            ->push($project->designer_id)
            ->filter()->unique();

        $poin = $project->progressUpdates()->get()->groupBy('updated_by')->map->sum('points');
        $orang = User::withTrashed()->whereIn('id', $ids)->orderBy('name')->get();
        $total = $orang->sum(fn ($u) => $poin->get($u->id, 0));

        // saran porsi mengikuti poin progres, dibagi rata kalau belum ada poin
        $saran = $orang->map(fn ($u) => [
            'user' => $u,
            'poin' => $poin->get($u->id, 0),
            'jumlah_update' => $project->progressUpdates()->where('updated_by', $u->id)->count(),
            'saran' => (int) floor($total > 0 ? $poin->get($u->id, 0) / $total * 100 : 100 / $orang->count()),
        ])->values()->all();

        if ($saran) {
            $saran[0]['saran'] += 100 - array_sum(array_column($saran, 'saran'));
        }

        return collect($saran);
    }

    // dihitung sekali, persentase disalin supaya tidak ikut berubah. $porsi = [user_id => persen kontribusi]
    public static function hitung(Project $project, array $porsi)
    {
        $skema = ProfitShareScheme::aktif();
        $bersih = $project->order->totalDibayar();
        $bagian = [];

        foreach ($skema->items as $item) {
            // dibulatkan ke bawah ke rupiah
            $jatah = floor($bersih * $item->percent / 100);
            $baris = fn ($userId, $persen, $nominal, $kontribusi = null) => [
                'party_id' => $item->party_id,
                'recipient_user_id' => $userId,
                'percent' => $persen,
                'amount' => $nominal,
                'contribution_percent' => $kontribusi,
            ];

            if ($item->party->code == ProfitShareParty::DESAINER) {
                foreach ($porsi as $userId => $persen) {
                    $bagian[] = $baris($userId, round($item->percent * $persen / 100, 2), floor($jatah * $persen / 100), $persen);
                }
            } elseif ($item->party->code == ProfitShareParty::KEPALA_STAF) {
                $bagian[] = $baris(User::role(Role::KEPALA_STAF_DESAINER)->first()?->id, $item->percent, $jatah);
            } elseif ($item->party->code == ProfitShareParty::ADMIN && ($admin = User::role(Role::ADMIN)->get())->isNotEmpty()) {
                foreach ($admin as $a) {
                    $bagian[] = $baris($a->id, round($item->percent / $admin->count(), 2), floor($jatah / $admin->count()));
                }
            } else {
                $bagian[] = $baris(null, $item->percent, $jatah);
            }
        }

        // selisih pembulatan masuk ke bagian Owner
        $selisih = $bersih - array_sum(array_column($bagian, 'amount'));
        $ownerId = $skema->items->first(fn ($i) => $i->party->code == ProfitShareParty::PERUSAHAAN_OWNER)->party_id;

        foreach ($bagian as $i => $b) {
            if ($b['party_id'] == $ownerId) {
                $bagian[$i]['amount'] += $selisih;
            }
        }

        // masuk ke bulan saat proyek selesai dan lunas, bukan bulan saat Owner mengisi
        $lunas = $project->order->payments()->where('status', PaymentTransaction::VALID)->max('paid_at');
        $tanggal = collect([$project->completed_at, $lunas ? \Carbon\Carbon::parse($lunas) : null])->filter()->max() ?? now();

        DB::transaction(function () use ($project, $skema, $bersih, $selisih, $tanggal, $bagian) {
            $settlement = $project->settlement()->create([
                'scheme_id' => $skema->id,
                'gross_revenue' => $bersih,
                'direct_cost_total' => 0,
                'net_revenue' => $bersih,
                'rounding_diff' => $selisih,
                'calculated_at' => $tanggal,
            ]);

            foreach ($bagian as $b) {
                $settlement->shares()->create($b);
            }
        });
    }
}
