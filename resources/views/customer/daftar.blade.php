@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
<p class="label-atas">Pelanggan baru</p>
<h1 class="judul-kartu">Daftar akun</h1>
<p class="sub-judul">Buat akun untuk memesan layanan PT Media Creative.</p>

<form method="POST" action="{{ route('customer.register') }}" novalidate class="jarak-atas-besar">
    @csrf

    <div class="kelompok-isian">
        <label for="name" class="label">Nama Lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" autofocus
               class="input @error('name') salah @enderror">
        @error('name') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="email" class="label">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email"
               class="input @error('email') salah @enderror">
        @error('email') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="phone" class="label">Nomor HP</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
               class="input @error('phone') salah @enderror">
        @error('phone') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="institution" class="label">Instansi <span class="teks-opsional">(opsional)</span></label>
        <input id="institution" name="institution" type="text" value="{{ old('institution') }}"
               class="input @error('institution') salah @enderror">
        @error('institution') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="password" class="label">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
               class="input input-password @error('password') salah @enderror">
        @error('password') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>
    <div class="kelompok-isian">
        <label for="password_confirmation" class="label">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
               class="input input-password">
    </div>
    <label class="centang teks-redup">
        <input type="checkbox" onclick="lihatPassword(this)">
        Tampilkan password
    </label>

    <button type="submit" class="tombol tombol-utama tombol-besar tombol-penuh jarak-atas-besar">Daftar</button>

    <p class="teks-tengah teks-kecil teks-redup jarak-atas">
        Sudah punya akun? <a href="{{ route('customer.login') }}" class="tautan">Masuk</a>
    </p>
</form>
@endsection
