@extends('layouts.app')
@section('title', 'Detail RFM '.$pelanggan->name)
@section('heading', 'Segmentasi RFM')

@section('content')
<nav class="text-sm"><a href="{{ route('segmentasi.index') }}" class="font-bold text-violet underline underline-offset-4">Segmentasi RFM</a> <span class="text-slate-500">/ Detail RFM</span></nav>
<p class="eyebrow mt-3">Detail RFM</p>
<h1 class="page-title mt-1">{{ $pelanggan->name }}</h1>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_360px]">
    <section class="card">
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
                <button class="btn-dark">Terapkan</button>
                @if (request()->hasAny(['template', 'dari', 'sampai']))
                    <a href="{{ route('segmentasi.show', $pelanggan) }}" class="btn-outline">Reset</a>
                @endif
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="block w-full text-left text-sm md:table">
                <thead class="table-head">
                    <tr>
                        <th class="px-5 py-3 font-medium">Waktu kirim</th>
                        <th class="px-5 py-3 font-medium">Template</th>
                        <th class="px-5 py-3 font-medium">Segmen saat dikirim</th>
                        <th class="px-5 py-3 font-medium">Dikirim oleh</th>
                    </tr>
                </thead>
                <tbody class="block md:table-row-group">
                    @forelse ($riwayatPromo as $kirim)
                        <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                            <td class="block text-slate-500 md:table-cell md:px-5 md:py-3">{{ $kirim->sent_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="block py-1 font-semibold md:table-cell md:px-5 md:py-3">{{ $kirim->template->title }} @if ($kirim->template->trashed()) <span class="text-xs font-normal text-slate-500">(dihapus)</span> @endif</td>
                            <td class="block py-1 md:table-cell md:px-5 md:py-3"><span class="tag">{{ \App\Models\CustomerRfmScore::SIMBOL[$kirim->segment] }} {{ \App\Models\CustomerRfmScore::SEGMEN[$kirim->segment] }}</span></td>
                            <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $kirim->sender->name }}</td>
                        </tr>
                    @empty
                        <tr class="block border-t md:table-row"><td colspan="4" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada promo yang dikirim ke pelanggan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="space-y-5">
        <section class="card p-5">
            @if ($skor)
                <span class="tag bg-lime">{{ $skor->simbolSegmen() }} {{ $skor->namaSegmen() }}</span>
                <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                    @foreach (['R' => $skor->r_score, 'F' => $skor->f_score, 'M' => $skor->m_score] as $huruf => $nilai)
                        <div class="rounded-xl border-2 border-ink p-3">
                            <p class="text-xs font-bold text-slate-500">{{ $huruf }}</p>
                            <p class="font-display text-3xl font-extrabold">{{ $nilai }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-sm">{{ $skor->alasanSegmen() }}</p>
                <dl class="mt-4 grid grid-cols-[150px_1fr] gap-y-2 border-t border-line pt-4 text-sm">
                    <dt class="text-slate-500">Pesanan terakhir</dt><dd class="font-semibold">{{ $skor->last_order_at->translatedFormat('d M Y') }}</dd>
                    <dt class="text-slate-500">Jumlah pesanan</dt><dd class="font-semibold">{{ $skor->frequency }} pesanan</dd>
                    <dt class="text-slate-500">Nilai belanja</dt><dd class="font-semibold">{{ $skor->kategoriBelanja() }}</dd>
                    <dt class="text-slate-500">Dihitung</dt><dd class="font-semibold">{{ $skor->calculated_at->translatedFormat('d M Y, H:i') }}</dd>
                </dl>
            @else
                <p class="text-sm text-slate-600">Pelanggan ini belum memiliki transaksi dengan DP diterima atau lunas pada periode evaluasi, jadi belum dihitung RFM.</p>
            @endif
            @can('customer.view')
                <a href="{{ route('pelanggan.show', $pelanggan) }}" class="btn-outline mt-4 w-full">Lihat profil pelanggan</a>
            @endcan
        </section>
        @if ($skor)
            <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm">
                <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
                <p><strong>Saran:</strong> {{ \App\Models\CustomerRfmScore::PANDUAN[$skor->segment]['saran'] }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
