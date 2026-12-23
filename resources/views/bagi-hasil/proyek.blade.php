@extends('layouts.app')
@section('title', 'Bagi Hasil '.$project->order->order_code)
@section('heading', 'Rekap Bagi Hasil')

@section('content')
@php
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $total = $project->order->totalDibayar();
    $item = $skema->items->first(fn ($i) => $i->party->code === 'designer');
    $pool = floor($total * ($item?->percent ?? 0) / 100);
    $tepat = $project->completed_at && $project->completed_at->copy()->startOfDay()->lte($project->deadline);
@endphp
<a href="{{ route('rekap.index') }}" class="text-xs font-bold text-violet underline underline-offset-4">Kembali ke rekap</a>
<p class="eyebrow mt-3">Bagi Hasil Proyek</p>
<h1 class="page-title mt-1">{{ $project->order->title }}</h1>
<p class="page-sub">{{ $project->order->order_code }} · {{ $project->order->service->name }} · {{ $tepat ? 'Selesai tepat waktu' : 'Selesai terlambat' }} · Rating customer: {{ $project->rating?->rating ?? 'belum ada' }}</p>

<div class="mt-5 max-w-3xl">
    <x-laporan-kontribusi :kontributor="$kontributor" />
</div>

<form method="POST" action="{{ route('bagi-hasil.simpan', $project) }}" class="card mt-5 max-w-3xl p-5"
      x-data="{ porsi: @js($kontributor->mapWithKeys(fn ($k) => [$k['user']->id => (int) old('porsi.'.$k['user']->id, $k['saran'])])) }">
    @csrf
    <p class="text-sm">Dibayar customer <strong>{{ $rp($total) }}</strong>. Jatah desainer {{ (float) ($item?->percent ?? 0) }}% = <strong>{{ $rp($pool) }}</strong>, dibagi menurut porsi di bawah. Saran porsi dihitung dari progres yang diisi tiap orang.</p>

    <div class="mt-4 space-y-3">
        @foreach ($kontributor as $k)
            <div class="flex flex-wrap items-center gap-3 rounded-xl border-2 border-ink p-3">
                <div class="min-w-0 flex-1">
                    <div class="font-bold">{{ $k['user']->name }}</div>
                    <div class="text-xs text-slate-500">{{ $k['jumlah_update'] }} pembaruan · {{ (float) $k['poin'] }} poin progres · saran {{ $k['saran'] }}%</div>
                </div>
                <input type="number" min="0" max="100" required name="porsi[{{ $k['user']->id }}]" x-model.number="porsi[{{ $k['user']->id }}]" class="field w-20 text-center font-bold" aria-label="Porsi {{ $k['user']->name }}">
                <span class="font-bold">%</span>
                <span class="w-28 text-right text-sm font-bold" x-text="'Rp' + Math.floor({{ $pool }} * (porsi[{{ $k['user']->id }}] || 0) / 100).toLocaleString('id-ID')"></span>
            </div>
        @endforeach
    </div>
    <p class="mt-3 text-sm font-bold">Total porsi: <span x-text="Object.values(porsi).reduce((a, b) => a + (Number(b) || 0), 0)"></span>% (harus 100%)</p>
    @error('porsi') <p class="err">{{ $message }}</p> @enderror
    @error('porsi.*') <p class="err">{{ $message }}</p> @enderror

    <ul class="mt-4 text-sm text-slate-600">
        @foreach ($skema->items as $i)
            @if ($i->party->code !== 'designer') <li>{{ $i->party->label }}: {{ (float) $i->percent }}% = {{ $rp(floor($total * $i->percent / 100)) }}</li> @endif
        @endforeach
    </ul>
    <p class="mt-2 text-xs text-slate-500">Setelah disimpan, pembagian ini terkunci.</p>
    <button type="submit" class="btn-dark mt-4">Simpan bagi hasil</button>
</form>
@endsection
