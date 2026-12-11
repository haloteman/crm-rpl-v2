@extends('layouts.app')
@section('title', 'Detail RFM '.$pelanggan->name)
@section('heading', 'Segmentasi RFM')

@section('content')
<a href="{{ route('segmentasi.index') }}" class="text-sm font-semibold">&larr; Kembali ke segmentasi</a>
<p class="eyebrow mt-3">Detail RFM</p>
<h1 class="page-title mt-1">{{ $pelanggan->name }}</h1>

<section class="card mt-5 max-w-2xl p-5">
    @if ($skor)
        <span class="tag">{{ $skor->simbolSegmen() }} {{ $skor->namaSegmen() }}</span>
        <p class="mt-3 text-sm">{{ $skor->alasanSegmen() }}</p>
        <dl class="mt-4 grid grid-cols-[170px_1fr] gap-y-2 text-sm">
            <dt class="text-slate-500">Pesanan terakhir</dt><dd class="font-semibold">{{ $skor->last_order_at->translatedFormat('d M Y') }}</dd>
            <dt class="text-slate-500">Jumlah pesanan</dt><dd class="font-semibold">{{ $skor->frequency }} pesanan</dd>
            <dt class="text-slate-500">Kategori nilai belanja</dt><dd class="font-semibold">{{ $skor->kategoriBelanja() }}</dd>
            <dt class="text-slate-500">Skor R / F / M</dt><dd class="font-semibold">{{ $skor->r_score }} / {{ $skor->f_score }} / {{ $skor->m_score }}</dd>
            <dt class="text-slate-500">Dihitung</dt><dd class="font-semibold">{{ $skor->calculated_at->translatedFormat('d M Y H:i') }}</dd>
        </dl>
        <div class="mt-4 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm">
            <span class="font-bold">Saran:</span> {{ \App\Models\CustomerRfmScore::PANDUAN[$skor->segment]['saran'] }}
        </div>
    @else
        <p class="text-sm text-slate-500">Pelanggan ini belum memiliki transaksi dengan DP diterima atau lunas pada periode evaluasi, jadi belum dihitung RFM.</p>
    @endif
</section>
@endsection
