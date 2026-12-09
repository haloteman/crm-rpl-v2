@extends('layouts.website')
@section('title', 'Layanan')

@php
    $caraMemesan = [
        ['Ajukan Pesanan', 'Isi form kebutuhan setelah login.'],
        ['Konsultasi', 'Lanjutkan konsultasi dengan Owner lewat WhatsApp.'],
        ['Harga dan DP', 'Harga akhir dan DP tampil di akun Anda.'],
        ['Bayar DP', 'Proyek dikerjakan setelah DP diterima.'],
    ];
@endphp

@section('content')
<section class="wadah bagian">
    <h1 class="hero-judul" style="max-width: 768px; margin-top: 0; font-size: 48px;">Pilih layanan, lalu <span class="sorot">ajukan pesanan</span> atau tanya dulu.</h1>
    <p class="jarak-atas teks-redup">Harga tidak dipasang tetap. Harga disepakati setelah Anda berkonsultasi lewat WhatsApp.</p>

    <div class="grid-4 jarak-atas-besar">
        @foreach ($layanans as $layanan)
            @include('website.kartu-layanan')
        @endforeach

        <div class="kartu kartu-layanan kartu-lime">
            <p class="label-atas" style="color: var(--tinta);">Belum yakin?</p>
            <h3>Tanya dulu lewat WhatsApp.</h3>
            <p class="teks-kecil">Konsultasikan kebutuhan Anda tanpa perlu membuat akun.</p>
            <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry() }}" target="_blank" rel="noopener" class="tombol tombol-gelap">Tanya via WhatsApp</a>
        </div>
    </div>
</section>

<section class="wadah" style="padding-bottom: 64px;">
    <p class="label-atas">Cara Memesan</p>
    <h2 class="judul-bagian">Dari klik sampai pengerjaan.</h2>
    <ol class="grid-4 jarak-atas-besar">
        @foreach ($caraMemesan as $nomor => [$judul, $isi])
            <li class="kartu kartu-isi {{ $loop->last ? 'kartu-kuning' : '' }}">
                <div class="angka-besar" @if ($loop->last) style="color: var(--tinta);" @endif>{{ $nomor + 1 }}</div>
                <div class="tebal jarak-atas">{{ $judul }}</div>
                <p class="teks-kecil {{ $loop->last ? '' : 'teks-redup' }}">{{ $isi }}</p>
            </li>
        @endforeach
    </ol>
</section>
@endsection
