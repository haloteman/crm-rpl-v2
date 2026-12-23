<?php

namespace App\Http\Controllers;

use App\Models\PaymentTransaction;
use App\Models\ProfitShareParty;
use App\Models\Project;
use App\Models\Service;
use App\Services\LaporanPendapatanXlsx;
use App\Services\PembagianHasil;
use App\Services\RingkasanPendapatan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    private const BULAN = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public function index(Request $request)
    {
        $periode = $this->periode($request);
        $query = $this->transaksiTerfilter($request, $periode);

        return view('pendapatan.index', [
            'ringkasan' => RingkasanPendapatan::periode($periode['dari']->toDateString(), $periode['sampai']->toDateString()),
            'perBulan' => RingkasanPendapatan::perBulan($periode['tahun']),
            'periode' => $periode,
            'paramPeriode' => $this->parameterPeriode($periode),
            'transaksi' => (clone $query)->paginate(10)->withQueryString(),
            'totalFilter' => (clone $query)->sum('amount'),
            'semuaLayanan' => Service::orderBy('sort_order')->get(),
        ]);
    }

    // satu periode untuk seluruh halaman (ringkasan, grafik, tabel, ekspor):
    // mode tahun = satu tahun, bulan = satu bulan, rentang = dari tanggal sampai tanggal (sama = satu hari)
    private function periode(Request $request): array
    {
        $mode = $request->input('mode');

        // tautan lama tanpa mode: tebak dari parameter yang ada
        if (! in_array($mode, ['tahun', 'bulan', 'rentang'], true)) {
            $mode = $request->filled('dari') || $request->filled('sampai') ? 'rentang' : ($request->filled('bulan') ? 'bulan' : 'tahun');
        }

        $tahun = (int) $request->input('tahun', now()->year);
        $tahun = $tahun >= 2000 && $tahun <= 2100 ? $tahun : now()->year;
        $bulan = (int) $request->input('bulan');
        $bulan = $bulan >= 1 && $bulan <= 12 ? $bulan : now()->month;

        if ($mode === 'rentang') {
            $dari = $this->tanggal($request->input('dari'));
            $sampai = $this->tanggal($request->input('sampai'));

            if ($dari || $sampai) {
                $dari ??= $sampai;
                $sampai ??= $dari;

                if ($dari->gt($sampai)) {
                    [$dari, $sampai] = [$sampai, $dari];
                }

                return [
                    'mode' => 'rentang',
                    'tahun' => $dari->year,
                    'bulan' => null,
                    'dari' => $dari,
                    'sampai' => $sampai,
                    'label' => $dari->equalTo($sampai) ? $this->tanggalPanjang($dari) : $this->tanggalPanjang($dari).' – '.$this->tanggalPanjang($sampai),
                ];
            }

            $mode = 'tahun'; // rentang kosong, kembali ke tahun
        }

        if ($mode === 'bulan') {
            $awal = Carbon::create($tahun, $bulan, 1)->startOfDay();

            return [
                'mode' => 'bulan',
                'tahun' => $tahun,
                'bulan' => $bulan,
                'dari' => $awal,
                'sampai' => $awal->copy()->endOfMonth()->startOfDay(),
                'label' => self::BULAN[$bulan].' '.$tahun,
            ];
        }

        return [
            'mode' => 'tahun',
            'tahun' => $tahun,
            'bulan' => null,
            'dari' => Carbon::create($tahun, 1, 1)->startOfDay(),
            'sampai' => Carbon::create($tahun, 12, 31)->startOfDay(),
            'label' => 'Tahun '.$tahun,
        ];
    }

    private function tanggal($nilai): ?Carbon
    {
        if (! is_string($nilai) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('!Y-m-d', $nilai);
        } catch (\Throwable) {
            return null;
        }
    }

    private function tanggalPanjang(Carbon $tanggal): string
    {
        return $tanggal->day.' '.self::BULAN[$tanggal->month].' '.$tanggal->year;
    }

    // parameter url yang menjelaskan periode terpilih, dipakai ulang oleh form, tautan reset, dan ekspor
    private function parameterPeriode(array $periode): array
    {
        return match ($periode['mode']) {
            'rentang' => ['mode' => 'rentang', 'dari' => $periode['dari']->toDateString(), 'sampai' => $periode['sampai']->toDateString()],
            'bulan' => ['mode' => 'bulan', 'tahun' => $periode['tahun'], 'bulan' => $periode['bulan']],
            default => ['mode' => 'tahun', 'tahun' => $periode['tahun']],
        };
    }

    // transaksi valid pada periode terpilih dan sesuai filter, dipakai tabel dan ekspor
    private function transaksiTerfilter(Request $request, array $periode)
    {
        $query = PaymentTransaction::with('order.service', 'order.customer')
            ->where('status', PaymentTransaction::VALID)
            ->whereBetween('paid_at', [$periode['dari']->toDateString(), $periode['sampai']->toDateString()])
            ->latest('paid_at')
            ->latest('id');

        if ($request->filled('cari')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->where('order_code', 'like', '%'.$request->cari.'%')
                    ->orWhere('contact_name', 'like', '%'.$request->cari.'%');
            });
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

    // teks filter aktif untuk kepala laporan
    private function teksFilter(Request $request): array
    {
        $teks = [];

        if ($request->filled('cari')) {
            $teks[] = 'Pencarian: '.$request->cari;
        }

        if ($request->filled('layanan')) {
            $teks[] = 'Layanan: '.(Service::find($request->layanan)?->name ?? '-');
        }

        if ($request->filled('status_pembayaran')) {
            $teks[] = 'Status bayar: '.(['unpaid' => 'Belum dibayar', 'dp_received' => 'DP diterima', 'paid' => 'Lunas'][$request->status_pembayaran] ?? $request->status_pembayaran);
        }

        if ($request->filled('jenis')) {
            $teks[] = 'Jenis: '.($request->jenis === PaymentTransaction::DP ? 'Hanya DP' : 'Hanya pelunasan');
        }

        return $teks;
    }

    public function ekspor(Request $request)
    {
        $periode = $this->periode($request);

        // laporan diurutkan dari tanggal terlama supaya terbaca seperti buku kas
        $transaksi = $this->transaksiTerfilter($request, $periode)->reorder()->orderBy('paid_at')->orderBy('id')->get();
        $ringkasan = RingkasanPendapatan::periode($periode['dari']->toDateString(), $periode['sampai']->toDateString());

        $berkas = LaporanPendapatanXlsx::buat($periode, $ringkasan, $transaksi, $this->teksFilter($request), $request->user()->name);

        $nama = 'laporan-pendapatan-'.$periode['dari']->format('Ymd').($periode['mode'] === 'tahun' || $periode['mode'] === 'bulan' ? '' : '-'.$periode['sampai']->format('Ymd')).'.xlsx';

        return response()->download($berkas, $nama, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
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
            'kontributor' => PembagianHasil::kontributor($project),
            'pendapatanKotor' => $project->order->totalDibayar(),
            'potongan' => $potongan,
            'pendapatanBersih' => $pendapatanBersih,
        ]);
    }
}
