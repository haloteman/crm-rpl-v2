<?php

namespace App\Services;

use App\Models\ChatParticipant;
use App\Models\CustomerRfmScore;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Project;
use App\Models\ProjectRating;
use App\Models\PromoSend;
use App\Models\PromoTemplate;
use App\Models\Role;
use App\Models\StatusDefinition;
use App\Models\User;

// data ringkasan tiap Dashboard; satu fungsi per role supaya tiap kueri mudah dicari
class DataDashboard
{
    const AKTIF = ['dikerjakan', 'revisi'];

    public static function owner()
    {
        $bulanIni = RingkasanPendapatan::bulan(now()->year, now()->month);
        $bulanLalu = RingkasanPendapatan::bulan(now()->subMonthNoOverflow()->year, now()->subMonthNoOverflow()->month);

        $tren = collect(range(5, 0))->map(function ($mundur) {
            $bulan = now()->startOfMonth()->subMonths($mundur);

            return ['bulan' => $bulan, 'bersih' => RingkasanPendapatan::bulan($bulan->year, $bulan->month)['bersih']];
        });

        // top customer berdasarkan total pembayaran valid, pesanan batal dan tolak tidak dihitung
        $total = PaymentTransaction::where('status', PaymentTransaction::VALID)
            ->whereRelation('order.status', fn ($q) => $q->whereNotIn('code', ['dibatalkan', 'ditolak']))
            ->selectRaw('customer_id, SUM(amount) as total, COUNT(DISTINCT order_id) as pesanan')
            ->groupBy('customer_id')->orderByDesc('total')->take(5)->get();

        $nama = User::withTrashed()->whereIn('id', $total->pluck('customer_id'))->get()->keyBy('id');
        $segmen = CustomerRfmScore::whereIn('customer_id', $total->pluck('customer_id'))->pluck('segment', 'customer_id');

        $topCustomer = $total->map(fn ($t) => [
            'nama' => $nama[$t->customer_id]->name ?? '-',
            'total' => $t->total,
            'pesanan' => $t->pesanan,
            'segmen' => CustomerRfmScore::SEGMEN[$segmen[$t->customer_id] ?? ''] ?? null,
        ]);

        return [
            'bersih' => $bulanIni['bersih'],
            'bersihLalu' => $bulanLalu['bersih'],
            'menungguBagiHasil' => PembagianHasil::menunggu()->count(),
            'tren' => $tren,
            'topCustomer' => $topCustomer,
            'pesananBaru' => self::pesananBaru(),
            'proyek' => self::ringkasanProyek(Project::query()),
            'tenggat' => self::tenggatTerdekat(Project::query()),
            'kapasitas' => collect(KapasitasMingguan::beberapaMinggu(4)),
            'aktivitas' => self::aktivitas(),
            'alur' => self::alurPesanan(),
            'layanan' => self::layananTerlaris(),
            'ulasan' => self::ulasan(ProjectRating::query()),
            'pesananBulanIni' => Order::where('created_at', '>=', now()->startOfMonth())->count(),
            'menungguDp' => Order::whereRelation('status', 'code', 'menunggu_dp')->count(),
        ];
    }

    public static function superAdmin()
    {
        $urutan = [Role::OWNER, Role::SUPER_ADMIN, Role::ADMIN, Role::KEPALA_STAF_DESAINER, Role::DESAINER, Role::CUSTOMER];
        $perRole = collect($urutan)->mapWithKeys(fn ($r) => [$r => User::role($r)->count()]);

        return [
            'total' => User::count(),
            'aktif' => User::where('is_active', true)->count(),
            'nonaktif' => User::where('is_active', false)->count(),
            'perRole' => $perRole,
            'baruBulanIni' => User::where('created_at', '>=', now()->startOfMonth())->count(),
            'baruPerRole' => collect($urutan)->mapWithKeys(fn ($r) => [$r => User::role($r)->where('created_at', '>=', now()->startOfMonth())->count()])->filter(),
            'akunTerbaru' => User::with('roles')->latest()->take(8)->get(),
            'akunNonaktif' => User::with('roles')->where('is_active', false)->latest('updated_at')->take(5)->get(),
            // akun internal yang belum pernah dipakai masuk
            'belumMasuk' => User::with('roles', 'internalProfile')->where('user_type', '!=', 'customer')->whereNull('last_login_at')->latest()->take(5)->get(),
            'pertumbuhan' => collect(range(5, 0))->map(function ($mundur) {
                $bulan = now()->startOfMonth()->subMonths($mundur);

                return ['bulan' => $bulan, 'jumlah' => User::whereBetween('created_at', [$bulan, $bulan->copy()->endOfMonth()])->count()];
            }),
        ];
    }

    public static function admin()
    {
        $perSegmen = CustomerRfmScore::selectRaw('segment, COUNT(*) as jumlah')->groupBy('segment')->pluck('jumlah', 'segment');

        $akanKirim = PromoTemplate::whereNotNull('segment')->whereNotNull('scheduled_at')->whereNull('dispatched_at')
            ->where('scheduled_at', '>=', now())->orderBy('scheduled_at')->take(5)->get()
            ->each(fn ($t) => $t->penerima = $perSegmen[$t->segment] ?? 0);

        return [
            'pelanggan' => User::role(Role::CUSTOMER)->count(),
            'pelangganBaru' => User::role(Role::CUSTOMER)->where('created_at', '>=', now()->startOfMonth())->count(),
            'perSegmen' => $perSegmen,
            'totalSegmen' => $perSegmen->sum(),
            'dihitungPada' => CustomerRfmScore::max('calculated_at'),
            'akanKirim' => $akanKirim,
            // jadwal sudah lewat tapi belum diantrekan: penjadwal (schedule:work) kemungkinan tidak berjalan
            'terlewat' => PromoTemplate::whereNotNull('segment')->whereNotNull('scheduled_at')->whereNull('dispatched_at')->where('scheduled_at', '<', now())->count(),
            'antre' => PromoSend::where('status', 'antre')->count(),
            'gagal' => PromoSend::where('status', 'gagal')->count(),
            'terkirimBulanIni' => PromoSend::where('status', 'terkirim')->where('sent_at', '>=', now()->startOfMonth())->count(),
            'pesananBaru' => self::pesananBaru(),
            'alur' => self::alurPesanan(),
            'pelangganTerbaru' => User::role(Role::CUSTOMER)->with('customerProfile')->latest()->take(5)->get(),
            'riwayatKirim' => PromoSend::with('customer', 'template', 'sender')->latest('id')->take(5)->get(),
        ];
    }

    public static function kepalaStaf()
    {
        $semua = Project::query();

        return [
            'pesananMasuk' => self::pesananBaru(),
            'penugasan' => [
                'jumlah' => Project::whereRelation('status', 'code', 'menunggu_penugasan')->count(),
                'daftar' => Project::with('order.service', 'status', 'members')->whereRelation('status', 'code', 'menunggu_penugasan')->orderBy('deadline')->take(4)->get(),
            ],
            'milikSaya' => Project::dikerjakanOleh(auth()->id())->whereRelation('status', fn ($q) => $q->whereIn('code', self::AKTIF))->count(),
            // beban kerja tiap orang, yang paling longgar di bawah
            'tim' => User::daftarDesainer()->sortByDesc('proyek_aktif')->values(),
            'kapasitas' => collect(KapasitasMingguan::beberapaMinggu(4)),
        ] + self::untukProyek($semua);
    }

    public static function desainer()
    {
        $milik = Project::dikerjakanOleh(auth()->id());

        return [
            'selesaiTerbaru' => (clone $milik)->whereRelation('status', 'code', 'selesai')->with('order.service', 'members', 'status', 'rating')->latest('completed_at')->take(5)->get(),
            'ulasan' => self::ulasan(ProjectRating::whereHas('project', fn ($q) => $q->dikerjakanOleh(auth()->id()))),
            'chatBelumDibaca' => ChatParticipant::with('chat')->where('user_id', auth()->id())->whereNull('left_at')->get()
                ->sum(fn ($peserta) => $peserta->jumlahBelumDibaca()),
        ] + self::untukProyek($milik);
    }

    private static function ulasan($query)
    {
        return [
            'rata' => (float) (clone $query)->avg('rating'),
            'jumlah' => (clone $query)->count(),
            'daftar' => (clone $query)->with('customer')->latest('id')->take(3)->get(),
        ];
    }

    // jumlah pesanan di tiap tahap, tanpa yang dibatalkan atau ditolak
    private static function alurPesanan()
    {
        $jumlah = Order::selectRaw('status_id, COUNT(*) as jumlah')->groupBy('status_id')->pluck('jumlah', 'status_id');

        return StatusDefinition::where('scope', 'order')->whereNotIn('code', ['dibatalkan', 'ditolak'])->orderBy('sort_order')->get()
            ->map(fn ($s) => [
                'label' => $s->label,
                'jumlah' => (int) ($jumlah[$s->id] ?? 0),
                'href' => route('pesanan-masuk.index', ['status' => $s->code]),
            ]);
    }

    private static function layananTerlaris()
    {
        return Order::with('service')
            ->whereRelation('status', fn ($q) => $q->whereNotIn('code', ['dibatalkan', 'ditolak']))
            ->selectRaw('service_id, COUNT(*) as jumlah')
            ->groupBy('service_id')->orderByDesc('jumlah')->take(5)->get();
    }

    // kartu proyek yang sama untuk Kepala Staf (semua proyek) dan Desainer (proyek sendiri)
    private static function untukProyek($query)
    {
        $aktif = (clone $query)->whereRelation('status', fn ($q) => $q->whereIn('code', self::AKTIF));

        return [
            'ringkasan' => self::ringkasanProyek($query),
            'mendekati' => (clone $aktif)->where('deadline', '<=', now()->addDays(3)->toDateString())->with('order.service', 'members', 'status')->orderBy('deadline')->take(6)->get(),
            'revisi' => (clone $query)->whereRelation('status', 'code', 'revisi')->with('order.service', 'members', 'status')->orderBy('deadline')->take(6)->get(),
            'daftarAktif' => (clone $aktif)->with('order.service', 'members', 'status')->orderBy('deadline')->take(6)->get(),
        ];
    }

    private static function ringkasanProyek($query)
    {
        $status = fn ($kode) => (clone $query)->whereRelation('status', fn ($q) => $q->whereIn('code', (array) $kode));

        return [
            'aktif' => $status(self::AKTIF)->count(),
            'revisi' => $status('revisi')->count(),
            'selesaiBulanIni' => $status('selesai')->whereBetween('completed_at', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'selesaiTotal' => $status('selesai')->count(),
            'terlambat' => $status(self::AKTIF)->where('deadline', '<', now()->toDateString())->count(),
            'mendekati' => $status(self::AKTIF)->whereBetween('deadline', [now()->toDateString(), now()->addDays(3)->toDateString()])->count(),
        ];
    }

    private static function tenggatTerdekat($query)
    {
        return $query->whereRelation('status', fn ($q) => $q->whereIn('code', self::AKTIF))
            ->with('order.service', 'members', 'status')->orderBy('deadline')->take(5)->get();
    }

    private static function pesananBaru()
    {
        $query = Order::whereRelation('status', 'code', 'menunggu_konsultasi');

        return [
            'jumlah' => (clone $query)->count(),
            'daftar' => (clone $query)->with('customer', 'service')->latest()->take(4)->get(),
        ];
    }

    // kabar terbaru bisnis: pesanan masuk, pembayaran diterima, proyek selesai
    private static function aktivitas()
    {
        $pesanan = Order::with('service')->latest()->take(6)->get()->map(fn ($o) => [
            'waktu' => $o->created_at, 'ikon' => 'penawaran', 'warna' => 'bg-sun',
            'judul' => 'Pesanan baru '.$o->order_code, 'detail' => $o->service->name.' · '.$o->contact_name,
            'url' => route('pesanan-masuk.show', $o),
        ]);

        $bayar = PaymentTransaction::with('order')->where('status', PaymentTransaction::VALID)->latest()->take(6)->get()->map(fn ($p) => [
            'waktu' => $p->created_at, 'ikon' => 'pembayaran', 'warna' => 'bg-lime',
            'judul' => 'Pembayaran diterima', 'detail' => $p->order->order_code.' · Rp'.number_format($p->amount, 0, ',', '.'),
            'url' => route('pesanan-masuk.show', $p->order),
        ]);

        $selesai = Project::with('order')->whereNotNull('completed_at')->latest('completed_at')->take(6)->get()->map(fn ($p) => [
            'waktu' => $p->completed_at, 'ikon' => 'check-circle', 'warna' => 'bg-violet text-white',
            'judul' => 'Proyek selesai', 'detail' => $p->order->order_code.' · '.$p->order->title,
            'url' => route('pemantauan.show', $p),
        ]);

        return $pesanan->concat($bayar)->concat($selesai)->sortByDesc('waktu')->take(8)->values();
    }
}