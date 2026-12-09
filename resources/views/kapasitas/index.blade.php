@extends('layouts.app')
@section('title', 'Kapasitas Mingguan')
@section('heading', 'Kapasitas Mingguan')

@php
    $warna = ['available' => 'lencana-hijau', 'almost_full' => 'lencana-kuning', 'full' => 'lencana-merah'];
    $teks = ['available' => 'Masih longgar', 'almost_full' => 'Hampir penuh', 'full' => 'Penuh'];
    $sekarang = $riwayat->first();
@endphp

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Layanan dan Proyek</p>
        <h1 class="judul-halaman">Kapasitas layanan per minggu.</h1>
        <p class="sub-judul" style="max-width: 672px;">Batas jumlah pesanan aktif yang dapat dikerjakan dalam satu minggu (Senin sampai Minggu). Angka ini dipakai di daftar pesanan, di website, dan saat memutuskan menolak pesanan.</p>
    </div>
</div>

<div class="grid-2" style="gap: 20px; align-items: start;">
    <form method="POST" action="{{ route('kapasitas.simpan') }}" class="kartu kartu-angka">
        @csrf
        <h2 style="font-size: 18px; margin-bottom: 12px;">Atur kapasitas</h2>

        <div class="grid-2" style="gap: 16px; align-items: start;">
            <div class="kelompok-isian">
                <label for="capacity_per_week" class="label">Pesanan aktif per minggu</label>
                <input type="number" id="capacity_per_week" name="capacity_per_week" min="1" value="{{ old('capacity_per_week', $sekarang?->capacity_per_week) }}" class="input @error('capacity_per_week') salah @enderror">
                @error('capacity_per_week') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>
            <div class="kelompok-isian">
                <label for="warning_threshold_percent" class="label">Batas "hampir penuh" (%)</label>
                <input type="number" id="warning_threshold_percent" name="warning_threshold_percent" min="1" max="100" value="{{ old('warning_threshold_percent', $sekarang?->warning_threshold_percent ?? 90) }}" class="input @error('warning_threshold_percent') salah @enderror">
                @error('warning_threshold_percent') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="kelompok-isian">
            <label for="effective_from" class="label">Berlaku mulai</label>
            <input type="date" id="effective_from" name="effective_from" value="{{ old('effective_from', now()->toDateString()) }}" class="input @error('effective_from') salah @enderror">
            @error('effective_from') <p class="pesan-salah">{{ $message }}</p> @enderror
        </div>
        <div class="kelompok-isian">
            <label for="note" class="label">Catatan <span class="teks-opsional">(opsional)</span></label>
            <input type="text" id="note" name="note" value="{{ old('note') }}" class="input @error('note') salah @enderror">
            @error('note') <p class="pesan-salah">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="tombol tombol-gelap">Simpan</button>
    </form>

    <section class="kartu kartu-angka">
        <h2 style="font-size: 18px;">Minggu ini</h2>
        <p class="teks-kecil teks-redup">{{ $mingguIni['awal_minggu']->translatedFormat('d M') }}–{{ $mingguIni['akhir_minggu']->translatedFormat('d M Y') }}</p>
        <div class="angka-ringkasan" style="font-size: 48px;">{{ $mingguIni['terisi'] }}<span style="font-size: 18px;">/{{ $mingguIni['kapasitas'] }}</span></div>
        <span class="lencana {{ $warna[$mingguIni['status']] }}">{{ $teks[$mingguIni['status']] }}, sisa {{ $mingguIni['sisa'] }} slot</span>
        <p class="kotak-pesan latar-lime-muda teks-kecil jarak-atas" style="margin-bottom: 0;">
            <span><b>Cara menghitung terisi.</b> Pesanan dengan tenggat di minggu itu. Pesanan Ditolak dan Dibatalkan tidak dihitung.</span>
        </p>
    </section>
</div>

<section class="kartu jarak-atas-besar">
    <h2 class="judul-kartu-kecil">Riwayat perubahan kapasitas</h2>
    <div class="gulir-samping">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Berlaku mulai</th>
                    <th>Kapasitas</th>
                    <th>Batas peringatan</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $item)
                    <tr>
                        <td class="kode">{{ $item->effective_from->translatedFormat('d M Y') }}</td>
                        <td class="tebal">{{ $item->capacity_per_week }} pesanan</td>
                        <td>{{ $item->warning_threshold_percent }}%</td>
                        <td class="teks-redup">{{ $item->note ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="tabel-kosong">Kapasitas belum pernah diatur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
