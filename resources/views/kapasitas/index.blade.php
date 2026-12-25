@extends('layouts.app')
@section('title', 'Kapasitas Mingguan')
@section('heading', 'Kapasitas Mingguan')

@section('content')
@php
    $persen = $mingguIni['kapasitas'] > 0 ? min(100, round($mingguIni['terisi'] * 100 / $mingguIni['kapasitas'])) : 0;
    $statusMinggu = [
        'available' => ['Tersedia', 'badge-green', 'bg-lime'],
        'almost_full' => ['Hampir penuh', 'badge-sun', 'bg-sun'],
        'full' => ['Penuh', 'badge-coral', 'bg-coral'],
    ][$mingguIni['status']];
    $terkini = $riwayat->first();
@endphp
<p class="eyebrow">Pengaturan Owner</p>
<h1 class="page-title mt-1">Kapasitas mingguan.</h1>
<p class="page-sub max-w-xl">Batas jumlah layanan yang bisa dikerjakan tiap minggu. Customer dan Admin diberi peringatan saat tenggat jatuh di minggu yang penuh.</p>

<div class="mt-6 grid items-start gap-5 lg:grid-cols-[1fr_380px]">
    <div class="space-y-5">
        <section class="card p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="eyebrow">Minggu ini</p>
                    <h2 class="font-display text-2xl font-extrabold">{{ $mingguIni['awal_minggu']->translatedFormat('d M') }} – {{ $mingguIni['akhir_minggu']->translatedFormat('d M Y') }}</h2>
                </div>
                <span class="badge {{ $statusMinggu[1] }} px-3 py-1 text-xs">{{ $statusMinggu[0] }}</span>
            </div>

            <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                <div class="rounded-xl border-2 border-ink bg-ink p-3 text-white"><div class="text-xs text-slate-300">Kapasitas</div><div class="font-display text-3xl font-extrabold">{{ $mingguIni['kapasitas'] }}</div></div>
                <div class="rounded-xl border-2 border-ink bg-white p-3"><div class="text-xs text-slate-500">Terisi</div><div class="font-display text-3xl font-extrabold">{{ $mingguIni['terisi'] }}</div></div>
                <div class="rounded-xl border-2 border-ink {{ $statusMinggu[2] }} p-3"><div class="text-xs">Sisa</div><div class="font-display text-3xl font-extrabold">{{ $mingguIni['sisa'] }}</div></div>
            </div>

            <div class="mt-5 h-4 overflow-hidden rounded-full border-2 border-ink bg-white"><div class="h-full {{ $statusMinggu[2] }}" style="width: {{ $persen }}%"></div></div>
            <p class="mt-2 text-xs text-slate-600">{{ $persen }}% terisi. Layanan terisi = pesanan dengan tenggat di minggu ini, kecuali yang dibatalkan atau ditolak.</p>
        </section>

        <section class="card">
            <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Riwayat pengaturan</h2></div>
            <table class="block w-full text-left text-sm md:table">
                <thead class="table-head"><tr>
                    <th class="px-5 py-3 font-medium">Berlaku mulai</th><th class="px-5 py-3 font-medium">Kapasitas</th><th class="px-5 py-3 font-medium">Batas peringatan</th><th class="px-5 py-3 font-medium">Catatan</th>
                </tr></thead>
                <tbody class="block md:table-row-group">
                    @forelse ($riwayat as $r)
                        <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                            <td class="block font-semibold md:table-cell md:px-5 md:py-3">{{ $r->effective_from->translatedFormat('d M Y') }} @if ($loop->first) <span class="badge badge-green ml-1">Terbaru</span> @endif</td>
                            <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $r->capacity_per_week }} layanan/minggu</td>
                            <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $r->warning_threshold_percent }}%</td>
                            <td class="block py-1 text-slate-600 md:table-cell md:px-5 md:py-3">{{ $r->note ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr class="block border-t md:table-row"><td colspan="4" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada pengaturan kapasitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <section class="card p-5 sm:p-6">
        <h2 class="font-display text-xl font-extrabold">Ubah kapasitas</h2>
        <p class="mt-1 text-sm text-slate-600">Setiap simpan menjadi pengaturan baru mulai tanggal berlaku. Tanggal yang sama hanya memperbarui.</p>
        <form method="POST" action="{{ route('kapasitas.simpan') }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="capacity_per_week" class="label">Kapasitas per minggu (layanan)</label>
                <input id="capacity_per_week" name="capacity_per_week" type="number" min="1" max="1000" value="{{ old('capacity_per_week', $terkini?->capacity_per_week ?? $mingguIni['kapasitas']) }}" class="field mt-1.5 @error('capacity_per_week') border-lost @enderror">
                @error('capacity_per_week') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="warning_threshold_percent" class="label">Batas peringatan (%)</label>
                <input id="warning_threshold_percent" name="warning_threshold_percent" type="number" min="1" max="100" value="{{ old('warning_threshold_percent', $terkini?->warning_threshold_percent ?? 80) }}" class="field mt-1.5 @error('warning_threshold_percent') border-lost @enderror">
                <p class="mt-1 text-xs text-slate-500">Status berubah menjadi Hampir penuh saat terisi mencapai persen ini.</p>
                @error('warning_threshold_percent') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="effective_from" class="label">Berlaku mulai</label>
                <input id="effective_from" name="effective_from" type="date" value="{{ old('effective_from', now()->toDateString()) }}" class="field mt-1.5 @error('effective_from') border-lost @enderror">
                @error('effective_from') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="note" class="label">Catatan <span class="tag ml-1">Opsional</span></label>
                <input id="note" name="note" type="text" maxlength="255" value="{{ old('note') }}" placeholder="Contoh: Tambah desainer baru" class="field mt-1.5 @error('note') border-lost @enderror">
                @error('note') <p class="err">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="btn-primary w-full">Simpan kapasitas</button>
        </form>
    </section>
</div>
@endsection