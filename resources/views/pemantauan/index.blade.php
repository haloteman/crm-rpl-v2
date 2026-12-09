@extends('layouts.app')
@section('title', 'Semua Proyek')
@section('heading', 'Semua Proyek')

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Semua Proyek</p>
        <h1 class="judul-halaman">Progres seluruh proyek.</h1>
        <p class="sub-judul" style="max-width: 672px;">Pantau status, progres, dan tenggat seluruh proyek. Penanda kuning berarti mendekati tenggat, koral berarti terlambat.</p>
    </div>
</div>

{{-- filter status dan desainer (yang dipilih berwarna gelap) --}}
<div class="baris-filter">
    <span class="judul-filter">Status</span>
    <a href="{{ route('pemantauan.index', ['desainer' => request('desainer')]) }}"
       class="pil-filter {{ request('status') ? '' : 'aktif' }}">Semua</a>
    @foreach ($semuaStatus as $status)
        <a href="{{ route('pemantauan.index', ['status' => $status->code, 'desainer' => request('desainer')]) }}"
           class="pil-filter {{ request('status') === $status->code ? 'aktif' : '' }}">{{ $status->label }}</a>
    @endforeach
</div>
<div class="baris-filter">
    <span class="judul-filter">Desainer</span>
    <a href="{{ route('pemantauan.index', ['status' => request('status')]) }}"
       class="pil-filter {{ request('desainer') ? '' : 'aktif' }}">Semua</a>
    @foreach ($desainer as $orang)
        <a href="{{ route('pemantauan.index', ['status' => request('status'), 'desainer' => $orang->id]) }}"
           class="pil-filter {{ request('desainer') == $orang->id ? 'aktif' : '' }}">{{ $orang->name }}</a>
    @endforeach
</div>

<section class="kartu jarak-atas">
    <div class="gulir-samping">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Layanan</th>
                    <th>Desainer</th>
                    <th>Status</th>
                    <th>Progres</th>
                    <th>Tenggat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($proyek as $item)
                    @php $sisa = $item->sisaHari(); $selesai = $item->status->code == 'selesai'; @endphp
                    <tr>
                        <td class="kode">{{ $item->order->order_code }}</td>
                        <td>
                            <div class="tebal">{{ $item->order->title }}</div>
                            <div class="teks-kecil teks-redup">{{ $item->order->service->name }}</div>
                        </td>
                        <td>
                            @if ($item->designer)
                                <span class="tebal">{{ $item->designer->name }}</span>
                            @else
                                <span class="lencana lencana-abu">Belum ditugaskan</span>
                            @endif
                        </td>
                        <td><span class="lencana lencana-biru">{{ $item->status->label }}</span></td>
                        <td>
                            <div class="baris" style="gap: 8px;">
                                <div class="bar-progres {{ $sisa < 0 && ! $selesai ? 'terlambat' : '' }}" style="width: 96px; height: 10px; margin-top: 0;">
                                    <div style="width: {{ $item->progress_percentage }}%"></div>
                                </div>
                                <span class="tebal">{{ $item->progress_percentage }}%</span>
                            </div>
                        </td>
                        <td>
                            <div>{{ $item->deadline->translatedFormat('d M Y') }}</div>
                            @if ($selesai)
                                <div class="teks-kecil teks-redup">Selesai</div>
                            @elseif ($sisa < 0)
                                <span class="lencana lencana-merah">Terlambat {{ abs($sisa) }} hari</span>
                            @elseif ($sisa <= 3)
                                <span class="lencana lencana-kuning">Mendekati tenggat, {{ $sisa }} hari lagi</span>
                            @else
                                <div class="teks-kecil teks-redup">{{ $sisa }} hari lagi</div>
                            @endif
                        </td>
                        <td><a href="{{ route('pemantauan.show', $item) }}" class="tombol tombol-kecil">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="tabel-kosong">Tidak ada proyek yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="halaman-nomor">
        <span>Menampilkan {{ $proyek->firstItem() ?? 0 }}–{{ $proyek->lastItem() ?? 0 }} dari {{ $proyek->total() }} proyek</span>
        {{ $proyek->links() }}
    </div>
</section>
@endsection
