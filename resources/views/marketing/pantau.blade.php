@extends('layouts.app')
@section('title', 'Pantau Marketing')
@section('heading', 'Pantau Marketing')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
@endphp
<p class="eyebrow">Marketing</p>
<h1 class="page-title mt-1">Pantau marketing.</h1>
<p class="page-sub max-w-xl">Ringkasan segmentasi pelanggan, template, dan promo yang dikirim Admin.</p>

<div class="mt-6 grid gap-3 sm:grid-cols-3">
    <div class="card p-4"><p class="text-xs font-bold">Pelanggan tersegmentasi</p><p class="mt-2 text-2xl font-bold">{{ $ringkasan['total_pelanggan'] }}</p></div>
    <div class="card p-4"><p class="text-xs font-bold">Template promo</p><p class="mt-2 text-2xl font-bold">{{ $ringkasan['jumlah_template'] }}</p></div>
    <div class="card p-4"><p class="text-xs font-bold">Promo dikirim bulan ini</p><p class="mt-2 text-2xl font-bold">{{ $ringkasan['promo_bulan_ini'] }}</p></div>
</div>

<div class="mt-3 grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
    @foreach ($segmen as $kode => $nama)
        <a href="{{ route('segmentasi.index', ['segmen' => $kode]) }}" class="card p-4">
            <p class="text-xs font-bold">{{ $simbol[$kode] }} {{ $nama }}</p>
            <p class="mt-2 text-2xl font-bold">{{ $ringkasan['jumlah_per_segmen'][$kode] ?? 0 }}</p>
        </a>
    @endforeach
</div>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-2">
    <section class="card overflow-x-auto">
        <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Pelanggan bernilai tinggi</h2></div>
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 text-left">Pelanggan</th>
                    <th class="px-5 py-3 text-left">Segmen</th>
                    <th class="px-5 py-3 text-right">Nilai belanja</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bernilaiTinggi as $baris)
                    <tr class="border-t border-line">
                        <td class="px-5 py-3 font-semibold"><a href="{{ route('segmentasi.show', $baris->customer_id) }}" class="underline underline-offset-4">{{ $baris->customer->name }}</a></td>
                        <td class="px-5 py-3"><span class="tag">{{ $baris->simbolSegmen() }} {{ $baris->namaSegmen() }}</span></td>
                        <td class="px-5 py-3 text-right">Rp{{ number_format($baris->monetary, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada pelanggan yang memenuhi syarat RFM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="card overflow-x-auto">
        <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Template promo</h2></div>
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 text-left">Judul</th>
                    <th class="px-5 py-3 text-left">Dibuat</th>
                    <th class="px-5 py-3 text-right">Dikirim</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($templates as $template)
                    <tr class="border-t border-line">
                        <td class="px-5 py-3 font-semibold">{{ $template->title }}</td>
                        <td class="px-5 py-3">{{ $template->creator->name }}, {{ $template->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-3 text-right">{{ $template->sends_count }} kali</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada template promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

<section class="card mt-5 overflow-x-auto">
    <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Riwayat promo</h2></div>
    <table class="w-full text-sm">
        <thead class="table-head">
            <tr>
                <th class="px-5 py-3 text-left">Waktu kirim</th>
                <th class="px-5 py-3 text-left">Pelanggan</th>
                <th class="px-5 py-3 text-left">Template</th>
                <th class="px-5 py-3 text-left">Segmen</th>
                <th class="px-5 py-3 text-left">Dikirim oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayatPromo as $kirim)
                <tr class="border-t border-line">
                    <td class="px-5 py-3">{{ $kirim->sent_at->translatedFormat('d M Y H:i') }}</td>
                    <td class="px-5 py-3 font-semibold">{{ $kirim->customer->name }}</td>
                    <td class="px-5 py-3">{{ $kirim->template->title }}</td>
                    <td class="px-5 py-3">{{ $segmen[$kirim->segment] }}</td>
                    <td class="px-5 py-3">{{ $kirim->sender->name }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada promo yang dikirim.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
<div class="mt-4">{{ $riwayatPromo->links() }}</div>
@endsection
