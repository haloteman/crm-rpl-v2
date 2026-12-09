@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
<p class="label-atas">Panel pelanggan</p>
<h1 class="judul-kartu">Lupa password</h1>
<p class="sub-judul">Masukkan email yang terdaftar. Kami akan mengirim tautan untuk membuat password baru.</p>

@if (session('status'))
    <div class="kotak-pesan pesan-sukses jarak-atas">
        <x-icon name="check-circle" />
        <p>{{ session('status') }}</p>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" novalidate class="jarak-atas-besar">
    @csrf

    <div class="kelompok-isian">
        <label for="email" class="label">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autofocus
               class="input @error('email') salah @enderror">
        @error('email') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="tombol tombol-utama tombol-besar tombol-penuh">Kirim Tautan Reset</button>

    <p class="teks-tengah teks-kecil jarak-atas">
        <a href="{{ route('customer.login') }}" class="tautan">Kembali ke halaman masuk</a>
    </p>
</form>
@endsection
