@extends('layouts.app')
@section('title', 'Segmentasi RFM')
@section('heading', 'Segmentasi RFM')

@section('content')
<p class="eyebrow">Marketing</p>
<h1 class="page-title mt-1">Segmentasi RFM.</h1>
<p class="page-sub max-w-xl">Skor dihitung otomatis dari pesanan dengan DP diterima atau lunas. Pelanggan yang belum pernah bertransaksi tidak dihitung.</p>

<div class="card mt-6 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="table-head">
            <tr>
                <th class="px-5 py-3 text-left">Pelanggan</th>
                <th class="px-5 py-3 text-left">Pesanan terakhir</th>
                <th class="px-5 py-3 text-left">Jumlah pesanan</th>
                <th class="px-5 py-3 text-left">R</th>
                <th class="px-5 py-3 text-left">F</th>
                <th class="px-5 py-3 text-left">M</th>
                <th class="px-5 py-3 text-left">Segmen</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelanggan as $baris)
                <tr class="border-t border-line">
                    <td class="px-5 py-3 font-semibold">{{ $baris->customer->name }}</td>
                    <td class="px-5 py-3">{{ $baris->last_order_at->translatedFormat('d M Y') }}</td>
                    <td class="px-5 py-3">{{ $baris->frequency }}</td>
                    <td class="px-5 py-3">{{ $baris->r_score }}</td>
                    <td class="px-5 py-3">{{ $baris->f_score }}</td>
                    <td class="px-5 py-3">{{ $baris->m_score }}</td>
                    <td class="px-5 py-3">{{ $baris->namaSegmen() }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-6 text-center text-slate-500">Belum ada pelanggan yang bertransaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
