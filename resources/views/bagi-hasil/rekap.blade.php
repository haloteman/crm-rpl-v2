@extends('layouts.app')
@section('title', 'Rekap Bagi Hasil')
@section('heading', 'Rekap Bagi Hasil')

@php
    $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Transaksi dan Pendapatan</p>
        <h1 class="judul-halaman">Rekap pembagian hasil.</h1>
        <p class="sub-judul">Total bagian setiap pihak dari proyek yang dihitung pada periode ini.</p>
    </div>
</div>

<form method="GET" action="{{ route('rekap.index') }}" class="baris rata-bawah boleh-turun">
    <div>
        <label for="tahun" class="label">Tahun</label>
        <input type="number" id="tahun" name="tahun" value="{{ $tahun }}" class="input lebar-112">
    </div>
    <div>
        <label for="bulan" class="label">Bulan</label>
        <select id="bulan" name="bulan" class="input">
            <option value="">Setahun penuh</option>
            @foreach ($namaBulan as $angka => $nama)
                <option value="{{ $angka }}" @selected($bulan == $angka)>{{ $nama }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="tombol">Tampilkan</button>
</form>

<div class="grid-2 jarak-atas-besar celah-20 rata-atas">
    <section class="kartu kartu-angka">
        <h2 class="ukuran-18">Per pihak</h2>
        <table class="tabel tabel-rapat jarak-atas">
            <tbody>
                @forelse ($perPihak as $baris)
                    <tr>
                        <td class="tanpa-padding-kiri">{{ $baris['pihak']->label }}</td>
                        <td class="kanan tebal tanpa-padding-kanan">Rp{{ number_format($baris['total'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td class="teks-redup tanpa-padding-kiri">Belum ada proyek yang dihitung pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="kartu kartu-angka">
        <h2 class="ukuran-18">Kas operasional</h2>
        <p class="teks-kecil teks-redup atas-4">Disisihkan dari bagian perusahaan / Owner.</p>
        <dl class="daftar-detail daftar-detail-rapat kolom-angka">
            <dt class="warna-tinta">Kas operasional ({{ $persenKas ?? 0 }}%)</dt><dd class="tebal">Rp{{ number_format($kasOperasional, 0, ',', '.') }}</dd>
            <dt class="warna-tinta">Sisa untuk Owner</dt><dd class="tebal">Rp{{ number_format($sisaOwner, 0, ',', '.') }}</dd>
        </dl>
        @can('revenue.manage')
            <form method="POST" action="{{ route('rekap.kas') }}" class="baris garis-atas rata-bawah celah-8 atas-16 dalam-atas-16">
                @csrf
                <div>
                    <label for="operating_cash_percent" class="label">Persentase kas (%)</label>
                    <input type="number" id="operating_cash_percent" name="operating_cash_percent" min="0" max="100" step="0.01" value="{{ old('operating_cash_percent', $persenKas) }}" class="input lebar-112">
                </div>
                <button type="submit" class="tombol tombol-gelap">Simpan</button>
            </form>
            @error('operating_cash_percent') <p class="pesan-salah">{{ $message }}</p> @enderror
        @endcan
    </section>
</div>

<section class="kartu kartu-angka jarak-atas-besar">
    <h2 class="ukuran-18">Bagian per desainer</h2>
    {{-- klik nama desainer untuk membuka daftar proyeknya --}}
    @forelse ($perDesainer as $baris)
        <details class="kotak-transaksi teks-kecil atas-12">
            <summary class="baris-antara tebal bisa-diklik">
                <span>{{ $baris['desainer']?->name ?? 'Tanpa desainer' }} · {{ $baris['jumlah_proyek'] }} proyek</span>
                <span>Rp{{ number_format($baris['total'], 0, ',', '.') }}</span>
            </summary>
            <ul class="atas-8 ukuran-12">
                @foreach ($baris['proyek'] as $bagian)
                    <li class="baris-antara bawah-4">
                        <span><span class="kode">{{ $bagian->settlement->project->order->order_code }}</span> {{ $bagian->settlement->project->order->title }}</span>
                        <span>Rp{{ number_format($bagian->amount, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        </details>
    @empty
        <p class="teks-kecil teks-redup jarak-atas">Belum ada bagian desainer pada periode ini.</p>
    @endforelse
</section>
@endsection
