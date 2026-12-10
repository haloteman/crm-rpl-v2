@extends('layouts.app')
@section('title', 'Ubah Kontak Pelanggan')
@section('heading', 'Data Pelanggan')

@section('content')
<a href="{{ route('pelanggan.show', $pelanggan) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink"><x-icon name="arrow-left" class="size-3.5" /> Kembali ke profil pelanggan</a>
<p class="eyebrow mt-3">Pelanggan</p>
<h1 class="page-title mt-1">Ubah kontak pelanggan.</h1>
<p class="page-sub">{{ $pelanggan->email }}</p>

<form method="POST" action="{{ route('pelanggan.update', $pelanggan) }}" class="card mt-5 max-w-2xl p-5 sm:p-6">
    @csrf
    <div>
        <label for="name" class="label">Nama lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name', $pelanggan->name) }}" class="field mt-1.5 @error('name') border-lost @enderror">
        @error('name') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-4">
        <label for="phone" class="label">Nomor HP</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $pelanggan->customerProfile->phone) }}" class="field mt-1.5 @error('phone') border-lost @enderror">
        @error('phone') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-4">
        <label for="institution" class="label">Instansi <span class="tag ml-1">Opsional</span></label>
        <input id="institution" name="institution" type="text" value="{{ old('institution', $pelanggan->customerProfile->institution) }}" class="field mt-1.5 @error('institution') border-lost @enderror">
        @error('institution') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('pelanggan.show', $pelanggan) }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-dark">Simpan</button>
    </div>
</form>
@endsection