@extends('layouts.app')
@section('title', 'Pengaturan')
@section('heading', 'Pengaturan')

@section('content')
<p class="eyebrow">Pengaturan</p>
<h1 class="page-title mt-1">Akun <span class="mark">Anda</span>.</h1>
<p class="page-sub">Perbarui data diri dan password. Anda hanya dapat melihat dan mengubah data milik sendiri.</p>

<div class="mt-6 grid items-start gap-5 lg:grid-cols-2">
    @include('profil._form')

    <div class="space-y-5">
        <section class="card p-5 sm:p-6">
            <h2 class="font-display text-xl font-extrabold">Ubah password</h2>
            <p class="text-sm text-slate-600">Masukkan password lama sebelum membuat yang baru.</p>
            <form method="POST" action="{{ route('password.update') }}" novalidate x-data="passwordForm()">
                @csrf
                <x-input-password name="password_lama" label="Password lama" model="lama" auto="current-password" placeholder="Password saat ini" />
                <x-input-password name="password_baru" label="Password baru" model="baru" placeholder="Minimal 8 karakter" />
                <x-input-password name="password_baru_confirmation" label="Ulangi password baru" model="ulang" placeholder="Ketik ulang password baru" />
                <x-syarat-password :beda-dari-lama="true" />
                <button type="submit" :disabled="! (siap && beda)" class="btn-dark mt-5">Ubah password</button>
            </form>
        </section>

        <section class="card bg-lime p-5">
            <p class="text-[11px] font-bold uppercase tracking-[0.12em]">Status akun</p>
            <div class="mt-2 flex flex-wrap items-center gap-2"><x-status-pelanggan :status="$user->customerProfile->status" /> <span class="font-bold">Terdaftar sejak {{ $user->created_at->translatedFormat('d M Y') }}</span></div>
            <p class="mt-2 text-sm">Akun baru berstatus calon pelanggan (lead). Statusnya berubah menjadi pelanggan setelah pesanan pertama dibayar DP-nya.</p>
        </section>

        <section class="card flex items-center justify-between gap-3 p-5">
            <div><h2 class="font-display text-lg font-extrabold">Keluar dari akun</h2><p class="text-xs text-slate-600">Sesi berakhir otomatis jika 12 jam tidak digunakan.</p></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn bg-coral"><x-icon name="logout" class="size-4" /> Keluar</button></form>
        </section>
    </div>
</div>
@endsection