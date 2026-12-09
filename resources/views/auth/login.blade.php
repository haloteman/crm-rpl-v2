@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<h1 class="judul-kartu">Login</h1>
<p class="sub-judul">Owner, Super Admin, Admin, Kepala Staf Desainer, dan Desainer.</p>

<form method="POST" action="{{ route('login') }}" novalidate class="jarak-atas-besar">
    @csrf

    <div class="kelompok-isian">
        <label for="nip" class="label">NIP</label>
        <input id="nip" name="nip" type="text" autocomplete="username" autofocus
               value="{{ old('nip') }}" placeholder="Contoh: MC-26-0001" class="input">
    </div>

    <label for="password" class="label">Password</label>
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
        Login <x-icon name="arrow-right" class="ikon ikon-kecil" />
    </button>

    <div class="kotak-pesan pesan-info jarak-atas">
        <x-icon name="question-circle" />
        <span><strong>Lupa password?</strong> Minta Super Admin untuk mereset password Anda.</span>
    </div>

    <p class="teks-tengah teks-kecil">
        Pelanggan? <a href="{{ route('customer.login') }}" class="tautan">Masuk dengan email</a>
    </p>
</form>
@endsection
