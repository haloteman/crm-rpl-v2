@extends('layouts.guest')
@section('title', 'Masuk')
@section('kiri-judul')Selamat datang <span class="mark text-ink">kembali.</span>@endsection
@section('kiri-teks')Masuk untuk memesan layanan dan melihat sampai mana desain Anda dikerjakan.@endsection

@section('content')
<p class="eyebrow">Akun pelanggan</p>
<h1 class="mt-1 font-display text-3xl font-extrabold leading-tight">Masuk</h1>
<p class="mt-1 text-sm text-slate-600">Masuk untuk memesan dan memantau progres.</p>

<form method="POST" action="{{ route('customer.login') }}" novalidate class="mt-6" x-data="{ lihat: false }">
    @csrf
    <label for="email" class="label">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus placeholder="nama@email.com" class="field mt-1.5 py-3">

    <label for="password" class="label mt-4">Password</label>
    <div class="relative mt-1.5">
        <input id="password" name="password" :type="lihat ? 'text' : 'password'" type="password" autocomplete="current-password" placeholder="Masukkan password" class="field py-3 pr-12">
        <button type="button" @click="lihat = ! lihat" :aria-label="lihat ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-600 hover:text-ink">
            <x-icon name="eye" x-show="! lihat" class="size-5" /><x-icon name="eye-slash" x-show="lihat" x-cloak class="size-5" />
        </button>
    </div>

    @if ($errors->any())
        <div class="mt-4 flex items-start gap-2 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost" role="alert">
            <x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0" /><p>{{ $errors->first() }}</p>
        </div>
    @endif

    <button type="submit" class="btn-dark mt-6 w-full py-3.5">Masuk</button>
    <p class="mt-4 flex flex-wrap items-center justify-between gap-2 text-sm">
        <a href="{{ route('password.request') }}" class="font-bold text-violet underline underline-offset-4">Lupa password?</a>
        <span>Belum punya akun? <a href="{{ route('customer.register') }}" class="font-bold text-violet underline underline-offset-4">Daftar</a></span>
    </p>
</form>
@endsection
@section('luar-kartu')Staf PT Media Creative? <a href="{{ route('login') }}" class="font-bold text-violet underline underline-offset-4">Masuk dengan NIP</a>@endsection