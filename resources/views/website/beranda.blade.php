@extends('layouts.website')
@section('title', 'Beranda')

@php
    $langkah = [
        ['Daftar dan ajukan', 'Buat akun, pilih layanan, lalu tulis kebutuhan.'],
        ['Konsultasi', 'Bahas kebutuhan lewat WhatsApp hingga harga disepakati.'],
        ['Bayar DP dan pantau', 'Pengerjaan dimulai setelah DP, progres bisa dilacak.'],
        ['Terima dan beri rating', 'Terima hasil akhir, lalu nilai pelayanan kami.'],
    ];

    $keunggulan = [
        ['Dikerjakan sesuai keahlian', 'Setiap proyek dibagikan kepada desainer yang paling sesuai.'],
        ['Progres bisa dipantau', 'Lihat tahap pengerjaan langsung dari akun Anda.'],
        ['Konsultasi dulu lewat WhatsApp', 'Kebutuhan dan harga dibahas sebelum pengerjaan dimulai.'],
    ];
@endphp

@section('content')
<section class="wadah bagian hero">
    <div>
        <span class="pil">PT Media Creative · Jasa Desain dan Media Kreatif</span>
        <h1 class="hero-judul">Mitra desain dan media kreatif untuk <span class="sorot">usaha, komunitas</span>, dan instansi.</h1>
        <p class="hero-teks">Kami mengerjakan desain logo, kaos, editing video, foto, poster, flyer, dan banner oleh desainer sesuai keahliannya. Harga disepakati setelah konsultasi lewat WhatsApp.</p>
        <div class="baris jarak-atas-besar" style="flex-wrap: wrap;">
            <a href="{{ route('website.layanan') }}" class="tombol tombol-gelap">Lihat Layanan →</a>
            <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry() }}" target="_blank" rel="noopener" class="tombol">Tanya via WhatsApp</a>
        </div>
        <div class="baris jarak-atas-besar" style="flex-wrap: wrap;">
            @if ($jumlahUlasan > 0)
                <span class="pil pil-besar"><span style="color: var(--kuning);">★</span> {{ number_format($ratingRataRata, 1, ',', '.') }} dari {{ $jumlahUlasan }} ulasan</span>
            @endif

            @if ($kapasitas['status'] == 'full')
                <span class="pil pil-besar" style="background: var(--merah);">Slot minggu ini penuh, pilih tenggat minggu depan</span>
            @elseif ($kapasitas['status'] == 'almost_full')
                <span class="pil pil-besar" style="background: var(--kuning);">Sisa {{ $kapasitas['sisa'] }} slot pengerjaan minggu ini</span>
            @else
                <span class="pil pil-besar" style="background: var(--lime);">Sisa {{ $kapasitas['sisa'] }} slot pengerjaan minggu ini</span>
            @endif
        </div>
    </div>

    {{-- hiasan kotak-kotak di kanan --}}
    <div class="hero-hiasan" aria-hidden="true">
        <div class="hiasan hiasan-1"></div>
        <div class="hiasan hiasan-2"><x-icon name="camera" class="ikon ikon-besar" /></div>
        <div class="hiasan hiasan-3"><x-icon name="shapes" class="ikon ikon-besar" /></div>
        <div class="hiasan hiasan-4"><x-icon name="store" class="ikon ikon-besar" /></div>
        <div class="hiasan hiasan-5"><x-icon name="shirt" class="ikon ikon-besar" /></div>
        <div class="hiasan hiasan-6">Logo · Kaos · Video</div>
    </div>
</section>

<section class="bagian-pasir">
    <div class="wadah bagian grid-2">
        <div>
            <p class="label-atas">Tentang Kami</p>
            <h2 class="judul-bagian">Dari ide sederhana menjadi karya yang rapi.</h2>
            <p class="jarak-atas">PROFIL SINGKAT PT MEDIA CREATIVE</p>
            <a href="{{ route('website.tentang-kami') }}" class="tombol jarak-atas-besar">Selengkapnya →</a>
        </div>
        <ol>
            @foreach ($keunggulan as $nomor => [$judul, $isi])
                <li class="kartu kartu-keunggulan">
                    <span class="angka-besar">{{ str_pad($nomor + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <div class="tebal">{{ $judul }}</div>
                        <p class="teks-kecil teks-redup">{{ $isi }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="wadah bagian">
    <p class="label-atas">Layanan</p>
    <h2 class="judul-bagian">Pilih layanan yang Anda butuhkan.</h2>
    <div class="grid-4 jarak-atas-besar">
        @foreach ($layanans as $layanan)
            @include('website.kartu-layanan')
        @endforeach
    </div>
    <a href="{{ route('website.layanan') }}" class="tautan teks-kecil" style="display: inline-block; margin-top: 24px;">Lihat semua layanan →</a>
</section>

<section class="bagian-gelap">
    <div class="wadah bagian">
        <p class="label-atas" style="color: var(--lime);">Cara Kerja</p>
        <h2 class="judul-bagian" style="max-width: 576px;">Empat langkah dari ide sampai hasil akhir.</h2>
        <ol class="grid-4 jarak-atas-besar">
            @foreach ($langkah as $nomor => [$judul, $isi])
                <li>
                    <span class="bulatan bulatan-lime" style="width: 36px; height: 36px; color: var(--tinta);">{{ $nomor + 1 }}</span>
                    <div class="tebal jarak-atas">{{ $judul }}</div>
                    <p class="teks-kecil" style="opacity: 0.7;">{{ $isi }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

@include('website.cta')
@endsection
