@extends('layouts.app')
@section('title', 'Tidak Ada Akses')
@section('heading', 'Tidak Ada Akses')

@section('content')
<div class="kotak-error">
    <div class="kartu kartu-isi teks-tengah">
        <div class="ikon-error" style="background: var(--merah-muda); color: var(--merah-tua);">
            <x-icon name="shield-check" class="ikon ikon-besar" />
        </div>
        <p class="label-atas jarak-atas-besar">Akses Ditolak</p>
        <h1 style="font-size: 24px; margin-top: 4px;">Kamu tidak punya akses ke halaman ini</h1>
        <p class="teks-kecil teks-redup jarak-atas">Halaman ini bukan untuk role kamu. Kembali ke beranda untuk melanjutkan aktivitas di CRM.</p>

        <div class="garis-atas">
            <a href="{{ route('beranda') }}" class="tombol tombol-utama tombol-penuh">Kembali ke beranda</a>
        </div>
    </div>
    <p class="teks-tengah teks-kecil teks-redup jarak-atas">Butuh bantuan? Hubungi administrator perusahaan.</p>
</div>
@endsection
