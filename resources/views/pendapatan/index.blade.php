@extends('layouts.app')
@section('title', 'Riwayat Pendapatan')
@section('heading', 'Riwayat Pendapatan')

@section('content')
@php
    $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $maks = max(1, collect($perBulan)->max('kotor'), collect($perBulan)->max('bersih'));
    $mode = $periode['mode'];
    $tahun = $periode['tahun'];
    $bulan = $periode['bulan'];
    $dari = $periode['dari'];
    $sampai = $periode['sampai'];
    // filter transaksi yang ikut terbawa saat periode diganti
    $filterAktif = array_filter(request()->only('cari', 'layanan', 'status_pembayaran', 'jenis'), fn ($v) => $v !== null && $v !== '');
    // dibawa form filter transaksi: tahun/bulan terpilih, supaya mengosongkan rentang tanggal kembali ke periode ini
    $bawaPeriode = array_filter(['tahun' => $tahun, 'bulan' => $mode === 'bulan' ? $bulan : null], fn ($v) => $v !== null);
@endphp
<div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
    <div>
        <p class="eyebrow">Keuangan</p>
        <h1 class="page-title mt-1">Riwayat pendapatan.</h1>
        <p class="page-sub max-w-xl">Seluruh pembayaran yang valid. Pendapatan bersih = kotor dikurangi bagian Desainer, Kepala Staf, dan Admin, dihitung dari proyek yang sudah selesai dan lunas.</p>
    </div>

    {{-- pilih periode: tahun dan bulan saja, rentang tanggal ada di filter transaksi di bawah --}}
    <form method="GET" action="{{ route('pendapatan.index') }}" class="card flex flex-wrap items-center gap-2 p-2 pl-4" aria-label="Pilih periode">
        @foreach ($filterAktif as $k => $v) <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endforeach
        <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-600">Periode</span>
        <select name="tahun" class="field w-24 py-2" aria-label="Tahun">
            @foreach (range(now()->year - 3, now()->year + 1) as $t) <option value="{{ $t }}" @selected((int) $tahun === $t)>{{ $t }}</option> @endforeach
        </select>
        <select name="bulan" class="field w-40 py-2" aria-label="Bulan">
            <option value="">Seluruh tahun</option>
            @foreach ($namaBulan as $no => $nama) <option value="{{ $no }}" @selected($mode === 'bulan' && (int) $bulan === $no)>{{ $nama }}</option> @endforeach
        </select>
        <button type="submit" class="btn-dark py-2">Terapkan</button>
    </form>
</div>

<div class="mt-5 grid gap-4 sm:grid-cols-3">
    <div class="card bg-ink p-5 text-white">
        <div class="text-xs font-bold uppercase tracking-wider text-lime">Pendapatan kotor · {{ $periode['label'] }}</div>
        <div class="mt-2 font-display text-3xl font-extrabold text-lime">{{ $rp($ringkasan['kotor']) }}</div>
        <div class="mt-1 text-xs text-slate-300">Seluruh pembayaran valid yang diterima</div>
    </div>
    <div class="card p-5">
        <div class="text-xs font-bold uppercase tracking-wider text-slate-600">Bagian Desainer, Kepala Staf, Admin</div>
        <div class="mt-2 font-display text-3xl font-extrabold">{{ $rp($ringkasan['potongan']) }}</div>
        <div class="mt-1 text-xs text-slate-500">Dari proyek yang bagi hasilnya dihitung pada periode ini</div>
    </div>
    <div class="card bg-lime p-5">
        <div class="text-xs font-bold uppercase tracking-wider">Pendapatan bersih</div>
        <div class="mt-2 font-display text-3xl font-extrabold">{{ $rp($ringkasan['bersih']) }}</div>
        <div class="mt-1 text-xs">Proyek selesai dan lunas: {{ $rp($ringkasan['dasar']) }} − {{ $rp($ringkasan['potongan']) }}</div>
    </div>
</div>

{{-- perbandingan per bulan --}}
<section class="card mt-5 p-5">
    <h2 class="font-display text-xl font-extrabold">Per bulan, {{ $tahun }}</h2>
    <div class="mt-4 overflow-x-auto">
        <div class="grid min-w-[640px] grid-cols-12 items-end gap-2">
            @foreach ($perBulan as $no => $b)
                <a href="{{ route('pendapatan.index', $filterAktif + ['mode' => 'bulan', 'tahun' => $tahun, 'bulan' => $no]) }}" class="group text-center" title="Kotor {{ $rp($b['kotor']) }} · Bersih {{ $rp($b['bersih']) }}">
                    <div class="flex h-32 items-end justify-center gap-1">
                        <div class="w-3.5 rounded-t border-2 border-ink bg-ink" style="height: {{ max(2, round($b['kotor'] * 100 / $maks)) }}%"></div>
                        <div class="w-3.5 rounded-t border-2 border-ink bg-lime" style="height: {{ max(2, round(max($b['bersih'], 0) * 100 / $maks)) }}%"></div>
                    </div>
                    <div class="mt-1 text-[11px] font-bold {{ $mode === 'bulan' && (int) $bulan === $no ? 'rounded bg-lime px-1' : '' }}">{{ mb_substr($namaBulan[$no], 0, 3) }}</div>
                    <div class="text-[10px] text-slate-500">{{ $b['kotor'] > 0 ? number_format($b['kotor'] / 1000000, 1, ',', '.').' jt' : '—' }}</div>
                </a>
            @endforeach
        </div>
    </div>
    <div class="mt-3 flex gap-4 text-xs"><span class="flex items-center gap-1.5"><span class="size-3 rounded-sm border-2 border-ink bg-ink"></span> Kotor</span><span class="flex items-center gap-1.5"><span class="size-3 rounded-sm border-2 border-ink bg-lime"></span> Bersih</span></div>
</section>

{{-- filter transaksi, termasuk rentang tanggal --}}
<form method="GET" action="{{ route('pendapatan.index') }}" class="card mt-5 p-5">
    @foreach ($bawaPeriode as $k => $v) <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endforeach
    <div class="grid items-end gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative sm:col-span-2">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
            <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari kode atau nama customer" class="field pl-10" aria-label="Cari">
        </div>
        <select name="layanan" class="field" aria-label="Layanan">
            <option value="">Semua layanan</option>
            @foreach ($semuaLayanan as $l) <option value="{{ $l->id }}" @selected((string) request('layanan') === (string) $l->id)>{{ $l->name }}</option> @endforeach
        </select>
        <select name="status_pembayaran" class="field" aria-label="Status pembayaran">
            <option value="">Semua status bayar</option>
            <option value="unpaid" @selected(request('status_pembayaran') === 'unpaid')>Belum dibayar</option>
            <option value="dp_received" @selected(request('status_pembayaran') === 'dp_received')>DP diterima</option>
            <option value="paid" @selected(request('status_pembayaran') === 'paid')>Lunas</option>
        </select>
        <select name="jenis" class="field" aria-label="Jenis pembayaran">
            <option value="">DP dan pelunasan</option>
            <option value="dp" @selected(request('jenis') === 'dp')>Hanya DP</option>
            <option value="settlement" @selected(request('jenis') === 'settlement')>Hanya pelunasan</option>
        </select>
        <fieldset class="sm:col-span-2">
            <legend class="mb-1 text-xs font-bold uppercase tracking-[0.1em] text-slate-600">Rentang tanggal <span class="font-medium normal-case tracking-normal text-slate-500">· isi satu tanggal saja untuk satu hari</span></legend>
            <div class="flex items-center gap-2">
                <input type="date" name="dari" value="{{ $mode === 'rentang' ? $dari->toDateString() : '' }}" class="field" aria-label="Dari tanggal">
                <span class="text-xs font-bold text-slate-500" aria-hidden="true">s/d</span>
                <input type="date" name="sampai" value="{{ $mode === 'rentang' ? $sampai->toDateString() : '' }}" class="field" aria-label="Sampai tanggal">
            </div>
        </fieldset>
        <div class="flex gap-2">
            <button type="submit" class="btn-dark flex-1">Terapkan</button>
            <a href="{{ route('pendapatan.index', $bawaPeriode) }}" class="btn-outline">Reset</a>
        </div>
    </div>
</form>

<section class="card mt-5">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-ink px-5 py-4">
        <div>
            <h2 class="font-display text-xl font-extrabold">Rincian transaksi</h2>
            <p class="text-xs text-slate-500">{{ $periode['label'] }}</p>
        </div>
        <a href="{{ route('pendapatan.ekspor', $paramPeriode + $filterAktif) }}" class="btn-outline"><x-icon name="arrow-up-tray" class="size-4" /> Ekspor Excel</a>
    </div>
    <div class="overflow-x-auto">
        <table class="block w-full min-w-[820px] text-left text-sm md:table">
            <thead class="table-head"><tr>
                <th class="px-5 py-3 font-medium">Tanggal</th><th class="px-5 py-3 font-medium">Pesanan</th><th class="px-5 py-3 font-medium">Customer</th><th class="px-5 py-3 font-medium">Layanan</th><th class="px-5 py-3 font-medium">Jenis</th><th class="px-5 py-3 text-right font-medium">Nominal</th><th class="px-5 py-3 font-medium">Metode</th>
            </tr></thead>
            <tbody class="block md:table-row-group">
                @forelse ($transaksi as $t)
                    <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                        <td class="block md:table-cell md:px-5 md:py-3">{{ $t->paid_at->translatedFormat('d M Y') }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">
                            <a href="{{ route('pesanan-masuk.show', $t->order) }}" class="font-mono font-semibold underline-offset-4 hover:underline">{{ $t->order->order_code }}</a>
                            @if ($t->order->project) <a href="{{ route('pendapatan.proyek', $t->order->project) }}" class="ml-2 text-xs font-bold text-violet underline underline-offset-4">Rincian proyek</a> @endif
                        </td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $t->order->contact_name }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $t->order->service->name }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><span class="badge {{ $t->payment_type === 'dp' ? 'badge-tint' : 'badge-green' }}">{{ $t->payment_type === 'dp' ? 'DP' : 'Pelunasan' }}</span></td>
                        <td class="block py-1 font-bold md:table-cell md:px-5 md:py-3 md:text-right">{{ $rp($t->amount) }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $t->method === 'qris' ? 'QRIS' : 'Transfer bank' }}</td>
                    </tr>
                @empty
                    <tr class="block border-t md:table-row"><td colspan="7" class="block px-5 py-10 text-center text-slate-500 md:table-cell">Tidak ada transaksi yang cocok dengan filter ini.</td></tr>
                @endforelse
            </tbody>
            <tfoot class="block md:table-footer-group">
                <tr class="block border-t-2 border-ink bg-lime-tint px-4 py-3 font-bold md:table-row md:p-0">
                    <td colspan="5" class="block md:table-cell md:px-5 md:py-3">Total sesuai filter</td>
                    <td class="block md:table-cell md:px-5 md:py-3 md:text-right">{{ $rp($totalFilter) }}</td>
                    <td class="hidden md:table-cell"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="flex flex-col gap-3 border-t px-5 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
        <span>Menampilkan {{ $transaksi->firstItem() ?? 0 }}–{{ $transaksi->lastItem() ?? 0 }} dari {{ $transaksi->total() }} transaksi</span>
        <div>{{ $transaksi->links() }}</div>
    </div>
</section>
@endsection