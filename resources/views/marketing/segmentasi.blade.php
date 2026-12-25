@extends('layouts.app')
@section('title', 'Segmentasi RFM')
@section('heading', 'Segmentasi RFM')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $semuaPanduan = \App\Models\CustomerRfmScore::PANDUAN;
    $urlFilter = fn ($tambah) => route('segmentasi.index', array_filter(array_merge(request()->only('segmen', 'cari'), $tambah), fn ($v) => $v !== null && $v !== ''));
    $pilih = isset($segmen[request('segmen')]) ? request('segmen') : null;
@endphp
<div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Marketing</p>
        <h1 class="page-title mt-1">Segmentasi RFM.</h1>
        <p class="page-sub max-w-xl">Skor dihitung dari pesanan dengan DP diterima atau lunas. Terakhir dihitung: <strong class="text-ink">{{ $terakhirDihitung ? \Illuminate\Support\Carbon::parse($terakhirDihitung)->translatedFormat('d M Y, H:i') : '-' }}</strong></p>
    </div>
    @can('marketing.send')
        <form method="POST" action="{{ route('segmentasi.hitung-ulang') }}" x-data="{ proses: false }" @submit="proses = true">
            @csrf
            <button class="btn-dark" :disabled="proses" :class="proses && 'opacity-60'">
                <x-icon name="arrow-path" class="size-4" />
                <span x-text="proses ? 'Menghitung...' : 'Hitung Ulang'">Hitung Ulang</span>
            </button>
        </form>
    @else
        <span class="badge badge-sky px-3 py-1.5" title="Hitung ulang dan pengiriman promo dilakukan Admin"><x-icon name="info" class="size-4" /> Mode lihat</span>
    @endcan
</div>

<x-tab-marketing class="mt-5" />

{{-- kotak segmen sekaligus saringan; klik lagi untuk melepas --}}
<div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-3 2xl:grid-cols-6">
    @foreach ($segmen as $kode => $nama)
        <a href="{{ $urlFilter(['segmen' => $pilih === $kode ? null : $kode]) }}" @if ($pilih === $kode) aria-current="true" @endif
           class="card flex flex-col justify-between gap-2 p-4 {{ $pilih === $kode ? 'bg-lime' : 'hover:bg-lime-tint' }}">
            <span class="text-xs font-bold">{{ $simbol[$kode] }} {{ $nama }}</span>
            <span class="font-display text-3xl font-extrabold leading-none">{{ $jumlahPerSegmen[$kode] ?? 0 }}</span>
        </a>
    @endforeach
</div>

@if ($pilih)
    <div class="card mt-5 grid gap-4 p-5 text-sm md:grid-cols-2">
        <p><span class="block text-xs font-bold uppercase tracking-wider text-violet">Karakter {{ $segmen[$pilih] }}</span>{{ $semuaPanduan[$pilih]['karakter'] }}</p>
        <p><span class="block text-xs font-bold uppercase tracking-wider text-violet">Saran</span>{{ $semuaPanduan[$pilih]['saran'] }}</p>
    </div>
@else
    <details class="card mt-5 overflow-hidden">
        <summary class="flex cursor-pointer items-center gap-2 px-5 py-3 text-sm font-bold"><x-icon name="question-circle" class="size-5" /> Panduan segmen</summary>
        <div class="grid gap-x-8 gap-y-4 border-t-2 border-ink p-5 text-sm md:grid-cols-2">
            @foreach ($semuaPanduan as $kode => $panduan)
                <div>
                    <p class="font-bold">{{ $simbol[$kode] }} {{ $segmen[$kode] }}</p>
                    <p>{{ $panduan['karakter'] }}</p>
                    <p class="text-slate-600"><span class="font-bold text-ink">Saran:</span> {{ $panduan['saran'] }}</p>
                </div>
            @endforeach
        </div>
    </details>
@endif

<section class="card mt-5 overflow-hidden">
            <div class="flex flex-col gap-3 border-b-2 border-ink bg-paper px-5 py-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="font-display text-xl font-extrabold">{{ $pilih ? $segmen[$pilih] : 'Semua pelanggan' }}</h2>
                    @if ($pilih) <a href="{{ $urlFilter(['segmen' => null]) }}" class="text-xs font-bold text-violet underline">Tampilkan semua segmen</a> @endif
                </div>
                <form method="GET" action="{{ route('segmentasi.index') }}" class="flex flex-wrap gap-2">
                    @if ($pilih) <input type="hidden" name="segmen" value="{{ $pilih }}"> @endif
                    <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama pelanggan" aria-label="Cari nama pelanggan" class="field w-full py-2 sm:w-64">
                    <button class="btn-outline py-2"><x-icon name="search" class="size-4" /> Cari</button>
                    <a href="{{ route('segmentasi.ekspor', request()->query()) }}" class="btn-primary py-2"><x-icon name="arrow-up-tray" class="size-4" /> Ekspor Excel</a>
                </form>
            </div>
            {{-- arti huruf dan warna skor --}}
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-line px-5 py-3 text-xs text-slate-600">
                <span><strong class="text-ink">R</strong> kebaruan pesanan</span>
                <span><strong class="text-ink">F</strong> jumlah pesanan</span>
                <span><strong class="text-ink">M</strong> total belanja</span>
                <span class="flex flex-wrap items-center gap-3 sm:ml-auto">
                    @foreach (['bg-violet' => '4–5 tinggi', 'bg-sun' => '3 sedang', 'bg-coral' => '1–2 rendah'] as $warna => $arti)
                        <span class="flex items-center gap-1.5"><span class="size-3 rounded border-2 border-ink {{ $warna }}"></span>{{ $arti }}</span>
                    @endforeach
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="block w-full text-left text-sm md:table">
                    <thead class="table-head">
                        <tr>
                            <th class="px-5 py-3 font-medium">Pelanggan</th>
                            <th class="px-4 py-3 font-medium">Skor RFM</th>
                            <th class="px-4 py-3 font-medium">Nilai belanja</th>
                            <th class="px-4 py-3 font-medium">Segmen</th>
                        </tr>
                    </thead>
                    <tbody class="block md:table-row-group">
                        @forelse ($pelanggan as $baris)
                            <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                                <td class="block md:table-cell md:px-5 md:py-3">
                                    <a href="{{ route('segmentasi.show', $baris->customer_id) }}" class="group flex items-center gap-3">
                                        <x-avatar :nama="$baris->customer->name" />
                                        <span><span class="block font-bold underline-offset-4 group-hover:underline">{{ $baris->customer->name }}</span><span class="block text-xs text-slate-500">{{ $baris->frequency }} pesanan · terakhir {{ $baris->last_order_at->translatedFormat('d M Y') }}</span></span>
                                    </a>
                                </td>
                                <td class="block py-2 md:table-cell md:px-4 md:py-3">
                                    <span class="flex flex-nowrap gap-2"><x-skor huruf="R" :nilai="$baris->r_score" /><x-skor huruf="F" :nilai="$baris->f_score" /><x-skor huruf="M" :nilai="$baris->m_score" /></span>
                                </td>
                                <td class="block py-1 md:table-cell md:px-4 md:py-3"><span class="md:hidden">Nilai belanja: </span>{{ $baris->kategoriBelanja() }}</td>
                                <td class="block py-1 md:table-cell md:px-4 md:py-3"><span class="tag whitespace-nowrap">{{ $baris->simbolSegmen() }} {{ $baris->namaSegmen() }}</span></td>
                            </tr>
                        @empty
                            <tr class="block border-t md:table-row"><td colspan="4" class="block px-5 py-10 text-center text-slate-500 md:table-cell">Belum ada pelanggan yang memenuhi syarat RFM.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t px-5 py-4 text-xs text-slate-500">
                <p class="mb-2">Menampilkan {{ $pelanggan->firstItem() ?? 0 }}–{{ $pelanggan->lastItem() ?? 0 }} dari {{ $pelanggan->total() }} pelanggan</p>
                {{ $pelanggan->links() }}
            </div>
</section>
@endsection