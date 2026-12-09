@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')
<p class="label-atas">Panel pelanggan</p>
<h1 class="judul-kartu">Buat password baru</h1>

<form method="POST" action="{{ route('password.store') }}" novalidate class="jarak-atas-besar">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ old('email', $email) }}">

    @error('email')
        <div class="kotak-pesan pesan-gagal" role="alert">
            <x-icon name="exclamation-circle" />
            <p>{{ $message }}</p>
        </div>
    @enderror

    <div class="kelompok-isian">
        <label for="password" class="label">Password Baru</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
               class="input input-password @error('password') salah @enderror">
        @error('password') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="password_confirmation" class="label">Konfirmasi Password Baru</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
               class="input input-password">
    </div>
    <label class="centang teks-redup">
        <input type="checkbox" onclick="lihatPassword(this)">
        Tampilkan password
    </label>

    <button type="submit" class="tombol tombol-utama tombol-besar tombol-penuh jarak-atas-besar">Simpan Password</button>
</form>
@endsection
