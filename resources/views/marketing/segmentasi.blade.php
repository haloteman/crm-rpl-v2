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
    $total = max(1, $jumlahPerSegmen->sum());
@endphp
<x-tab-marketing />
<div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Marketing</p>
        <h1 class="page-title mt-1">Segmentasi <span class="mark">RFM</span>.</h1>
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

<div class="mt-5 grid items-start gap-5 xl:grid-cols-[240px_minmax(0,1fr)]">
    {{-- daftar segmen sekaligus saringan --}}
    <nav class="card flex gap-1 overflow-x-auto p-2 xl:flex-col" aria-label="Saring segmen">
        <a href="{{ $urlFilter(['segmen' => null]) }}" class="flex shrink-0 items-center justify-between gap-3 rounded-xl border-2 px-3 py-2 text-sm font-bold {{ $pilih ? 'border-transparent hover:border-ink' : 'border-ink bg-lime' }}">
            <span>Semua segmen</span><span>{{ $jumlahPerSegmen->sum() }}</span>
        </a>
        @foreach ($segmen as $kode => $nama)
            @php $n = $jumlahPerSegmen[$kode] ?? 0; @endphp
            <a href="{{ $urlFilter(['segmen' => $kode]) }}" @if ($pilih === $kode) aria-current="true" @endif
               class="shrink-0 rounded-xl border-2 px-3 py-2 text-sm {{ $pilih === $kode ? 'border-ink bg-lime font-bold' : 'border-transparent hover:border-ink' }}">
                <span class="flex items-center justify-between gap-3"><span class="whitespace-nowrap">{{ $simbol[$kode] }} {{ $nama }}</span><span class="font-bold">{{ $n }}</span></span>
                <span class="mt-1.5 hidden h-1.5 overflow-hidden rounded-full bg-sand xl:block"><span class="block h-full bg-ink" style="width: {{ $n / $total * 100 }}%"></span></span>
            </a>
        @endforeach
    </nav>

    <div class="min-w-0">
        <form method="GET" action="{{ route('segmentasi.index') }}" class="flex flex-wrap gap-2">
            @if ($pilih) <input type="hidden" name="segmen" value="{{ $pilih }}"> @endif
            <div class="relative min-w-48 flex-1">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama pelanggan" aria-label="Cari nama pelanggan" class="field pl-10">
            </div>
            <button class="btn-outline">Cari</button>
            <a href="{{ route('segmentasi.ekspor', request()->query()) }}" class="btn-primary"><x-icon name="arrow-up-tray" class="size-4" /> Ekspor Excel</a>
        </form>

        @if ($pilih)
            <div class="card mt-4 bg-lime-tint p-5">
                <p class="font-display text-lg font-extrabold">{{ $simbol[$pilih] }} {{ $segmen[$pilih] }}</p>
                <div class="mt-2 grid gap-3 text-sm md:grid-cols-2">
                    <p><span class="block text-xs font-bold uppercase tracking-wider text-violet">Karakter</span>{{ $semuaPanduan[$pilih]['karakter'] }}</p>
                    <p><span class="block text-xs font-bold uppercase tracking-wider text-violet">Saran</span>{{ $semuaPanduan[$pilih]['saran'] }}</p>
                </div>
            </div>
        @else
            <details class="card mt-4 overflow-hidden">
                <summary class="flex cursor-pointer items-center gap-2 px-5 py-3 text-sm font-bold"><x-icon name="question-circle" class="size-5" /> Panduan segmen</summary>
                <div class="max-h-72 divide-y divide-line overflow-y-auto border-t-2 border-ink">
                    @foreach ($semuaPanduan as $kode => $panduan)
                        <div class="grid gap-1 px-5 py-3 text-sm md:grid-cols-[170px_1fr]">
                            <p class="font-bold">{{ $simbol[$kode] }} {{ $segmen[$kode] }}</p>
                            <div><p>{{ $panduan['karakter'] }}</p><p class="text-slate-600"><span class="font-bold text-ink">Saran:</span> {{ $panduan['saran'] }}</p></div>
                        </div>
                    @endforeach
                </div>
            </details>
        @endif

        <section class="card mt-4">
            <div class="overflow-x-auto">
                <table class="block w-full text-left text-sm md:table">
                    <thead class="table-head">
                        <tr>
                            <th class="px-5 py-3 font-medium">Pelanggan</th>
                            <th class="px-4 py-3 font-medium">Skor</th>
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
                                    <span class="flex gap-3 md:flex-col md:gap-0.5"><x-skor huruf="R" :nilai="$baris->r_score" /><x-skor huruf="F" :nilai="$baris->f_score" /><x-skor huruf="M" :nilai="$baris->m_score" /></span>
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
    </div>
</div>
@endsection