@extends('layouts.app')
@section('title', 'Skema Bagi Hasil')
@section('heading', 'Skema Bagi Hasil')

@section('content')
@php
    $persenAwal = fn ($p) => old('persen.'.$p->id, $skemaAktif?->items->firstWhere('party_id', $p->id)?->percent);
    $angka = fn ($x) => rtrim(rtrim(number_format((float) $x, 2, ',', '.'), '0'), ',');
    $awalan = $pihak->mapWithKeys(fn ($p) => [$p->id => (float) ($persenAwal($p) ?? 0)]);
@endphp
<p class="eyebrow">Keuangan</p>
<h1 class="page-title mt-1">Skema bagi hasil.</h1>
<p class="page-sub max-w-xl">Pembagian pendapatan bersih ke setiap pihak. Setiap perubahan disimpan sebagai versi baru, proyek yang sudah dihitung tidak berubah.</p>

<div class="mt-6 grid items-start gap-5 lg:grid-cols-[1fr_400px]">
    <div class="space-y-5">
        <section class="card p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="eyebrow">Skema aktif</p>
                    <h2 class="font-display text-2xl font-extrabold">{{ $skemaAktif?->label ?? 'Belum ada skema' }}</h2>
                </div>
                @if ($skemaAktif) <span class="badge badge-green">Berlaku sejak {{ $skemaAktif->effective_from->translatedFormat('d M Y') }}</span> @endif
            </div>
            @if ($skemaAktif)
                <ul class="mt-5 space-y-3">
                    @foreach ($skemaAktif->items as $item)
                        <li>
                            <div class="flex items-center justify-between text-sm"><span class="font-bold">{{ $item->party->label }}</span><span class="font-display text-xl font-extrabold">{{ $angka($item->percent) }}%</span></div>
                            <div class="mt-1 h-3 overflow-hidden rounded-full border-2 border-ink bg-white"><div class="h-full bg-violet" style="width: {{ min(100, (float) $item->percent) }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card">
            <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Riwayat skema</h2></div>
            <div class="divide-y divide-line">
                @forelse ($riwayat as $skema)
                    <div class="p-5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold">{{ $skema->label }}</span>
                            @if ($skema->is_active) <span class="badge badge-green">Aktif</span> @else <span class="badge badge-gray">Nonaktif</span> @endif
                            <span class="text-xs text-slate-500">mulai {{ $skema->effective_from->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($skema->items as $item) <span class="tag">{{ $item->party->label }} {{ $angka($item->percent) }}%</span> @endforeach
                        </div>
                    </div>
                @empty
                    <p class="p-8 text-center text-sm text-slate-500">Belum ada riwayat skema.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="card p-5 sm:p-6" x-data="{ nilai: @js($awalan), get total() { return Object.values(this.nilai).reduce((a, b) => a + (parseFloat(b) || 0), 0); } }">
        <h2 class="font-display text-xl font-extrabold">Buat skema baru</h2>
        <form method="POST" action="{{ route('skema.simpan') }}" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="label" class="label">Nama skema</label>
                <input id="label" name="label" type="text" maxlength="100" value="{{ old('label') }}" placeholder="Contoh: Skema 2027" class="field mt-1.5 @error('label') border-lost @enderror">
                @error('label') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="effective_from" class="label">Berlaku mulai</label>
                <input id="effective_from" name="effective_from" type="date" value="{{ old('effective_from', now()->toDateString()) }}" class="field mt-1.5 @error('effective_from') border-lost @enderror">
                @error('effective_from') <p class="err">{{ $message }}</p> @enderror
            </div>

            <fieldset>
                <legend class="label">Persentase tiap pihak</legend>
                <div class="mt-2 space-y-2">
                    @foreach ($pihak as $p)
                        <div class="flex items-center gap-3">
                            <label for="persen-{{ $p->id }}" class="flex-1 text-sm font-semibold">{{ $p->label }}</label>
                            <input id="persen-{{ $p->id }}" name="persen[{{ $p->id }}]" type="number" min="0" max="100" step="0.01" x-model="nilai[{{ $p->id }}]" class="field w-28 text-right">
                            <span class="font-bold">%</span>
                        </div>
                        @error('persen.'.$p->id) <p class="err">{{ $message }}</p> @enderror
                    @endforeach
                </div>
                <div class="mt-3 flex items-center justify-between rounded-xl border-2 border-ink px-4 py-2.5 text-sm font-bold" :class="Math.abs(total - 100) < 0.005 ? 'bg-lime' : 'bg-lost-tint'">
                    <span>Total</span><span><span x-text="(Math.round(total * 100) / 100).toString().replace('.', ',')"></span>% <span class="font-normal">(harus 100%)</span></span>
                </div>
                @error('persen') <p class="err">{{ $message }}</p> @enderror
            </fieldset>

            <button type="submit" class="btn-primary w-full">Simpan skema baru</button>
        </form>
    </section>
</div>
@endsection
