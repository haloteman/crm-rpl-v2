@extends('layouts.app')
@section('title', 'Pantau Marketing')
@section('heading', 'Pantau Marketing')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $warnaSegmen = ['champions' => 'bg-lime', 'cant_lose_them' => 'bg-coral', 'at_risk' => 'bg-sun', 'loyal_customers' => 'bg-violet', 'potential_loyalists' => 'bg-lime-tint', 'hibernating' => 'bg-sand'];
    $totalSegmen = max(1, $ringkasan['total_pelanggan']);
    $th = 'sticky top-0 bg-paper px-5 py-3 font-medium';
@endphp
<x-tab-marketing />
<div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Marketing</p>
        <h1 class="page-title mt-1">Pantau <span class="mark">marketing</span>.</h1>
        <p class="page-sub max-w-xl">Ringkasan segmentasi, template, dan promo yang dikirim Admin.</p>
    </div>
    <span class="badge badge-sky px-3 py-1.5" title="Template dan pengiriman promo dikelola Admin"><x-icon name="info" class="size-4" /> Mode lihat</span>
</div>

<x-angka class="mt-5" :items="[
    ['label' => 'Pelanggan tersegmentasi', 'nilai' => $ringkasan['total_pelanggan'], 'warna' => 'ink', 'href' => route('segmentasi.index')],
    ['label' => 'Template promo', 'nilai' => $ringkasan['jumlah_template']],
    ['label' => 'Promo dikirim bulan ini', 'nilai' => $ringkasan['promo_bulan_ini'], 'warna' => 'sun'],
]" />

<section class="card mt-5 p-5">
    <h2 class="font-display text-xl font-extrabold">Sebaran segmen</h2>
    <div class="mt-3 flex h-5 overflow-hidden rounded-full border-2 border-ink bg-white">
        @foreach ($segmen as $kode => $nama)
            @php $n = $ringkasan['jumlah_per_segmen'][$kode] ?? 0; @endphp
            @if ($n) <span class="{{ $warnaSegmen[$kode] }} border-r-2 border-ink last:border-r-0" style="width: {{ $n / $totalSegmen * 100 }}%" title="{{ $nama }}: {{ $n }}"></span> @endif
        @endforeach
    </div>
    <div class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1 md:grid-cols-3">
        @foreach ($segmen as $kode => $nama)
            <a href="{{ route('segmentasi.index', ['segmen' => $kode]) }}" class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm hover:bg-lime-tint">
                <span class="size-3.5 shrink-0 rounded border-2 border-ink {{ $warnaSegmen[$kode] }}"></span>
                <span class="min-w-0 flex-1 truncate">{{ $simbol[$kode] }} {{ $nama }}</span>
                <span class="font-bold">{{ $ringkasan['jumlah_per_segmen'][$kode] ?? 0 }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- tiga daftar dalam satu kartu, masing-masing digulir supaya halaman tidak memanjang --}}
<section class="card mt-5 overflow-hidden" x-data="{ tab: 'riwayat' }">
    <div class="flex gap-2 overflow-x-auto border-b-2 border-ink bg-paper px-4 py-3" role="tablist">
        @foreach (['riwayat' => 'Riwayat promo', 'template' => 'Template promo', 'tinggi' => 'Pelanggan bernilai tinggi'] as $id => $label)
            <button type="button" role="tab" :aria-selected="tab === '{{ $id }}'" @click="tab = '{{ $id }}'" class="chip" :class="tab === '{{ $id }}' && 'chip-active'">{{ $label }}</button>
        @endforeach
    </div>

    <div x-show="tab === 'riwayat'">
        <div class="max-h-[420px] overflow-auto">
            <table class="block w-full text-left text-sm md:table">
                <thead class="table-head">
                    <tr><th class="{{ $th }}">Waktu kirim</th><th class="{{ $th }}">Pelanggan</th><th class="{{ $th }}">Template</th><th class="{{ $th }}">Segmen</th><th class="{{ $th }}">Dikirim oleh</th></tr>
                </thead>
                <tbody class="block md:table-row-group">
                    @forelse ($riwayatPromo as $kirim)
                        <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                            <td class="block text-slate-500 md:table-cell md:px-5 md:py-2.5">{{ ($kirim->sent_at ?? $kirim->queued_at)?->translatedFormat('d M Y, H:i') }}</td>
                            <td class="block font-semibold md:table-cell md:px-5 md:py-2.5">{{ $kirim->customer->name }}</td>
                            <td class="block md:table-cell md:px-5 md:py-2.5">{{ $kirim->template->title }}</td>
                            <td class="block md:table-cell md:px-5 md:py-2.5">{{ $segmen[$kirim->segment] }}</td>
                            <td class="block md:table-cell md:px-5 md:py-2.5">{{ $kirim->sender?->name ?? 'Otomatis' }}
                                @if ($kirim->status != 'terkirim') <span class="tag ml-1 {{ $kirim->status == 'gagal' ? 'bg-lost-tint' : '' }}" @if ($kirim->error) title="{{ $kirim->error }}" @endif>{{ $kirim->status == 'gagal' ? 'Gagal' : 'Antre' }}</span> @endif</td>
                        </tr>
                    @empty
                        <tr class="block border-t md:table-row"><td colspan="5" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada promo yang dikirim.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t px-5 py-3">{{ $riwayatPromo->links() }}</div>
    </div>

    <div x-show="tab === 'template'" x-cloak class="max-h-[480px] overflow-auto">
        <table class="block w-full text-left text-sm md:table">
            <thead class="table-head">
                <tr><th class="{{ $th }}">Judul</th><th class="{{ $th }}">Segmen</th><th class="{{ $th }}">Jadwal</th><th class="{{ $th }} text-right">Terkirim</th></tr>
            </thead>
            <tbody class="block md:table-row-group">
                @forelse ($templates as $template)
                    <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                        <td class="block font-semibold md:table-cell md:px-5 md:py-2.5">{{ $template->title }}</td>
                        <td class="block md:table-cell md:px-5 md:py-2.5">{{ $template->namaSegmen() ?? '-' }}</td>
                        <td class="block md:table-cell md:px-5 md:py-2.5">
                            @if ($template->dispatched_at) Diantrekan {{ $template->dispatched_at->translatedFormat('d M Y') }}
                            @elseif ($template->scheduled_at) {{ $template->scheduled_at->translatedFormat('d M Y, H:i') }}
                            @else <span class="text-slate-500">Manual</span> @endif
                            @if ($template->event_name) <span class="block text-xs text-slate-500">{{ $template->event_name }}</span> @endif
                        </td>
                        <td class="block md:table-cell md:px-5 md:py-2.5 md:text-right">{{ $template->terkirim_count }} kali
                            @if ($template->antre_count || $template->gagal_count) <span class="block text-xs text-slate-500">Antre {{ $template->antre_count }} · Gagal {{ $template->gagal_count }}</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr class="block border-t md:table-row"><td colspan="4" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada template promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="tab === 'tinggi'" x-cloak class="max-h-[480px] divide-y divide-line overflow-auto">
        @forelse ($bernilaiTinggi as $baris)
            <a href="{{ route('segmentasi.show', $baris->customer_id) }}" class="flex items-center gap-3 px-5 py-3 text-sm hover:bg-thead">
                <span class="w-6 shrink-0 font-display text-lg font-extrabold text-violet">{{ $loop->iteration }}</span>
                <x-avatar :nama="$baris->customer->name" />
                <span class="min-w-0 flex-1"><span class="block truncate font-bold">{{ $baris->customer->name }}</span><span class="block text-xs text-slate-500">{{ $baris->simbolSegmen() }} {{ $baris->namaSegmen() }}</span></span>
                <span class="shrink-0 font-mono font-bold">Rp{{ number_format($baris->monetary, 0, ',', '.') }}</span>
            </a>
        @empty
            <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada pelanggan yang memenuhi syarat RFM.</p>
        @endforelse
    </div>
</section>
@endsection