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

<form method="GET" action="{{ route('rekap.index') }}" class="baris" style="align-items: flex-end; flex-wrap: wrap;">
    <div>
        <label for="tahun" class="label">Tahun</label>
        <input type="number" id="tahun" name="tahun" value="{{ $tahun }}" class="input" style="width: 112px;">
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

<div class="grid-2 jarak-atas-besar" style="gap: 20px; align-items: start;">
    <section class="kartu kartu-angka">
        <h2 style="font-size: 18px;">Per pihak</h2>
        <table class="tabel tabel-rapat jarak-atas">
            <tbody>
                @forelse ($perPihak as $baris)
                    <tr>
                        <td style="padding-left: 0;">{{ $baris['pihak']->label }}</td>
                        <td class="kanan tebal" style="padding-right: 0;">Rp{{ number_format($baris['total'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td class="teks-redup" style="padding-left: 0;">Belum ada proyek yang dihitung pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="kartu kartu-angka">
        <h2 style="font-size: 18px;">Kas operasional</h2>
        <p class="teks-kecil teks-redup" style="margin-top: 4px;">Disisihkan dari bagian perusahaan / Owner.</p>
        <dl class="daftar-detail daftar-detail-rapat" style="grid-template-columns: 1fr auto;">
            <dt style="color: var(--tinta);">Kas operasional ({{ $persenKas ?? 0 }}%)</dt><dd class="tebal">Rp{{ number_format($kasOperasional, 0, ',', '.') }}</dd>
            <dt style="color: var(--tinta);">Sisa untuk Owner</dt><dd class="tebal">Rp{{ number_format($sisaOwner, 0, ',', '.') }}</dd>
        </dl>
        @can('revenue.manage')
            <form method="POST" action="{{ route('rekap.kas') }}" class="baris garis-atas" style="align-items: flex-end; gap: 8px; padding-top: 16px; margin-top: 16px;">
                @csrf
                <div>
                    <label for="operating_cash_percent" class="label">Persentase kas (%)</label>
                    <input type="number" id="operating_cash_percent" name="operating_cash_percent" min="0" max="100" step="0.01" value="{{ old('operating_cash_percent', $persenKas) }}" class="input" style="width: 112px;">
                </div>
                <button type="submit" class="tombol tombol-gelap">Simpan</button>
            </form>
            @error('operating_cash_percent') <p class="pesan-salah">{{ $message }}</p> @enderror
        @endcan
    </section>
</div>

<section class="kartu kartu-angka jarak-atas-besar">
    <h2 style="font-size: 18px;">Bagian per desainer</h2>
    {{-- klik nama desainer untuk membuka daftar proyeknya --}}
    @forelse ($perDesainer as $baris)
        <details class="kotak-transaksi teks-kecil" style="margin-top: 12px;">
            <summary class="baris-antara tebal" style="cursor: pointer;">
                <span>{{ $baris['desainer']?->name ?? 'Tanpa desainer' }} · {{ $baris['jumlah_proyek'] }} proyek</span>
                <span>Rp{{ number_format($baris['total'], 0, ',', '.') }}</span>
            </summary>
            <ul style="margin-top: 8px; font-size: 12px;">
                @foreach ($baris['proyek'] as $bagian)
                    <li class="baris-antara" style="margin-bottom: 4px;">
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
