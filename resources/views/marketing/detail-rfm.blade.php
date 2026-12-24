@extends('layouts.app')
@section('title', 'Detail RFM '.$pelanggan->name)
@section('heading', 'Segmentasi RFM')

@section('content')
<a href="{{ route('segmentasi.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink"><x-icon name="arrow-left" class="size-3.5" /> Kembali ke segmentasi</a>

<div class="mt-4 flex flex-wrap items-center gap-4">
    <x-avatar :nama="$pelanggan->name" class="size-16! text-lg!" />
    <div class="min-w-0 flex-1">
        <p class="eyebrow">Detail RFM</p>
        <h1 class="page-title">{{ $pelanggan->name }}</h1>
        @if ($skor) <span class="tag bg-lime">{{ $skor->simbolSegmen() }} {{ $skor->namaSegmen() }}</span> @endif
    </div>
    @can('customer.view')
        <a href="{{ route('pelanggan.show', $pelanggan) }}" class="btn-outline">Lihat profil pelanggan</a>
    @endcan
</div>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[360px_minmax(0,1fr)]">
    <div class="space-y-5">
        <section class="card overflow-hidden">
            @if ($skor)
                <div class="divide-y divide-line">
                    @foreach (['Recency' => [$skor->r_score, 'Terakhir '.$skor->last_order_at->translatedFormat('d M Y')], 'Frequency' => [$skor->f_score, $skor->frequency.' pesanan'], 'Monetary' => [$skor->m_score, 'Belanja '.mb_strtolower($skor->kategoriBelanja())]] as $nama => [$nilai, $keterangan])
                        <div class="px-5 py-4">
                            <div class="flex items-baseline justify-between gap-2">
                                <p class="text-sm font-bold">{{ $nama }}</p>
                                <p class="font-display text-2xl font-extrabold">{{ $nilai }}<span class="text-sm text-slate-400">/5</span></p>
                            </div>
                            <div class="mt-1 grid grid-cols-5 gap-1">
                                @for ($i = 1; $i <= 5; $i++) <span class="h-3 rounded-full border-2 border-ink {{ $i <= $nilai ? 'bg-violet' : 'bg-white' }}"></span> @endfor
                            </div>
                            <p class="mt-1 text-xs text-slate-500">{{ $keterangan }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="border-t-2 border-ink bg-lime-tint px-5 py-4 text-sm">
                    <p>{{ $skor->alasanSegmen() }}</p>
                    <p class="mt-2"><strong>Saran:</strong> {{ \App\Models\CustomerRfmScore::PANDUAN[$skor->segment]['saran'] }}</p>
                    <p class="mt-2 text-xs text-slate-500">Dihitung {{ $skor->calculated_at->translatedFormat('d M Y, H:i') }}</p>
                </div>
            @else
                <p class="p-5 text-sm text-slate-600">Pelanggan ini belum memiliki transaksi dengan DP diterima atau lunas pada periode evaluasi, jadi belum dihitung RFM.</p>
            @endif
        </section>
    </div>

    <section class="card overflow-hidden">
        <div class="border-b border-line p-5">
            <h2 class="font-display text-xl font-extrabold">Riwayat promo</h2>
            <form method="GET" action="{{ route('segmentasi.show', $pelanggan) }}" class="mt-3 flex flex-wrap items-end gap-3">
                <div class="min-w-40 flex-1">
                    <label for="template" class="label">Template</label>
                    <select id="template" name="template" class="field mt-1.5">
                        <option value="">Semua template</option>
                        @foreach ($templates as $pilihan)
                            <option value="{{ $pilihan->id }}" @selected(request('template') == $pilihan->id)>{{ $pilihan->title }}{{ $pilihan->trashed() ? ' (dihapus)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label for="dari" class="label">Dari tanggal</label><input id="dari" name="dari" type="date" value="{{ request('dari') }}" class="field mt-1.5"></div>
                <div><label for="sampai" class="label">Sampai tanggal</label><input id="sampai" name="sampai" type="date" value="{{ request('sampai') }}" class="field mt-1.5"></div>
                <button class="btn-dark">Terapkan</button>
                @if (request()->hasAny(['template', 'dari', 'sampai']))
                    <a href="{{ route('segmentasi.show', $pelanggan) }}" class="btn-outline">Reset</a>
                @endif
            </form>
        </div>
        <div class="max-h-[520px] overflow-y-auto p-5">
            @forelse ($riwayatPromo as $kirim)
                <div class="relative border-l-2 border-ink pb-5 pl-5 last:pb-0">
                    <span class="absolute -left-[7px] top-1 size-3 rounded-full border-2 border-ink bg-lime"></span>
                    <p class="text-xs text-slate-500">{{ $kirim->sent_at?->translatedFormat('d M Y, H:i') ?? 'Belum terkirim' }} · {{ $kirim->sender?->name ?? 'Otomatis' }}</p>
                    <p class="font-bold">{{ $kirim->template->title }} @if ($kirim->template->trashed()) <span class="text-xs font-normal text-slate-500">(dihapus)</span> @endif</p>
                    <span class="tag mt-1">{{ \App\Models\CustomerRfmScore::SIMBOL[$kirim->segment] }} {{ \App\Models\CustomerRfmScore::SEGMEN[$kirim->segment] }}</span>
                    @if ($kirim->status === 'gagal') <span class="badge badge-red mt-1">Gagal</span> @elseif ($kirim->status === 'antre') <span class="badge badge-amber mt-1">Antre</span> @endif
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">Belum ada promo yang dikirim ke pelanggan ini.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection