@extends('layouts.guest')
@section('title', 'Sesi Berakhir')

@section('content')
<div class="teks-tengah">
    <div class="ikon-error" style="background: var(--lime-muda); color: var(--ungu);">
        <x-icon name="arrow-path" class="ikon ikon-besar" />
    </div>
    <p class="label-atas jarak-atas-besar">Keamanan Akun</p>
    <h1 class="judul-kartu">Sesi login telah berakhir</h1>
    <p class="teks-kecil teks-redup jarak-atas">Untuk menjaga keamanan akun, sesi Anda telah berakhir. Silakan login kembali untuk melanjutkan aktivitas di CRM.</p>

    <div class="garis-atas">
        <a href="{{ route('login') }}" class="tombol tombol-utama tombol-besar tombol-penuh">
            Kembali ke halaman Login <x-icon name="login" class="ikon ikon-sedang" />
        </a>
        <p class="teks-kecil teks-redup jarak-atas">Gunakan NIP dan password Anda untuk masuk kembali.</p>
    </div>
</div>
@endsection

@section('luar-kartu')
    <span class="baris" style="justify-content: center; gap: 8px;">
        <x-icon name="question-circle" class="ikon ikon-kecil" /> Butuh bantuan? Hubungi administrator perusahaan.
    </span>
@endsection
