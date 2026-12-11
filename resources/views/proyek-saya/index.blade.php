@extends('layouts.app')
@section('title', 'Proyek Saya')
@section('heading', 'Proyek Saya')

@section('content')
@php
    $hitung = fn ($kode) => $proyek->filter(fn ($p) => $p->status->code === $kode)->count();
    $tab = [
        ['semua', 'Semua', $proyek->count()],
        ['dikerjakan', 'Dikerjakan', $hitung('dikerjakan')],
        ['revisi', 'Revisi', $hitung('revisi')],
        ['selesai', 'Selesai', $hitung('selesai')],
    ];
@endphp
<div x-data="{ filter: 'semua' }">
    <p class="eyebrow">Tugas Saya</p>
    <h1 class="page-title mt-1">Proyek saya.</h1>
    <p class="page-sub max-w-xl">Hanya proyek yang ditugaskan kepada Anda. Harga dan pembayaran tidak ditampilkan untuk peran ini.</p>

    <div class="mt-5 flex flex-wrap gap-2">
        @foreach ($tab as [$kode, $nama, $jumlah])
            <button type="button" @click="filter = '{{ $kode }}'" class="chip" :class="filter === '{{ $kode }}' && 'chip-active'">
                {{ $nama }} <span class="rounded-full bg-canvas px-1.5 text-[11px] text-ink">{{ $jumlah }}</span>
            </button>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        @foreach ($proyek as $p)
            @php $order = $p->order; $terlambat = $p->status->code !== 'selesai' && $p->sisaHari() < 0; @endphp
            <article x-show="filter === 'semua' || filter === '{{ $p->status->code }}'" class="card p-5">
                <div class="flex items-start gap-4">
                    <x-ikon-layanan :layanan="$order->service" />
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-semibold">{{ $order->order_code }}</span>
                            <x-status :code="$p->status->code" :label="$p->status->label" />
                        </div>
                        <h2 class="mt-1 font-display text-xl font-extrabold leading-tight">{{ $order->title }}</h2>
                        <p class="text-sm text-slate-500">{{ $order->service->name }}</p>
                    </div>
                </div>
                <p class="mt-4 text-sm">{{ \Illuminate\Support\Str::limit($order->description, 150) }}</p>
                <x-progress :value="$p->progress_percentage" :late="$terlambat" class="mt-4" />
                <div class="mt-3 flex flex-wrap items-center gap-2"><x-tenggat :project="$p" :tag="true" /></div>
                <a href="{{ route('proyek-saya.show', $p) }}" class="btn-primary mt-4">Buka proyek</a>
            </article>
        @endforeach
    </div>

    @if ($proyek->isEmpty())
        <div class="card mt-5 p-10 text-center">
            <x-icon name="star" class="mx-auto size-10" />
            <p class="mt-3 font-display text-xl font-extrabold">Belum ada proyek untuk Anda.</p>
            <p class="mt-1 text-sm text-slate-600">Proyek muncul di sini setelah Kepala Staf Desainer menugaskannya.</p>
        </div>
    @endif
</div>
@endsection