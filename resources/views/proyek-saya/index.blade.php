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

<div class="grid-2 celah-20 rata-atas">
    @forelse ($proyek as $item)
        @php $sisa = $item->sisaHari(); $selesai = $item->status->code == 'selesai'; @endphp
        <section class="kartu kartu-angka">
            <div class="baris celah-8 boleh-turun">
                <span class="kode">{{ $item->order->order_code }}</span>
                <span class="lencana lencana-biru">{{ $item->status->label }}</span>
                @if (! $selesai && $sisa < 0)
                    <span class="lencana lencana-merah">Terlambat {{ abs($sisa) }} hari</span>
                @elseif (! $selesai && $sisa <= 3)
                    <span class="lencana lencana-kuning">Mendekati tenggat</span>
                @endif
            </div>
            <h2 class="atas-4 ukuran-20">{{ $item->order->title }}</h2>
            <p class="teks-kecil teks-redup">{{ $item->order->service->name }} · Tenggat {{ $item->deadline->translatedFormat('d M Y') }}</p>

            <div class="baris teks-kecil celah-8 atas-12">
                <div class="bar-progres isi-sisa atas-0 bar-progres-tipis">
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
