@extends('layouts.guest')
@section('title', 'Sesi Berakhir')
@section('kiri-tema', 'lavender')
@section('kiri-label', 'Keamanan akun')
@section('kiri-judul')Sesi Anda <span class="mark">berakhir.</span>@endsection
@section('kiri-teks')Sesi berakhir otomatis setelah 12 jam tanpa aktivitas. Masuk lagi untuk melanjutkan pekerjaan.@endsection

@section('content')
<div class="text-center">
    <div class="mx-auto flex size-[88px] items-center justify-center rounded-2xl border-2 border-ink bg-lime-tint text-violet shadow-hard-sm">
        <x-icon name="arrow-path" class="size-10" />
    </div>
    <p class="eyebrow mt-6">Keamanan Akun</p>
    <h1 class="mt-1 font-display text-[28px] font-extrabold leading-tight">Sesi login telah berakhir</h1>
    <p class="mt-3 text-sm text-slate-600">Untuk menjaga keamanan akun, sesi Anda telah berakhir. Silakan login kembali untuk melanjutkan aktivitas di CRM.</p>

    <div class="mt-6 border-t border-line pt-6">
        <a href="{{ route('login') }}" class="btn-dark w-full py-3.5">
            Kembali ke halaman Login <x-icon name="login" class="size-5" />
        </a>
        <p class="mt-4 text-xs text-slate-500">Gunakan NIP dan password Anda untuk masuk kembali.</p>
    </div>
</div>
@endsection

@section('luar-kartu')
    <span class="inline-flex items-center gap-2">
        <x-icon name="question-circle" class="size-4" /> Butuh bantuan? Hubungi administrator perusahaan.
    </span>
@endsection