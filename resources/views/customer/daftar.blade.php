@extends('layouts.guest')
@section('title', 'Daftar')
@section('kiri-label', 'Langkah 1 dari 4')
@section('kiri-judul')Pantau pesanan desain Anda <span class="mark text-ink">dari mana saja.</span>@endsection
@section('kiri-daftar')
<ul class="mt-6 space-y-2.5 text-[15px]">
    @foreach (['Ajukan pesanan dan konsultasi lewat WhatsApp', 'Lacak progres seperti melacak paket', 'Beri rating setelah proyek selesai'] as $teks)
        <li class="flex items-center gap-2.5"><x-icon name="check" class="size-4 shrink-0 text-lime" /> {{ $teks }}</li>
    @endforeach
</ul>
@endsection

@section('content')
<p class="eyebrow">Akun pelanggan</p>
<h1 class="mt-1 font-display text-3xl font-extrabold leading-tight">Daftar</h1>
<p class="mt-1 text-sm text-slate-600">Buat akun untuk memesan layanan dan memantau progres.</p>

<form method="POST" action="{{ route('customer.register') }}" novalidate class="mt-5" x-data="passwordForm()">
    @csrf
    <div>
        <label for="name" class="label">Nama lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" autofocus placeholder="Nama lengkap" class="field mt-1.5 @error('name') border-lost @enderror">
        @error('name') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-4">
        <label for="email" class="label">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" class="field mt-1.5 @error('email') border-lost @enderror">
        <p class="mt-1 text-xs text-slate-500">Dipakai untuk masuk dan mengatur ulang password.</p>
        @error('email') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-4">
        <label for="phone" class="label">Nomor HP</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="0812 3456 7890" class="field mt-1.5 @error('phone') border-lost @enderror">
        <p class="mt-1 text-xs text-slate-500">Disimpan dalam format internasional (+62) agar tautan WhatsApp berfungsi.</p>
        @error('phone') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-4">
        <label for="institution" class="label">Instansi <span class="tag ml-1">Opsional</span></label>
        <input id="institution" name="institution" type="text" value="{{ old('institution') }}" placeholder="Usaha, komunitas, atau instansi" class="field mt-1.5 @error('institution') border-lost @enderror">
        @error('institution') <p class="err">{{ $message }}</p> @enderror
    </div>
    <x-input-password name="password" label="Password" model="baru" placeholder="Minimal 8 karakter" />
    <x-input-password name="password_confirmation" label="Ulangi password" model="ulang" placeholder="Ketik ulang password" />

    <button type="submit" class="btn-dark mt-6 w-full py-3.5">Daftar</button>
    <p class="mt-3 text-center text-xs text-slate-500">Setelah mendaftar, akun Anda otomatis tercatat sebagai calon pelanggan di PT Media Creative.</p>
</form>
@endsection
@section('luar-kartu')Sudah punya akun? <a href="{{ route('customer.login') }}" class="font-bold text-violet underline underline-offset-4">Masuk</a>@endsection