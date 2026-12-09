@extends('layouts.website')
@section('title', 'Tentang Kami')

@php
    $prinsip = [
        ['Sesuai keahlian', 'Proyek dibagikan kepada desainer yang paling sesuai.'],
        ['Transparan', 'Progres pesanan dapat dipantau kapan saja.'],
        ['Disepakati bersama', 'Kebutuhan, harga, dan ketentuan revisi dibahas lebih dulu.'],
    ];
@endphp

@section('content')
<section style="border-bottom: 2px solid var(--tinta);">
    <div class="wadah bagian hero">
        <div>
            <p class="label-atas">Tentang Kami</p>
            <h1 class="hero-judul" style="margin-top: 8px;">PT Media Creative</h1>
            <p class="hero-teks" style="margin-top: 16px;">KAMI SIAP MELAYANI, BERDIRI SEJAK TAHUN 2000, BEBERAPA LAYANAN TELAH KAMI SEDIAKAN UNTUK ANDA</p>
        </div>
        <div class="hiasan-bentuk" aria-hidden="true">
            <div style="background: var(--tinta); box-shadow: 4px 4px 0 0 var(--ungu);"></div>
            <div style="background: var(--lime); border-radius: 50%;"></div>
            <div style="background: var(--ungu); border-radius: 50% 50% 0 50%;"></div>
            <div style="background: var(--kuning);"></div>
        </div>
    </div>
</section>

<section class="wadah bagian">
    <div class="grid-2" style="gap: 20px; align-items: stretch;">
        <div class="kartu kartu-isi"><p class="label-atas">Visi</p><p class="tebal" style="margin-top: 8px;">Maju lebih baik dan melangkah lebih depan</p></div>
        <div class="kartu kartu-isi kartu-lime"><p class="label-atas" style="color: var(--tinta);">Misi</p><p class="tebal" style="margin-top: 8px;">Kuat dan bersinergi</p></div>
    </div>

    <p class="label-atas" style="margin-top: 64px;">Cara Kami Bekerja</p>
    <h2 class="judul-bagian">Tiga hal yang kami pegang.</h2>
    <div class="grid-3 jarak-atas-besar">
        @foreach ($prinsip as $nomor => [$judul, $isi])
            <div style="padding-top: 16px; border-top: 2px solid var(--tinta);">
                <div class="angka-besar">0{{ $nomor + 1 }}</div>
                <div class="tebal" style="margin-top: 8px;">{{ $judul }}</div>
                <p class="teks-kecil teks-redup">{{ $isi }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="bagian-pasir">
    <div class="wadah bagian">
        <p class="label-atas">Tim Kami</p>
        <h2 class="judul-bagian">Orang di balik karya.</h2>
        <div class="grid-4 jarak-atas-besar">
            @foreach ([
                ['nama' => 'Afif',    'peran' => 'Frontend Developer', 'warna' => 'var(--tinta)', 'foto' => 'afif.jpg'],
                ['nama' => 'Ibrahim', 'peran' => 'Team Leader',        'warna' => 'var(--lime)',  'foto' => 'ibrahim.jpg'],
                ['nama' => 'Rendi',   'peran' => 'System Analyst',     'warna' => 'var(--ungu)',  'foto' => 'rendi.jpg'],
                ['nama' => 'Kiki',    'peran' => 'Backend Developer',  'warna' => 'var(--kuning)', 'foto' => 'kiki.jpg'],
            ] as $anggota)
                <div class="kartu" style="padding: 12px;">
                    {{-- foto anggota, kalau file belum ada tampil kotak warna --}}
                    @if (file_exists(public_path('images/tim/'.$anggota['foto'])))
                        <img src="{{ asset('images/tim/'.$anggota['foto']) }}" alt="{{ $anggota['nama'] }}"
                             class="foto-tim" style="background: {{ $anggota['warna'] }};">
                    @else
                        <div class="foto-tim" style="background: {{ $anggota['warna'] }};"></div>
                    @endif
                    <div class="tebal jarak-atas">{{ $anggota['nama'] }}</div>
                    <div class="teks-kecil teks-redup">{{ $anggota['peran'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
