@extends('layouts.app')
@section('title', 'Pemantauan Proyek')
@section('heading', 'Pemantauan Proyek')

@section('content')
@php
    $isOwner = auth()->user()->hasRole('Owner');
    $urlFilter = fn ($tambah) => route('pemantauan.index', array_filter(array_merge(request()->only('status', 'desainer'), $tambah), fn ($v) => $v !== null && $v !== ''));
@endphp
<p class="eyebrow">{{ $isOwner ? 'Pemantauan Proyek' : 'Semua Proyek' }}</p>
<h1 class="page-title mt-1">{{ $isOwner ? 'Pantau jalannya pekerjaan.' : 'Progres seluruh proyek.' }}</h1>
<p class="page-sub max-w-xl">Pantau status, progres, dan tenggat seluruh proyek. Penanda kuning berarti mendekati tenggat, koral berarti terlambat.</p>

@if ($isOwner)
    <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
        <x-icon name="info" class="mt-0.12 size-5 shrink-0" />
        <p><strong>Mode lihat:</strong> Owner tidak mengubah proyek. Penugasan dan pemindahan dilakukan Kepala Staf Desainer.</p>
    </div>
@endif

<div class="mt-5 space-y-3">
    <div class="flex flex-wrap items-center gap-2">
        <span class="w-20 text-xs font-bold">Status</span>
        <a href="{{ $urlFilter(['status' => null]) }}" class="chip {{ request('status') ? '' : 'chip-active' }}">Semua</a>
        @foreach ($semuaStatus as $s)
            <a href="{{ $urlFilter(['status' => $s->code]) }}" class="chip {{ request('status') === $s->code ? 'chip-active' : '' }}">{{ $s->label }}</a>
        @endforeach
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <span class="w-20 text-xs font-bold">Desainer</span>
        <a href="{{ $urlFilter(['desainer' => null]) }}" class="chip {{ request('desainer') ? '' : 'chip-active' }}">Semua</a>
        @foreach ($desainer as $d)
            <a href="{{ $urlFilter(['desainer' => $d->id]) }}" class="chip {{ (string) request('desainer') === (string) $d->id ? 'chip-active' : '' }}">{{ strtok($d->name, ' ') }}</a>
        @endforeach
    </div>
</div>

<section class="card mt-5">
    <div class="overflow-x-auto">
        <table class="block w-full min-w-[860px] text-left text-sm md:table">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 font-medium">Kode</th>
                    <th class="px-5 py-3 font-medium">Layanan</th>
                    <th class="px-5 py-3 font-medium">Desainer</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium">Progres</th>
                    <th class="px-5 py-3 font-medium">Tenggat</th>
                    <th class="px-5 py-3 font-medium">Diperbarui</th>
                </tr>
            </thead>
            <tbody class="block md:table-row-group">
                @forelse ($proyek as $p)
                    @php $selesai = $p->status->code === 'selesai'; $terlambat = ! $p->status->is_final && $p->sisaHari() < 0; @endphp
                    <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                        <td class="block font-mono font-semibold md:table-cell md:px-5 md:py-3">
                            <a href="{{ route('pemantauan.show', $p) }}" class="underline-offset-4 hover:underline">{{ $p->order->order_code }}</a>
                        </td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">
                            <div class="flex items-center gap-3">
                                <x-ikon-layanan :layanan="$p->order->service" class="size-9! [&>svg]:size-4.5!" />
                                <div>
                                    <div class="font-semibold">{{ $p->order->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $p->order->service->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">
                            @if ($p->members->isNotEmpty()) <span class="font-bold">{{ $p->namaTim() }}</span>
                            @else <span class="inline-block rounded-full border-[1.5px] border-dashed border-ink px-2.5 py-0.5 text-[11px] font-bold">Belum ditugaskan</span> @endif
                        </td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><x-status :code="$p->status->code" :label="$p->status->label" /></td>
                        <td class="block py-1 md:table-cell md:w-48 md:px-5 md:py-3"><x-progress :value="$p->progress_percentage" :late="$terlambat" /></td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><x-tenggat :project="$p" /></td>
                        <td class="block py-1 text-slate-500 md:table-cell md:px-5 md:py-3">{{ $p->updated_at->isToday() ? 'Hari ini' : ($p->updated_at->isYesterday() ? 'Kemarin' : $p->updated_at->translatedFormat('d M')) }}</td>
                    </tr>
                @empty
                    <tr class="block border-t md:table-row">
                        <td colspan="7" class="block px-5 py-10 text-center text-slate-500 md:table-cell">Tidak ada proyek yang cocok dengan filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex flex-col gap-3 border-t px-5 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
        <span>Menampilkan {{ $proyek->firstItem() ?? 0 }}–{{ $proyek->lastItem() ?? 0 }} dari {{ $proyek->total() }} proyek</span>
        <div>{{ $proyek->links() }}</div>
    </div>
</section>
@endsection
