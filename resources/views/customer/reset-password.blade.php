@extends('layouts.guest')
@section('title', 'Reset Password')
@section('kiri-judul')Buat password <span class="mark text-ink">baru.</span>@endsection
@section('kiri-teks')Pilih password yang hanya Anda yang tahu. Setelah disimpan, masuk lagi dengan password ini.@endsection

@section('content')
<p class="eyebrow">Atur ulang password</p>
<h1 class="mt-1 font-display text-3xl font-extrabold leading-tight">Password baru</h1>
<p class="mt-1 text-sm text-slate-600">Tautan dari email Anda masih berlaku.</p>

<form method="POST" action="{{ route('password.store') }}" novalidate class="mt-4" x-data="passwordForm()">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ old('email', $email) }}">

    @error('email')
        <div class="mb-3 flex items-start gap-2 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost" role="alert"><x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0" /><p>{{ $message }}</p></div>
    @enderror

    <x-input-password name="password" label="Password baru" model="baru" placeholder="Minimal 8 karakter" />
    <x-input-password name="password_confirmation" label="Ulangi password baru" model="ulang" placeholder="Ketik ulang password" />
    <x-syarat-password />

    <button type="submit" :disabled="! siap" class="btn-dark mt-6 w-full py-3.5">Simpan password baru</button>
</form>
@endsection