@extends('layouts.app')
@section('title', 'Skema Bagi Hasil')
@section('heading', 'Skema Bagi Hasil')

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Transaksi dan Pendapatan</p>
        <h1 class="judul-halaman">Skema pembagian hasil.</h1>
        <p class="sub-judul" style="max-width: 672px;">Persentase pendapatan bersih untuk setiap pihak. Setiap perubahan disimpan sebagai versi baru, proyek yang sudah dihitung tidak ikut berubah.</p>
    </div>
</div>

@php
    // persen awal tiap pihak: dari isian sebelumnya, atau dari skema yang sedang aktif
    $persenAwal = $pihak->mapWithKeys(fn ($p) => [$p->id => old('persen.'.$p->id, $skemaAktif?->items->firstWhere('party_id', $p->id)?->percent ?? 0)]);
    $totalAwal = $persenAwal->sum();
@endphp

<div class="grid-2" style="gap: 20px; align-items: start;">
    <form method="POST" action="{{ route('skema.simpan') }}" class="kartu kartu-angka">
        @csrf
        <h2 style="font-size: 18px; margin-bottom: 16px;">Atur skema baru</h2>

        <div class="kelompok-isian">
            <label for="label" class="label">Nama skema</label>
            <input type="text" id="label" name="label" value="{{ old('label') }}" placeholder="Contoh: Skema 2027" class="input">
            @error('label') <p class="pesan-salah">{{ $message }}</p> @enderror
        </div>

        <div class="kelompok-isian">
            <label for="effective_from" class="label">Berlaku mulai</label>
            <input type="date" id="effective_from" name="effective_from" value="{{ old('effective_from', now()->toDateString()) }}" class="input">
            @error('effective_from') <p class="pesan-salah">{{ $message }}</p> @enderror
        </div>

        {{-- setiap angka diubah, total di bawah dihitung ulang --}}
        @foreach ($pihak as $p)
            <label class="baris teks-kecil" style="margin-bottom: 8px;">
                <span class="tebal" style="flex: 1;">{{ $p->label }}</span>
                <input type="number" name="persen[{{ $p->id }}]" min="0" max="100" step="0.01" value="{{ $persenAwal[$p->id] }}"
                       oninput="hitungTotalPersen()" class="input input-persen" style="width: 112px;">
                <span>%</span>
            </label>
        @endforeach
        <p id="total-persen" class="teks-kecil tebal jarak-atas {{ $totalAwal == 100 ? '' : 'teks-merah' }}">Total: <span>{{ $totalAwal }}</span>%</p>
        @error('persen') <p class="pesan-salah">{{ $message }}</p> @enderror
        @error('persen.*') <p class="pesan-salah">{{ $message }}</p> @enderror

        <button type="submit" class="tombol tombol-gelap jarak-atas">Simpan skema</button>
    </form>

    <section class="kartu kartu-angka">
        <h2 style="font-size: 18px;">Riwayat skema</h2>
        @forelse ($riwayat as $skema)
            <div class="kotak-transaksi teks-kecil {{ $skema->is_active ? 'latar-lime-muda' : '' }}" style="margin-top: 12px;">
                <div class="baris" style="gap: 8px;">
                    <span class="tebal">{{ $skema->label }}</span>
                    @if ($skema->is_active)
                        <span class="lencana lencana-hijau">Aktif</span>
                    @endif
                    <span class="teks-redup" style="margin-left: auto; font-size: 12px;">mulai {{ $skema->effective_from->translatedFormat('d M Y') }}</span>
                </div>
                <ul class="grid-2" style="gap: 0 16px; margin-top: 8px; font-size: 12px;">
                    @foreach ($skema->items as $item)
                        <li class="baris-antara"><span>{{ $item->party->label }}</span><b>{{ $item->percent }}%</b></li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="teks-kecil teks-redup jarak-atas">Belum ada skema.</p>
        @endforelse
    </section>
</div>
@endsection
