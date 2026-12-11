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

<section class="card mt-5">
    <div class="border-b border-line p-5">
        <h2 class="font-display text-xl font-extrabold">Riwayat promo</h2>
        <form method="GET" action="{{ route('segmentasi.show', $pelanggan) }}" class="mt-3 flex flex-wrap items-end gap-3">
            <div>
                <label for="template" class="label">Template</label>
                <select id="template" name="template" class="field mt-1.5">
                    <option value="">Semua template</option>
                    @foreach ($templates as $pilihan)
                        <option value="{{ $pilihan->id }}" @selected(request('template') == $pilihan->id)>{{ $pilihan->title }}{{ $pilihan->trashed() ? ' (dihapus)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="dari" class="label">Dari tanggal</label>
                <input id="dari" name="dari" type="date" value="{{ request('dari') }}" class="field mt-1.5">
            </div>
            <div>
                <label for="sampai" class="label">Sampai tanggal</label>
                <input id="sampai" name="sampai" type="date" value="{{ request('sampai') }}" class="field mt-1.5">
            </div>
            <button class="btn-dark">Filter</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 text-left">Waktu kirim</th>
                    <th class="px-5 py-3 text-left">Template</th>
                    <th class="px-5 py-3 text-left">Segmen saat dikirim</th>
                    <th class="px-5 py-3 text-left">Dikirim oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPromo as $kirim)
                    <tr class="border-t border-line">
                        <td class="px-5 py-3">{{ $kirim->sent_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="px-5 py-3 font-semibold">{{ $kirim->template->title }}</td>
                        <td class="px-5 py-3">{{ \App\Models\CustomerRfmScore::SEGMEN[$kirim->segment] }}</td>
                        <td class="px-5 py-3">{{ $kirim->sender->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada promo yang dikirim ke pelanggan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
