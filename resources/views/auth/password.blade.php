@extends('layouts.base')
@section('title', 'Ubah Password')

@section('body')
@php $wajibGanti = (bool) auth()->user()->internalProfile?->must_change_password; @endphp
<div class="flex min-h-screen flex-col">
    <header class="border-b-2 border-ink bg-paper">
        <div class="mx-auto flex h-[70px] max-w-6xl items-center justify-between gap-3 px-4">
            <div class="flex items-center gap-3"><x-logo /><span class="hidden rounded-full bg-ink px-3 py-1 text-[11px] font-bold text-white sm:inline">CRM Internal</span></div>
            <div class="flex items-center gap-3 text-[13px]">
                <span class="hidden font-semibold sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-outline px-3.5 py-2 text-xs">Keluar</button></form>
            </div>
        </div>
    </header>

    <main class="mx-auto grid w-full max-w-6xl flex-1 items-start gap-10 px-4 py-10 lg:grid-cols-[1fr_520px] lg:py-14">
        <div class="lg:pt-6">
            <p class="eyebrow">{{ $wajibGanti ? 'Login pertama' : 'Keamanan akun' }}</p>
            <h1 class="mt-3 font-display text-4xl font-extrabold leading-[1.05] sm:text-5xl">
                @if ($wajibGanti) Buat password <span class="mark">milik Anda</span> sendiri. @else Ubah <span class="mark">password</span> Anda. @endif
            </h1>
            @if ($wajibGanti)
                <p class="mt-5 max-w-md text-[15px] text-slate-700">Password awal dibuat otomatis oleh sistem dan diketahui Super Admin. Ganti sekarang agar hanya Anda yang tahu.</p>
                <ol class="mt-6 hidden space-y-4 sm:block">
                    @foreach ([['1', 'Masuk dengan NIP', 'NIP '.(auth()->user()->internalProfile?->nip).' terverifikasi.', 'bg-lime'], ['2', 'Ganti password awal', 'Wajib sebelum membuka fitur lain.', 'bg-sun'], ['3', 'Mulai bekerja', 'Anda diarahkan ke dashboard sesuai role.', 'bg-white']] as [$no, $judul, $isi, $warna])
                        <li class="flex items-start gap-3">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-ink {{ $warna }} text-sm font-extrabold">{{ $no }}</span>
                            <div><div class="text-sm font-bold">{{ $judul }}</div><p class="text-[13px] text-slate-600">{{ $isi }}</p></div>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="mt-5 max-w-md text-[15px] text-slate-700">Masukkan password lama, lalu buat password baru yang hanya Anda yang tahu.</p>
            @endif
        </div>

        <div class="card p-6 sm:p-8">
            <h2 class="font-display text-2xl font-extrabold">{{ $wajibGanti ? 'Ganti password awal' : 'Ubah password' }}</h2>
            <p class="mt-1 text-sm text-slate-600">Halo, {{ auth()->user()->name }}. Masukkan password {{ $wajibGanti ? 'awal dari Super Admin' : 'lama' }}, lalu buat password baru.</p>

            <form method="POST" action="{{ route('password.update') }}" novalidate x-data="passwordForm()">
                @csrf
                <x-input-password name="password_lama" label="{{ $wajibGanti ? 'Password awal' : 'Password lama' }}" model="lama" auto="current-password" placeholder="Masukkan password {{ $wajibGanti ? 'awal' : 'lama' }}" />
                <x-input-password name="password_baru" label="Password baru" model="baru" placeholder="Masukkan password baru" />
                <x-input-password name="password_baru_confirmation" label="Ulangi password baru" model="ulang" placeholder="Ketik ulang password baru" />
                <x-syarat-password :beda-dari-lama="true" />
                <button type="submit" :disabled="! (siap && beda)" class="btn-dark mt-6 w-full py-3.5">{{ $wajibGanti ? 'Simpan dan masuk ke dashboard' : 'Simpan password' }}</button>
            </form>
            @unless ($wajibGanti) <a href="{{ route('beranda') }}" class="mt-4 block text-center text-[13px] font-bold underline underline-offset-4">Kembali</a> @endunless
        </div>
    </main>
</div>
@endsection