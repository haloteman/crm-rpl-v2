@extends('layouts.app')
@section('title', 'Pantau Marketing')
@section('heading', 'Pantau Marketing')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
@endphp
<p class="eyebrow">Marketing</p>
<h1 class="page-title mt-1">Pantau <span class="mark">marketing</span>.</h1>
<p class="page-sub max-w-xl">Ringkasan segmentasi pelanggan, template, dan promo yang dikirim Admin.</p>

<div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
    <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
    <p><strong>Mode lihat:</strong> Owner hanya memantau. Template dan pengiriman promo dikelola Admin.</p>
</div>

<div class="mt-6 grid gap-3 sm:grid-cols-3">
    <div class="card bg-ink p-5 text-white"><p class="text-xs font-bold">Pelanggan tersegmentasi</p><p class="mt-2 font-display text-4xl font-extrabold text-lime">{{ $ringkasan['total_pelanggan'] }}</p></div>
    <div class="card p-5"><p class="text-xs font-bold">Template promo</p><p class="mt-2 font-display text-4xl font-extrabold">{{ $ringkasan['jumlah_template'] }}</p></div>
    <div class="card bg-sun p-5"><p class="text-xs font-bold">Promo dikirim bulan ini</p><p class="mt-2 font-display text-4xl font-extrabold">{{ $ringkasan['promo_bulan_ini'] }}</p></div>
</div>

<div class="mt-3 grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
    @foreach ($segmen as $kode => $nama)
        <a href="{{ route('segmentasi.index', ['segmen' => $kode]) }}" class="card p-4 hover:bg-lime-tint">
            <p class="text-xs font-bold">{{ $simbol[$kode] }} {{ $nama }}</p>
            <p class="mt-2 font-display text-3xl font-extrabold">{{ $ringkasan['jumlah_per_segmen'][$kode] ?? 0 }}</p>
        </a>
    @endforeach
</div>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-2">
    <section class="card overflow-x-auto">
        <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Pelanggan bernilai tinggi</h2></div>
        <table class="w-full text-left text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 font-medium">Pelanggan</th>
                    <th class="px-5 py-3 font-medium">Segmen</th>
                    <th class="px-5 py-3 text-right font-medium">Nilai belanja</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bernilaiTinggi as $baris)
                    <tr class="border-t hover:bg-thead">
                        <td class="px-5 py-3 font-semibold"><a href="{{ route('segmentasi.show', $baris->customer_id) }}" class="underline-offset-4 hover:underline">{{ $baris->customer->name }}</a></td>
                        <td class="px-5 py-3"><span class="tag">{{ $baris->simbolSegmen() }} {{ $baris->namaSegmen() }}</span></td>
                        <td class="px-5 py-3 text-right font-mono font-bold">Rp{{ number_format($baris->monetary, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada pelanggan yang memenuhi syarat RFM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="card overflow-x-auto">
        <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Template promo</h2></div>
        <table class="w-full text-left text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 font-medium">Judul</th>
                    <th class="px-5 py-3 font-medium">Segmen</th>
                    <th class="px-5 py-3 font-medium">Jadwal</th>
                    <th class="px-5 py-3 text-right font-medium">Terkirim</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($templates as $template)
                    <tr class="border-t hover:bg-thead">
                        <td class="px-5 py-3 font-semibold">{{ $template->title }}</td>
                        <td class="px-5 py-3">{{ $template->namaSegmen() ?? '-' }}</td>
                        <td class="px-5 py-3">
                            @if ($template->dispatched_at) Diantrekan {{ $template->dispatched_at->translatedFormat('d M Y') }}
                            @elseif ($template->scheduled_at) {{ $template->scheduled_at->translatedFormat('d M Y, H:i') }}
                            @else <span class="text-slate-500">Manual</span> @endif
                            @if ($template->event_name) <span class="block text-xs text-slate-500">{{ $template->event_name }}</span> @endif
                        </td>
                        <td class="px-5 py-3 text-right">{{ $template->terkirim_count }} kali
                            @if ($template->antre_count || $template->gagal_count) <span class="block text-xs text-slate-500">Antre {{ $template->antre_count }} · Gagal {{ $template->gagal_count }}</span> @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada template promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

<section class="card mt-5 overflow-x-auto">
    <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Riwayat promo</h2></div>
    <table class="w-full text-left text-sm">
        <thead class="table-head">
            <tr>
                <th class="px-5 py-3 font-medium">Waktu kirim</th>
                <th class="px-5 py-3 font-medium">Pelanggan</th>
                <th class="px-5 py-3 font-medium">Template</th>
                <th class="px-5 py-3 font-medium">Segmen</th>
                <th class="px-5 py-3 font-medium">Dikirim oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayatPromo as $kirim)
                <tr class="border-t hover:bg-thead">
                    <td class="px-5 py-3">{{ ($kirim->sent_at ?? $kirim->queued_at)?->translatedFormat('d M Y, H:i') }}</td>
                    <td class="px-5 py-3 font-semibold">{{ $kirim->customer->name }}</td>
                    <td class="px-5 py-3">{{ $kirim->template->title }}</td>
                    <td class="px-5 py-3">{{ $segmen[$kirim->segment] }}</td>
                    <td class="px-5 py-3">{{ $kirim->sender?->name ?? 'Otomatis' }}
                        @if ($kirim->status != 'terkirim') <span class="tag ml-1 {{ $kirim->status == 'gagal' ? 'bg-lost-tint' : '' }}" @if ($kirim->error) title="{{ $kirim->error }}" @endif>{{ $kirim->status == 'gagal' ? 'Gagal' : 'Antre' }}</span> @endif</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada promo yang dikirim.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
<div class="mt-4">{{ $riwayatPromo->links() }}</div>
@endsection
