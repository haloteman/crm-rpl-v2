@extends('layouts.app')
@section('title', $layanan->exists ? 'Ubah Layanan' : 'Tambah Layanan')
@section('heading', 'Katalog Layanan')

@section('content')
<a href="{{ route('katalog.index') }}" class="tautan-balik">
    <x-icon name="arrow-left" class="ikon ikon-kecil" /> Kembali ke katalog layanan
</a>

<div class="kepala-halaman">
    <h1 class="judul-halaman">{{ $layanan->exists ? 'Ubah Layanan' : 'Tambah Layanan' }}</h1>
</div>

<form method="POST" action="{{ $layanan->exists ? route('katalog.update', $layanan) : route('katalog.store') }}" class="kartu kartu-isi kartu-sempit">
    @csrf

    <div class="kelompok-isian">
        <label for="name" class="label">Nama Layanan</label>
        <input id="name" name="name" type="text" value="{{ old('name', $layanan->name) }}"
               class="input @error('name') salah @enderror">
        @error('name') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="short_description" class="label">Deskripsi Singkat</label>
        <input id="short_description" name="short_description" type="text" value="{{ old('short_description', $layanan->short_description) }}"
               class="input @error('short_description') salah @enderror">
        @error('short_description') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <div class="kelompok-isian">
        <label for="description" class="label">Deskripsi Lengkap <span class="teks-opsional">(opsional)</span></label>
        <textarea id="description" name="description" rows="4" class="input">{{ old('description', $layanan->description) }}</textarea>
    </div>

    <div class="kelompok-isian">
        <label for="workflow_steps" class="label">Alur Pengerjaan <span class="teks-opsional">(satu langkah per baris)</span></label>
        <textarea id="workflow_steps" name="workflow_steps" rows="5" class="input">{{ old('workflow_steps', implode("\n", $layanan->workflow_steps ?? [])) }}</textarea>
    </div>

    <label class="centang">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $layanan->is_active))>
        Tampilkan di website
    </label>

    <div class="aksi-form">
        <a href="{{ route('katalog.index') }}" class="tombol">Batal</a>
        <button type="submit" class="tombol tombol-utama">Simpan</button>
    </div>
</form>
@endsection
