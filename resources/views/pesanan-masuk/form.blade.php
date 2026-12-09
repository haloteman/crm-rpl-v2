@extends('layouts.app')
@section('title', 'Buat Pesanan atas Nama')
@section('heading', 'Pesanan')

@php
    $daftarMinggu = collect($kapasitasMinggu)->map(fn ($minggu) => [
        'awal' => $minggu['awal_minggu']->toDateString(),
        'akhir' => $minggu['akhir_minggu']->toDateString(),
        'status' => $minggu['status'],
        'label' => $minggu['awal_minggu']->translatedFormat('d M').'–'.$minggu['akhir_minggu']->translatedFormat('d M'),
    ]);
@endphp

@section('content')
<p class="teks-kecil">
    <a href="{{ route('pesanan-masuk.index') }}" class="tautan">Pesanan</a> / Buat pesanan
</p>

<div class="kepala-halaman jarak-atas">
    <div>
        <p class="label-atas">Pesanan atas nama pelanggan</p>
        <h1 class="judul-halaman">Buat pesanan.</h1>
        <p class="sub-judul">Untuk pelanggan terdaftar yang memesan lewat WhatsApp atau datang langsung. Pesanan ditandai "Dibuat Admin".</p>
    </div>
</div>

<form method="POST" action="{{ route('pesanan-masuk.store') }}" class="kartu kartu-isi kartu-sempit">
    @csrf

    <div class="kelompok-isian">
        <label for="customer_id" class="label">Pelanggan</label>
        <select id="customer_id" name="customer_id" class="input @error('customer_id') salah @enderror">
            <option value="">Pilih pelanggan</option>
            @foreach ($pelanggan as $orang)
                <option value="{{ $orang->id }}" @selected(old('customer_id') == $orang->id)>
                    {{ $orang->name }} · {{ $orang->customerProfile->phone }}
                </option>
            @endforeach
        </select>
        @error('customer_id') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="service_id" class="label">Layanan</label>
        <select id="service_id" name="service_id" class="input @error('service_id') salah @enderror">
            <option value="">Pilih layanan</option>
            @foreach ($semuaLayanan as $layanan)
                <option value="{{ $layanan->id }}" @selected(old('service_id') == $layanan->id)>{{ $layanan->name }}</option>
            @endforeach
        </select>
        @error('service_id') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="title" class="label">Judul Proyek</label>
        <input id="title" name="title" type="text" value="{{ old('title') }}" class="input @error('title') salah @enderror">
        @error('title') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <div class="kelompok-isian">
        <label for="description" class="label">Deskripsi Kebutuhan</label>
        <textarea id="description" name="description" rows="5" class="input @error('description') salah @enderror">{{ old('description') }}</textarea>
        @error('description') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <script>
        const daftarMinggu = @json($daftarMinggu);
    </script>

    <div class="grid-2" style="gap: 16px; align-items: start;">
        <div class="kelompok-isian">
            <label for="expected_deadline" class="label">Tenggat yang Diharapkan</label>
            <input id="expected_deadline" name="expected_deadline" type="date" value="{{ old('expected_deadline') }}"
                   oninput="cekKapasitas(this, daftarMinggu)" class="input @error('expected_deadline') salah @enderror">
            @error('expected_deadline') <p class="pesan-salah">{{ $message }}</p> @enderror
            <p id="peringatan-kapasitas" class="kotak-pesan latar-kuning-muda teks-kecil sembunyi" style="margin: 8px 0 0; color: var(--tinta);">
                <span>Minggu <span id="minggu-label"></span> <b id="minggu-status"></b>.</span>
            </p>
        </div>
        <div class="kelompok-isian">
            <label for="budget_estimate" class="label">Perkiraan Anggaran <span class="teks-opsional">(opsional)</span></label>
            <input id="budget_estimate" name="budget_estimate" type="number" min="0" value="{{ old('budget_estimate') }}" class="input @error('budget_estimate') salah @enderror">
            @error('budget_estimate') <p class="pesan-salah">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="aksi-form">
        <a href="{{ route('pesanan-masuk.index') }}" class="tombol">Batal</a>
        <button type="submit" class="tombol tombol-utama">Buat Pesanan</button>
    </div>
</form>
@endsection
