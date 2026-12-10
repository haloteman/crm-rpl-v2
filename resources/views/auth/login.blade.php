@extends('layouts.guest')
@section('title', 'Login')
@section('kiri-tema', 'lavender')
@section('kiri-label', 'CRM')
@section('kiri-judul')Masuk dengan <span class="mark">NIP</span> Anda.@endsection
@section('kiri-daftar')
<ul class="mt-6 space-y-2.5 text-[15px]">
    @foreach (['NIP dan password awal diberikan oleh Super Admin', 'Password awal wajib diganti saat login pertama', 'Sesi berakhir otomatis setelah 12 jam tanpa aktivitas'] as $teks)
        <li class="flex items-center gap-2.5"><x-icon name="check" class="size-4 shrink-0 text-violet" /> {{ $teks }}</li>
    @endforeach
</ul>
@endsection

@section('content')
<h1 class="font-display text-3xl font-extrabold leading-tight">Login</h1>
<p class="mt-1 text-sm text-slate-600">Owner, Super Admin, Admin, Kepala Staf Desainer, dan Desainer.</p>

<form method="POST" action="{{ route('login') }}" novalidate class="mt-6" x-data="{ lihat: false }">
    @csrf
    <label for="nip" class="label">NIP</label>
    <input id="nip" name="nip" type="text" autocomplete="username" autofocus value="{{ old('nip') }}" placeholder="MC-26-0001" class="field mt-1.5 py-3">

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

    <p class="mt-4 flex items-start gap-2 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-[13px]">
        <x-icon name="info" class="mt-0.5 size-5 shrink-0" /><span><strong>Lupa password?</strong> Hubungi Super Admin untuk meminta reset.</span>
    </p>
    <p class="mt-4 text-center text-[13px] text-slate-600">Pelanggan? <a href="{{ route('customer.login') }}" class="font-bold text-violet underline underline-offset-4">Masuk dengan email</a></p>
</form>
@endsection