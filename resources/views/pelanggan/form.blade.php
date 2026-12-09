@extends('layouts.app')
@section('title', 'Ubah Kontak Pelanggan')
@section('heading', 'Data Pelanggan')

@section('content')
<a href="{{ route('pelanggan.index') }}" class="tautan-balik">
    <x-icon name="arrow-left" class="ikon ikon-kecil" /> Kembali ke pelanggan
</a>

<div class="kepala-halaman">
    <div>
        <p class="label-atas">Pelanggan</p>
        <h1 class="judul-halaman">Ubah Kontak Pelanggan</h1>
        <p class="sub-judul">{{ $pelanggan->email }}</p>
    </div>
</div>

<form method="POST" action="{{ route('pelanggan.update', $pelanggan) }}" class="kartu kartu-isi kartu-sempit">
    @csrf

    <div class="kelompok-isian">
        <label for="name" class="label">Nama Lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name', $pelanggan->name) }}"
               class="input @error('name') salah @enderror">
        @error('name') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="phone" class="label">Nomor HP</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $pelanggan->customerProfile->phone) }}"
               class="input @error('phone') salah @enderror">
        @error('phone') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="institution" class="label">Instansi <span class="teks-opsional">(opsional)</span></label>
        <input id="institution" name="institution" type="text" value="{{ old('institution', $pelanggan->customerProfile->institution) }}"
               class="input @error('institution') salah @enderror">
        @error('institution') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <div class="aksi-form">
        <a href="{{ route('pelanggan.show', $pelanggan) }}" class="tombol">Batal</a>
        <button type="submit" class="tombol tombol-utama">Simpan</button>
    </div>
</form>
@endsection
