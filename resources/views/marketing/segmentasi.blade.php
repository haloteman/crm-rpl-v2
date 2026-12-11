@extends('layouts.app')
@section('title', 'Segmentasi RFM')
@section('heading', 'Segmentasi RFM')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
@endphp
<p class="eyebrow">Marketing</p>
<h1 class="page-title mt-1">Segmentasi RFM.</h1>
<p class="page-sub max-w-xl">Skor dihitung otomatis dari pesanan dengan DP diterima atau lunas. Pelanggan yang belum pernah bertransaksi tidak dihitung.</p>

<div class="mt-4 flex flex-wrap items-center gap-3">
    <p class="text-sm text-slate-500">Terakhir dihitung: <span class="font-semibold text-ink">{{ $terakhirDihitung ? \Illuminate\Support\Carbon::parse($terakhirDihitung)->translatedFormat('d M Y H:i') : '-' }}</span></p>
    @can('marketing.send')
        <form method="POST" action="{{ route('segmentasi.hitung-ulang') }}" x-data="{ proses: false }" @submit="proses = true">
            @csrf
            <button class="btn-dark py-1.5" :disabled="proses" x-text="proses ? 'Menghitung...' : 'Hitung Ulang'">Hitung Ulang</button>
        </form>
    @endcan
</div>

<div class="mt-6 grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
    @foreach ($segmen as $kode => $nama)
        <a href="{{ route('segmentasi.index', ['segmen' => $kode]) }}" class="card p-4 {{ request('segmen') == $kode ? 'bg-lime-tint' : '' }}">
            <p class="text-xs font-bold">{{ $simbol[$kode] }} {{ $nama }}</p>
            <p class="mt-2 text-2xl font-bold">{{ $jumlahPerSegmen[$kode] ?? 0 }}</p>
        </a>
    @endforeach
</div>

<details class="card mt-5 p-5">
    <summary class="cursor-pointer font-bold">Panduan segmen</summary>
    <div class="mt-4 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
        @foreach (\App\Models\CustomerRfmScore::PANDUAN as $kode => $panduan)
            <div class="rounded-xl border-2 border-ink p-4 text-sm">
                <p class="font-bold">{{ $simbol[$kode] }} {{ $segmen[$kode] }}</p>
                <p class="mt-2">{{ $panduan['karakter'] }}</p>
                <p class="mt-2 text-slate-500"><span class="font-semibold text-ink">Saran:</span> {{ $panduan['saran'] }}</p>
            </div>
        @endforeach
    </div>
</details>

<form method="GET" action="{{ route('segmentasi.index') }}" class="mt-5 flex flex-wrap gap-2">
    @if (request('segmen')) <input type="hidden" name="segmen" value="{{ request('segmen') }}"> @endif
    <input name="cari" value="{{ request('cari') }}" placeholder="Cari nama pelanggan" aria-label="Cari nama pelanggan" class="field w-64">
    <button class="btn-dark">Cari</button>
</form>

<div class="mt-4 flex flex-wrap items-center gap-2">
    <a href="{{ route('segmentasi.index') }}" class="chip {{ request('segmen') ? '' : 'chip-active' }}">Semua</a>
    @foreach ($segmen as $kode => $nama)
        <a href="{{ route('segmentasi.index', ['segmen' => $kode]) }}" class="chip {{ request('segmen') == $kode ? 'chip-active' : '' }}">{{ $simbol[$kode] }} {{ $nama }}</a>
    @endforeach
</div>

<div class="card mt-4 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="table-head">
            <tr>
                <th class="px-5 py-3 text-left">Pelanggan</th>
                <th class="px-5 py-3 text-left">Pesanan terakhir</th>
                <th class="px-5 py-3 text-left">Jumlah pesanan</th>
                <th class="px-5 py-3 text-left">Nilai belanja</th>
                <th class="px-5 py-3 text-left">R</th>
                <th class="px-5 py-3 text-left">F</th>
                <th class="px-5 py-3 text-left">M</th>
                <th class="px-5 py-3 text-left">Segmen</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelanggan as $baris)
                <tr class="border-t border-line">
                    <td class="px-5 py-3 font-semibold"><a href="{{ route('segmentasi.show', $baris->customer_id) }}" class="underline underline-offset-4">{{ $baris->customer->name }}</a></td>
                    <td class="px-5 py-3">{{ $baris->last_order_at->translatedFormat('d M Y') }}</td>
                    <td class="px-5 py-3">{{ $baris->frequency }}</td>
                    <td class="px-5 py-3">{{ $baris->kategoriBelanja() }}</td>
                    <td class="px-5 py-3">{{ $baris->r_score }}</td>
                    <td class="px-5 py-3">{{ $baris->f_score }}</td>
                    <td class="px-5 py-3">{{ $baris->m_score }}</td>
                    <td class="px-5 py-3"><span class="tag">{{ $baris->simbolSegmen() }} {{ $baris->namaSegmen() }}</span></td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-5 py-6 text-center text-slate-500">Belum ada pelanggan yang memenuhi syarat RFM.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pelanggan->links() }}</div>
@endsection
