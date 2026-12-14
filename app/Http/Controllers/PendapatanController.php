<?php

namespace App\Http\Controllers;

use App\Models\PaymentTransaction;
use App\Models\ProfitShareParty;
use App\Models\Project;
use App\Models\Service;
use App\Services\EksporCsv;
use App\Services\RingkasanPendapatan;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->transaksiTerfilter($request);

        // ringkasan per bulan, atau per tahun kalau bulan tidak dipilih
        $tahun = $request->input('tahun', now()->year);
        $bulan = $request->input('bulan');

        return view('pendapatan.index', [
            'ringkasan' => $bulan ? RingkasanPendapatan::bulan($tahun, $bulan) : RingkasanPendapatan::tahun($tahun),
            'perBulan' => RingkasanPendapatan::perBulan($tahun),
            'tahun' => $tahun,
            'bulan' => $bulan,
            'transaksi' => (clone $query)->paginate(10)->withQueryString(),
            'totalFilter' => (clone $query)->sum('amount'),
            'semuaLayanan' => Service::orderBy('sort_order')->get(),
        ]);
    }

    // transaksi valid sesuai filter di halaman, dipakai tabel dan ekspor
    private function transaksiTerfilter(Request $request)
    {
        $query = PaymentTransaction::with('order.service', 'order.customer')
            ->where('status', PaymentTransaction::VALID)
            ->latest('paid_at')
            ->latest('id');

        if ($request->filled('cari')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->where('order_code', 'like', '%'.$request->cari.'%')
                    ->orWhere('contact_name', 'like', '%'.$request->cari.'%');
            });
        }

        if ($request->filled('dari')) {
            $query->where('paid_at', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->where('paid_at', '<=', $request->sampai);
        }

        if ($request->filled('layanan')) {
            $query->whereRelation('order', 'service_id', $request->layanan);
        }

        if ($request->filled('status_pembayaran')) {
            $query->whereRelation('order', 'payment_status', $request->status_pembayaran);
        }

        if ($request->filled('jenis')) {
            $query->where('payment_type', $request->jenis);
        }

        return $query;
    }

    public function ekspor(Request $request)
    {
        $baris = $this->transaksiTerfilter($request)->get()->map(fn ($t) => [
            $t->paid_at->format('d/m/Y'),
            $t->order->order_code,
            $t->order->contact_name,
            $t->order->service->name,
            $t->payment_type === PaymentTransaction::DP ? 'DP' : 'Pelunasan',
            $t->method === 'qris' ? 'QRIS' : 'Transfer bank',
            (int) $t->amount,
        ]);

        return EksporCsv::unduh('riwayat-pendapatan-'.now()->format('Ymd').'.csv',
            ['Tanggal', 'Kode pesanan', 'Pelanggan', 'Layanan', 'Jenis', 'Metode', 'Nominal (Rp)'], $baris);
    }

    public function proyek(Project $project)
    {
        $project->load('order.service', 'order.customer', 'order.pricing', 'order.payments', 'designer', 'settlement.shares.party', 'settlement.shares.recipient');

        // potongan dan bersih baru ada setelah bagi hasil dihitung (proyek selesai dan lunas)
        $potongan = null;
        $pendapatanBersih = null;

        if ($project->settlement) {
            $potongan = $project->settlement->shares
                ->filter(fn ($bagian) => $bagian->party->code != ProfitShareParty::PERUSAHAAN_OWNER)
                ->sum('amount');
            $pendapatanBersih = $project->settlement->net_revenue - $potongan;
        }

        return view('pendapatan.proyek', [
            'project' => $project,
            'pendapatanKotor' => $project->order->totalDibayar(),
            'potongan' => $potongan,
            'pendapatanBersih' => $pendapatanBersih,
        ]);
    }
}
