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
    // yang belum dibagi Owner: proyek Selesai dan lunas, atau batal setelah ada uang masuk
    public static function menunggu()
    {
        return Project::where(fn ($q) => $q
            ->where(fn ($selesai) => $selesai->whereRelation('status', 'code', 'selesai')->whereRelation('order', 'payment_status', Order::LUNAS))
            ->orWhere(fn ($batal) => $batal->whereRelation('status', 'code', 'dibatalkan')
                ->whereHas('order.payments', fn ($p) => $p->where('status', PaymentTransaction::VALID))))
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

        $pembaruan = $project->progressUpdates()->with('attachments')->get()->groupBy('updated_by');
        $poin = $pembaruan->map->sum('points');
        $anggota = $project->members()->pluck('users.id')->all();
        $orang = User::withTrashed()->whereIn('id', $ids)->orderBy('name')->get();
        $saran = Kontribusi::saranPorsi($orang->mapWithKeys(fn ($u) => [$u->id => (float) $poin->get($u->id, 0)])->all());
        $totalPoin = $orang->sum(fn ($u) => $poin->get($u->id, 0));

        // diurutkan dari yang paling banyak menyumbang progres
        return $orang->map(function ($u) use ($project, $pembaruan, $poin, $saran, $totalPoin, $anggota) {
            $log = $pembaruan->get($u->id, collect());
            // tanda Revisi bukan pekerjaan desain, tidak dihitung sebagai keaktifan
            $kerja = $log->where('stage', '!=', 'Ditandai Revisi');

            return [
                'user' => $u,
                'peran' => $u->id == $project->designer_id ? 'Penanggung jawab' : (in_array($u->id, $anggota) ? 'Anggota tim' : 'Sudah keluar tim'),
                'poin' => $poin->get($u->id, 0),
                'andil' => $totalPoin > 0 ? round($poin->get($u->id, 0) / $totalPoin * 100) : 0,
                'jumlah_update' => $kerja->count(),
                'hari_aktif' => $kerja->map(fn ($p) => $p->created_at->toDateString())->unique()->count(),
                'bukti' => $kerja->sum(fn ($p) => $p->attachments->count()),
                'terakhir' => $kerja->max('created_at'),
                'tahap' => Kontribusi::perTahap($kerja->pluck('changes')),
                'log' => $log,
                'saran' => $saran[$u->id] ?? 0,
            ];
        })->sortByDesc(fn ($k) => [(float) $k['poin'], $k['jumlah_update']])->values();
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
        $tanggal = collect([$project->completed_at, $project->order->closure?->closed_at, $lunas ? \Carbon\Carbon::parse($lunas) : null])->filter()->max() ?? now();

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
