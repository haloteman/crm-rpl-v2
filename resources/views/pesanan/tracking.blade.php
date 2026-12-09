@extends('layouts.app')
@section('title', 'Tracking '.$order->order_code)
@section('heading', 'Tracking Proyek')

@section('content')
<a href="{{ route('pesanan.show', $order) }}" class="tautan-balik">
    <x-icon name="arrow-left" class="ikon ikon-kecil" /> Kembali ke detail pesanan
</a>

<div class="kepala-halaman">
    <div>
        <p class="label-atas">Tracking Proyek</p>
        <h1 class="judul-halaman">Posisi <span class="sorot">pengerjaan.</span></h1>
        <p class="sub-judul">Pantau tahap demi tahap. Pembaruan dari desainer tampil di sini begitu dikirim.</p>
    </div>
</div>

@if (! $order->project)
    <p class="kartu kartu-isi teks-tengah teks-redup">Proyek dibuat setelah DP diterima. Status pesanan sekarang: {{ $order->status->customer_label }}.</p>
@else
    @php $proyek = $order->project; $terbaru = $proyek->progressUpdates->first(); @endphp

    <section class="kartu kartu-angka">
        <div class="baris-antara" style="align-items: flex-start; flex-wrap: wrap;">
            <div>
                <div class="kode">{{ $order->order_code }}</div>
                <h2 style="font-size: 24px;">{{ $order->title }}</h2>
                <div class="teks-kecil teks-redup">{{ $order->service->name }}</div>
            </div>
            <span class="lencana lencana-biru">{{ $order->status->customer_label }}</span>
        </div>
        <div class="baris-antara teks-kecil tebal jarak-atas">
            <span>Progres</span><span>{{ $proyek->progress_percentage }}%</span>
        </div>
        <div class="bar-progres">
            <div style="width: {{ $proyek->progress_percentage }}%"></div>
        </div>
        <p class="teks-kecil" style="margin-top: 12px;">
            Tenggat <b>{{ $proyek->deadline->translatedFormat('d M Y') }}</b>
            @if ($terbaru)
                · Pembaruan terbaru <b>{{ $terbaru->created_at->translatedFormat('d M Y') }}, {{ $terbaru->stage }}</b>
            @endif
        </p>
        @if ($proyek->chat)
            <a href="{{ route('chat.show', $proyek->chat) }}" class="tombol jarak-atas">Chat dengan Desainer</a>
        @endif
    </section>

    @if ($hasilAkhir->isNotEmpty())
        <section class="kartu kartu-angka latar-lime-muda jarak-atas-besar">
            <h2 style="font-size: 18px;">Hasil akhir</h2>
            <div class="baris jarak-atas" style="flex-wrap: wrap; gap: 8px;">
                @foreach ($hasilAkhir as $lampiran)
                    @if ($lampiran->attachment_type == 'file')
                        <a href="{{ route('lampiran.unduh', $lampiran) }}" class="tombol tombol-utama">Unduh {{ $lampiran->original_name }}</a>
                    @else
                        <a href="{{ $lampiran->url_or_path }}" target="_blank" rel="noopener" class="tombol tombol-utama">Buka tautan hasil</a>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    <div class="grid-tracking jarak-atas-besar">
        <section class="kartu kartu-angka">
            <h2 style="font-size: 18px;">Tahap proyek</h2>
            <ol class="garis-waktu">
                @foreach ($timeline as $kejadian)
                    {{-- tenggat yang belum lewat ditandai bulatan putih --}}
                    @php $belum = $kejadian['jenis'] == 'deadline' && $kejadian['waktu']->isFuture(); @endphp
                    <li class="{{ $belum ? 'belum' : '' }}">
                        <div class="tebal">{{ $kejadian['judul'] }}</div>
                        <div class="teks-kecil teks-redup">{{ $kejadian['waktu']->translatedFormat('d M Y') }}</div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="kartu kartu-angka">
            <h2 style="font-size: 18px;">Riwayat pembaruan</h2>
            @forelse ($proyek->progressUpdates as $pembaruan)
                <div class="kotak-pembaruan">
                    <div style="width: 64px; flex-shrink: 0;">
                        <div class="angka-ringkasan" style="margin-top: 0; font-size: 24px;">{{ $pembaruan->percentage }}%</div>
                        <div class="teks-kecil teks-redup">{{ $pembaruan->created_at->translatedFormat('d M') }}</div>
                    </div>
                    <div class="teks-kecil">
                        <div class="tebal">{{ $pembaruan->stage }}</div>
                        @if ($pembaruan->note)
                            <p class="teks-redup">{{ $pembaruan->note }}</p>
                        @endif
                        <div class="baris" style="flex-wrap: wrap; gap: 8px; margin-top: 4px;">
                            @foreach ($pembaruan->attachments as $lampiran)
                                @if ($lampiran->attachment_type == 'file')
                                    <a href="{{ route('lampiran.unduh', $lampiran) }}" class="lencana lencana-abu">{{ $lampiran->original_name }}</a>
                                @else
                                    <a href="{{ $lampiran->url_or_path }}" target="_blank" rel="noopener" class="lencana lencana-abu">Tautan pratinjau</a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <p class="teks-kecil teks-redup jarak-atas">Belum ada pembaruan dari desainer.</p>
            @endforelse
        </section>
    </div>
@endif
@endsection
