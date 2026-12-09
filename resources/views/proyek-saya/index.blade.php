@extends('layouts.app')
@section('title', 'Proyek Saya')
@section('heading', 'Proyek Saya')

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Proyek Saya</p>
        <h1 class="judul-halaman">Proyek yang kamu kerjakan.</h1>
        <p class="sub-judul">Urut dari tenggat terdekat. Perbarui progres supaya customer bisa memantau.</p>
    </div>
</div>

<div class="grid-2" style="gap: 20px; align-items: start;">
    @forelse ($proyek as $item)
        @php $sisa = $item->sisaHari(); $selesai = $item->status->code == 'selesai'; @endphp
        <section class="kartu kartu-angka">
            <div class="baris" style="gap: 8px; flex-wrap: wrap;">
                <span class="kode">{{ $item->order->order_code }}</span>
                <span class="lencana lencana-biru">{{ $item->status->label }}</span>
                @if (! $selesai && $sisa < 0)
                    <span class="lencana lencana-merah">Terlambat {{ abs($sisa) }} hari</span>
                @elseif (! $selesai && $sisa <= 3)
                    <span class="lencana lencana-kuning">Mendekati tenggat</span>
                @endif
            </div>
            <h2 style="margin-top: 4px; font-size: 20px;">{{ $item->order->title }}</h2>
            <p class="teks-kecil teks-redup">{{ $item->order->service->name }} · Tenggat {{ $item->deadline->translatedFormat('d M Y') }}</p>

            <div class="baris teks-kecil" style="gap: 8px; margin-top: 12px;">
                <div class="bar-progres" style="flex: 1; height: 10px; margin-top: 0;">
                    <div style="width: {{ $item->progress_percentage }}%"></div>
                </div>
                <span class="tebal">{{ $item->progress_percentage }}%</span>
            </div>

            <a href="{{ route('proyek-saya.show', $item) }}" class="tombol jarak-atas">Buka proyek</a>
        </section>
    @empty
        <p class="kartu kartu-isi teks-tengah teks-redup">Belum ada proyek yang ditugaskan ke kamu.</p>
    @endforelse
</div>
@endsection
