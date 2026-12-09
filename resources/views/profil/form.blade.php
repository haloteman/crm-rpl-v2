@extends('layouts.app')
@section('title', 'Ubah Profil')
@section('heading', 'Profil')

@section('content')
<a href="{{ route('profil.show') }}" class="tautan-balik">
    <x-icon name="arrow-left" class="ikon ikon-kecil" /> Kembali ke profil
</a>

<div class="kepala-halaman">
    <div>
        <h1 class="judul-halaman">Ubah Profil</h1>
        <p class="sub-judul">{{ $user->email }}</p>
    </div>
</div>

<form method="POST" action="{{ route('profil.update') }}" class="kartu kartu-isi kartu-sempit">
    @csrf

    <div class="kelompok-isian">
        <label for="name" class="label">Nama Lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
               class="input @error('name') salah @enderror">
        @error('name') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="phone" class="label">Nomor HP</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->customerProfile->phone) }}"
               class="input @error('phone') salah @enderror">
        @error('phone') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="institution" class="label">Instansi <span class="teks-opsional">(opsional)</span></label>
        <input id="institution" name="institution" type="text" value="{{ old('institution', $user->customerProfile->institution) }}"
               class="input @error('institution') salah @enderror">
        @error('institution') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <div class="aksi-form">
        <a href="{{ route('profil.show') }}" class="tombol">Batal</a>
        <button type="submit" class="tombol tombol-utama">Simpan</button>
    </div>
</form>
@endsection
