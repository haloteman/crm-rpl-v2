@extends('layouts.app')
@section('title', 'Segmentasi RFM')
@section('heading', 'Segmentasi RFM')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $urlFilter = fn ($tambah) => route('segmentasi.index', array_filter(array_merge(request()->only('segmen', 'cari'), $tambah), fn ($v) => $v !== null && $v !== ''));
@endphp
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <p class="eyebrow">Marketing</p>
        <h1 class="page-title mt-1">Segmentasi <span class="mark">RFM</span>.</h1>
        <p class="page-sub max-w-xl">Skor dihitung otomatis dari pesanan dengan DP diterima atau lunas. Pelanggan yang belum pernah bertransaksi tidak dihitung.</p>
    </div>
    <div class="flex flex-col items-start gap-2 sm:items-end">
        @can('marketing.send')
            <form method="POST" action="{{ route('segmentasi.hitung-ulang') }}" x-data="{ proses: false }" @submit="proses = true">
                @csrf
                <button class="btn-dark" :disabled="proses" :class="proses && 'opacity-60'">
                    <x-icon name="arrow-path" class="size-4" />
                    <span x-text="proses ? 'Menghitung...' : 'Hitung Ulang'">Hitung Ulang</span>
                </button>
            </form>
        @endcan
        <p class="text-xs text-slate-500">Terakhir dihitung: <span class="font-bold text-ink">{{ $terakhirDihitung ? \Illuminate\Support\Carbon::parse($terakhirDihitung)->translatedFormat('d M Y, H:i') : '-' }}</span></p>
    </div>
</div>

@cannot('marketing.send')
    <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
        <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
        <p><strong>Mode lihat:</strong> Owner hanya memantau. Hitung ulang dan pengiriman promo dilakukan Admin.</p>
    </div>
@endcannot

<div class="mt-6 grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
    @foreach ($segmen as $kode => $nama)
        <a href="{{ $urlFilter(['segmen' => $kode]) }}" class="card p-4 hover:bg-lime-tint {{ request('segmen') == $kode ? 'bg-lime' : '' }}">
            <p class="text-xs font-bold">{{ $simbol[$kode] }} {{ $nama }}</p>
            <p class="mt-2 font-display text-3xl font-extrabold">{{ $jumlahPerSegmen[$kode] ?? 0 }}</p>
            <p class="text-xs text-slate-500">pelanggan</p>
        </a>
    @endforeach
</div>

<details class="card mt-5 p-5">
    <summary class="flex cursor-pointer items-center gap-2 font-display text-lg font-extrabold"><x-icon name="question-circle" class="size-5" /> Panduan segmen</summary>
    <div class="mt-4 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
        @foreach (\App\Models\CustomerRfmScore::PANDUAN as $kode => $panduan)
            <div class="rounded-xl border-2 border-ink p-4 text-sm">
                <p class="font-bold">{{ $simbol[$kode] }} {{ $segmen[$kode] }}</p>
                <p class="mt-2">{{ $panduan['karakter'] }}</p>
                <p class="mt-2 text-slate-600"><span class="font-bold text-ink">Saran:</span> {{ $panduan['saran'] }}</p>
            </div>
        @endforeach
    </div>
</details>

<div class="mt-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ $urlFilter(['segmen' => null]) }}" class="chip {{ request('segmen') ? '' : 'chip-active' }}">Semua</a>
        @foreach ($segmen as $kode => $nama)
            <a href="{{ $urlFilter(['segmen' => $kode]) }}" class="chip {{ request('segmen') == $kode ? 'chip-active' : '' }}">{{ $simbol[$kode] }} {{ $nama }}</a>
        @endforeach
    </div>
    <form method="GET" action="{{ route('segmentasi.index') }}" class="flex gap-2">
        @if (request('segmen')) <input type="hidden" name="segmen" value="{{ request('segmen') }}"> @endif
        <input name="cari" value="{{ request('cari') }}" placeholder="Cari nama pelanggan" aria-label="Cari nama pelanggan" class="field w-56">
        <button class="btn-outline" aria-label="Cari"><x-icon name="search" class="size-4" /></button>
        <a href="{{ route('segmentasi.ekspor', request()->query()) }}" class="btn-outline"><x-icon name="arrow-up-tray" class="size-4" /> Ekspor Excel</a>
    </form>
</div>

<section class="card mt-4">
    <div class="overflow-x-auto">
        <table class="block w-full text-left text-sm md:table">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 font-medium">Pelanggan</th>
                    <th class="px-5 py-3 font-medium">Pesanan terakhir</th>
                    <th class="px-5 py-3 font-medium">Jumlah pesanan</th>
                    <th class="px-5 py-3 font-medium">Nilai belanja</th>
                    <th class="px-5 py-3 text-center font-medium">R</th>
                    <th class="px-5 py-3 text-center font-medium">F</th>
                    <th class="px-5 py-3 text-center font-medium">M</th>
                    <th class="px-5 py-3 font-medium">Segmen</th>
                </tr>
            </thead>
            <tbody class="block md:table-row-group">
                @forelse ($pelanggan as $baris)
                    <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                        <td class="block font-semibold md:table-cell md:px-5 md:py-3"><a href="{{ route('segmentasi.show', $baris->customer_id) }}" class="underline-offset-4 hover:underline">{{ $baris->customer->name }}</a></td>
                        <td class="block py-1 text-slate-500 md:table-cell md:px-5 md:py-3">{{ $baris->last_order_at->translatedFormat('d M Y') }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $baris->frequency }} pesanan</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $baris->kategoriBelanja() }}</td>
                        <td class="inline-block py-1 pr-3 font-mono font-bold md:table-cell md:px-5 md:py-3 md:text-center"><span class="md:hidden">R </span>{{ $baris->r_score }}</td>
                        <td class="inline-block py-1 pr-3 font-mono font-bold md:table-cell md:px-5 md:py-3 md:text-center"><span class="md:hidden">F </span>{{ $baris->f_score }}</td>
                        <td class="inline-block py-1 font-mono font-bold md:table-cell md:px-5 md:py-3 md:text-center"><span class="md:hidden">M </span>{{ $baris->m_score }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><span class="tag">{{ $baris->simbolSegmen() }} {{ $baris->namaSegmen() }}</span></td>
                    </tr>
                @empty
                    <tr class="block border-t md:table-row"><td colspan="8" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada pelanggan yang memenuhi syarat RFM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<div class="mt-4">{{ $pelanggan->links() }}</div>
@endsection
