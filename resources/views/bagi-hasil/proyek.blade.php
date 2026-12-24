@extends('layouts.app')
@section('title', 'Bagi Hasil '.$project->order->order_code)
@section('heading', 'Rekap Bagi Hasil')

@section('content')
@php
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $total = $project->order->totalDibayar();
    $item = $skema->items->first(fn ($i) => $i->party->code === 'designer');
    $pool = floor($total * ($item?->percent ?? 0) / 100);
    $batal = $project->status->code === 'dibatalkan';
    $tepat = $project->completed_at && $project->completed_at->copy()->startOfDay()->lte($project->deadline);
    $warna = ['bg-violet', 'bg-lime', 'bg-sun', 'bg-coral', 'bg-sky-300', 'bg-pink-300'];
@endphp
<a href="{{ route('rekap.index') }}" class="text-xs font-bold text-violet underline underline-offset-4">Kembali ke rekap</a>

<div class="mt-3 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="page-title">{{ $project->order->title }}</h1>
        <p class="page-sub">{{ $project->order->order_code }}, {{ $project->order->service->name }} untuk {{ $project->order->contact_name }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <span class="badge {{ $batal || ! $tepat ? 'badge-coral' : 'badge-green' }} px-3! py-1! text-xs!">{{ $batal ? 'Dibatalkan, pembayaran hangus' : ($tepat ? 'Selesai tepat waktu' : 'Selesai terlambat') }}</span>
        <span class="tag px-3! py-1!">{{ $project->rating ? 'Rating customer '.$project->rating->rating.' dari 5' : 'Belum ada rating' }}</span>
    </div>
</div>

<dl class="card mt-5 grid divide-y-2 divide-ink overflow-hidden sm:grid-cols-3 sm:divide-x-2 sm:divide-y-0">
    <div class="bg-ink p-5 text-white"><dt class="text-sm">Dibayar customer</dt><dd class="mt-1 font-display text-3xl font-extrabold text-lime">{{ $rp($total) }}</dd></div>
    <div class="p-5"><dt class="text-sm text-slate-600">Jatah desainer ({{ (float) ($item?->percent ?? 0) }}%)</dt><dd class="mt-1 font-display text-3xl font-extrabold">{{ $rp($pool) }}</dd></div>
    <div class="p-5"><dt class="text-sm text-slate-600">Progres proyek</dt><dd class="mt-1 font-display text-3xl font-extrabold">{{ $project->progress_percentage }}%</dd><x-progress :value="$project->progress_percentage" :label="false" class="mt-2" /></div>
</dl>

<div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_420px]">
    <x-laporan-kontribusi :kontributor="$kontributor" />

    <form method="POST" action="{{ route('bagi-hasil.simpan', $project) }}" class="card p-5 xl:sticky xl:top-5"
          x-data="{ porsi: @js($kontributor->mapWithKeys(fn ($k) => [$k['user']->id => (int) old('porsi.'.$k['user']->id, $k['saran'])])), get total() { return Object.values(this.porsi).reduce((a, b) => a + (Number(b) || 0), 0) } }">
        @csrf
        <h2 class="font-display text-2xl font-extrabold">Bagi jatah desainer</h2>
        <p class="mt-1 text-sm text-slate-600">Angka awal mengikuti andil progres. Ubah bila perlu.</p>

        @forelse ($kontributor as $k)
            <div class="mt-3 flex items-center gap-3 border-b border-line pb-3">
                <span class="size-3 shrink-0 rounded-full border-[1.5px] border-ink {{ $warna[$loop->index % 6] }}"></span>
                <div class="min-w-0 flex-1">
                    <label for="porsi-{{ $k['user']->id }}" class="block truncate text-sm font-bold">{{ $k['user']->name }}</label>
                    <div class="text-xs text-slate-500" x-text="'Rp' + Math.floor({{ $pool }} * (porsi[{{ $k['user']->id }}] || 0) / 100).toLocaleString('id-ID')"></div>
                </div>
                <input id="porsi-{{ $k['user']->id }}" type="number" min="0" max="100" required name="porsi[{{ $k['user']->id }}]" value="{{ old('porsi.'.$k['user']->id, $k['saran']) }}" x-model.number="porsi[{{ $k['user']->id }}]" class="field w-20! text-center font-bold">
                <span class="text-sm font-bold">%</span>
            </div>
        @empty
            <p class="mt-3 text-sm">Belum ada desainer, jatah desainer masuk ke Owner.</p>
        @endforelse

        @if ($kontributor->isNotEmpty())
            <p class="mt-3 flex justify-between rounded-lg px-3 py-2 text-sm font-bold" :class="total === 100 ? 'bg-lime-tint' : 'bg-lost-tint text-lost'">
                <span>Total porsi</span><span><span x-text="total"></span>% dari 100%</span>
            </p>
        @endif
        @error('porsi') <p class="err">{{ $message }}</p> @enderror
        @error('porsi.*') <p class="err">{{ $message }}</p> @enderror

        <h3 class="mt-5 text-sm font-bold">Bagian pihak lain</h3>
        <dl class="mt-1 text-sm">
            @foreach ($skema->items as $i)
                @if ($i->party->code !== 'designer')
                    <div class="flex justify-between gap-3 border-b border-line py-1.5"><dt class="text-slate-600">{{ $i->party->label }} ({{ (float) $i->percent }}%)</dt><dd class="font-bold">{{ $rp(floor($total * $i->percent / 100)) }}</dd></div>
                @endif
            @endforeach
        </dl>

        <button type="submit" class="btn-dark mt-5 w-full" @if ($kontributor->isNotEmpty()) :disabled="total !== 100" @endif>Simpan bagi hasil</button>
        <p class="mt-2 text-center text-xs text-slate-500">Setelah disimpan, pembagian ini terkunci.</p>
    </form>
</div>
@endsection
