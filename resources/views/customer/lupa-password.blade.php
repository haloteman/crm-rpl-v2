@extends('layouts.guest')
@section('title', 'Lupa Password')
@section('kiri-judul')Lupa password? <span class="mark text-ink">Tenang.</span>@endsection
@section('kiri-teks')Kami kirim tautan atur ulang ke email yang Anda pakai saat mendaftar. Tautan hanya berlaku sebentar.@endsection

@section('content')
<p class="eyebrow">Atur ulang password</p>
<h1 class="mt-1 font-display text-3xl font-extrabold leading-tight">Masukkan email Anda</h1>
<p class="mt-1 text-sm text-slate-600">Kami akan mengirim tautan untuk membuat password baru.</p>

@if (session('status'))
    <div class="mt-5 flex items-start gap-2 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm font-medium"><x-icon name="check-circle" class="mt-0.5 size-5 shrink-0" /><p>{{ session('status') }}</p></div>
@endif

<form method="POST" action="{{ route('password.email') }}" novalidate class="mt-6">
    @csrf
    <label for="email" class="label">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" autofocus placeholder="nama@email.com" class="field mt-1.5 py-3 @error('email') border-lost @enderror">
    @error('email') <p class="err">{{ $message }}</p> @enderror

    <button type="submit" class="btn-dark mt-6 w-full py-3.5">Kirim tautan atur ulang</button>
    <p class="mt-4 text-center text-sm"><a href="{{ route('customer.login') }}" class="font-bold text-violet underline underline-offset-4">Kembali ke halaman masuk</a></p>
    <p class="mt-4 flex items-start gap-2 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-[13px]"><x-icon name="info" class="mt-0.5 size-5 shrink-0" /> Khusus akun pelanggan. Pengguna internal meminta reset password kepada Super Admin.</p>
</form>
@endsection