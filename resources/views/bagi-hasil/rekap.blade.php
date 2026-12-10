@extends('layouts.app')
@section('title', 'Rekap Bagi Hasil')
@section('heading', 'Rekap Bagi Hasil')

@section('content')
@php
    $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $periode = $bulan ? $namaBulan[(int) $bulan].' '.$tahun : 'Tahun '.$tahun;
    $totalSemua = $perPihak->sum('total');
@endphp
<p class="eyebrow">Keuangan</p>
<h1 class="page-title mt-1">Rekap bagi hasil.</h1>
<p class="page-sub max-w-xl">Total yang diterima setiap pihak dari proyek yang dihitung pada periode terpilih.</p>

<form method="GET" action="{{ route('rekap.index') }}" class="mt-5 flex flex-wrap items-end gap-3">
    <div>
        <label for="tahun" class="label">Tahun</label>
        <select id="tahun" name="tahun" class="field mt-1 w-32">
            @foreach (range(now()->year - 3, now()->year + 1) as $t) <option value="{{ $t }}" @selected((int) $tahun === $t)>{{ $t }}</option> @endforeach
        </select>
    </div>
    <div>
        <label for="bulan" class="label">Bulan</label>
        <select id="bulan" name="bulan" class="field mt-1 w-44">
            <option value="">Seluruh tahun</option>
            @foreach ($namaBulan as $no => $nama) <option value="{{ $no }}" @selected((int) $bulan === $no)>{{ $nama }}</option> @endforeach
        </select>
    </div>
    <button type="submit" class="btn-outline">Terapkan</button>
</form>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_380px]">
    <div class="space-y-5">
        <section class="card">
            <div class="flex items-baseline justify-between gap-3 border-b border-line p-5">
                <h2 class="font-display text-xl font-extrabold">Per pihak · {{ $periode }}</h2>
                <span class="text-sm font-bold">{{ $rp($totalSemua) }}</span>
            </div>
            <table class="block w-full text-left text-sm md:table">
                <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Pihak</th><th class="px-5 py-3 text-right font-medium">Total diterima</th></tr></thead>
                <tbody class="block md:table-row-group">
                    @forelse ($perPihak as $baris)
                        <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                            <td class="block font-semibold md:table-cell md:px-5 md:py-3">{{ $baris['pihak']->label }}</td>
                            <td class="block py-1 font-bold md:table-cell md:px-5 md:py-3 md:text-right">{{ $rp($baris['total']) }}</td>
                        </tr>
                    @empty
                        <tr class="block border-t md:table-row"><td colspan="2" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada pembagian hasil pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="card">
            <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Per desainer</h2></div>
            <table class="block w-full text-left text-sm md:table">
                <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Desainer</th><th class="px-5 py-3 font-medium">Jumlah proyek</th><th class="px-5 py-3 text-right font-medium">Total bagian</th></tr></thead>
                <tbody class="block md:table-row-group">
                    @forelse ($perDesainer as $baris)
                        <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                            <td class="block font-semibold md:table-cell md:px-5 md:py-3">{{ $baris['desainer']?->name ?? '—' }}</td>
                            <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $baris['jumlah_proyek'] }} proyek</td>
                            <td class="block py-1 font-bold md:table-cell md:px-5 md:py-3 md:text-right">{{ $rp($baris['total']) }}</td>
                        </tr>
                    @empty
                        <tr class="block border-t md:table-row"><td colspan="3" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada bagian desainer pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <section class="card bg-lime p-5 sm:p-6">
        <h2 class="font-display text-xl font-extrabold">Kas operasional</h2>
        <p class="mt-1 text-sm">Sebagian bagian perusahaan/Owner disisihkan sebagai kas operasional.</p>
        <dl class="mt-4 space-y-2 rounded-xl border-2 border-ink bg-white p-4 text-sm">
            <div class="flex justify-between"><dt class="text-slate-600">Persentase kas</dt><dd class="font-bold">{{ $persenKas !== null ? rtrim(rtrim(number_format((float) $persenKas, 2, ',', '.'), '0'), ',').'%' : 'Belum diatur' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-600">Kas operasional</dt><dd class="font-bold">{{ $rp($kasOperasional) }}</dd></div>
            <div class="flex justify-between border-t border-line pt-2"><dt class="text-slate-600">Sisa untuk Owner</dt><dd class="font-display text-lg font-extrabold">{{ $rp($sisaOwner) }}</dd></div>
        </dl>

        @can('revenue.manage')
        <form method="POST" action="{{ route('rekap.kas') }}" class="mt-4">
            @csrf
            <label for="operating_cash_percent" class="label">Persentase kas operasional (%)</label>
            <div class="mt-1.5 flex gap-2">
                <input id="operating_cash_percent" name="operating_cash_percent" type="number" min="0" max="100" step="0.01" value="{{ old('operating_cash_percent', $persenKas) }}" class="field @error('operating_cash_percent') border-lost @enderror">
                <button type="submit" class="btn-dark">Simpan</button>
            </div>
            @error('operating_cash_percent') <p class="err">{{ $message }}</p> @enderror
        </form>
        @endcan
    </section>
</div>
@endsection