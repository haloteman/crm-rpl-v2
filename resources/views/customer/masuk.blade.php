@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
<p class="label-atas">Panel pelanggan</p>
<h1 class="judul-kartu">Masuk ke akun Anda</h1>
<p class="sub-judul">Masukkan email dan password yang Anda buat saat mendaftar.</p>

@if (session('status'))
    <div class="kotak-pesan pesan-sukses jarak-atas">
        <x-icon name="check-circle" />
        <p>{{ session('status') }}</p>
    </div>
@endif

<form method="POST" action="{{ route('customer.login') }}" novalidate class="jarak-atas-besar">
    @csrf

    <div class="kelompok-isian">
        <label for="email" class="label">Email</label>
        <input id="email" name="email" type="email" autocomplete="username" autofocus
               value="{{ old('email') }}" placeholder="Masukkan email Anda" class="input">
    </div>

    <div class="baris-antara">
        <label for="password" class="label">Password</label>
        <a href="{{ route('password.request') }}" class="tautan teks-kecil" style="margin-bottom: 8px;">Lupa password?</a>
    </div>
    <div class="isian-password">
        <input id="password" name="password" type="password" autocomplete="current-password"
               placeholder="Masukkan password Anda" class="input input-password">
        <button type="button" class="tombol-mata" onclick="lihatPassword(this)" aria-label="Tampilkan password">
            <x-icon name="eye" class="ikon ikon-sedang ikon-mata" />
            <x-icon name="eye-slash" class="ikon ikon-sedang ikon-mata-coret sembunyi" />
        </button>
    </div>

    @if ($errors->any())
        <div class="kotak-pesan pesan-gagal jarak-atas" role="alert">
            <x-icon name="exclamation-circle" />
            <p>{{ $errors->first() }}</p>
        </div>
    @endif

    <button type="submit" class="tombol tombol-utama tombol-besar tombol-penuh jarak-atas-besar">
        Masuk <x-icon name="arrow-right" class="ikon ikon-kecil" />
    </button>

    <p class="teks-tengah teks-kecil teks-redup jarak-atas">
        Belum punya akun? <a href="{{ route('customer.register') }}" class="tautan">Daftar</a>
    </p>
</form>
@endsection
