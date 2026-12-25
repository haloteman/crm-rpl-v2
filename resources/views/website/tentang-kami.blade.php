@extends('layouts.website')
@section('title', 'Tentang Kami')

@php
    $prinsip = [
        ['Sesuai keahlian', 'Proyek dibagikan kepada desainer yang paling sesuai.'],
        ['Transparan', 'Progres pesanan dapat dipantau kapan saja.'],
        ['Disepakati bersama', 'Kebutuhan, harga, dan ketentuan revisi dibahas lebih dulu.'],
    ];

    $tim = [
        ['nama' => 'Afif', 'peran' => 'Frontend Developer', 'warna' => 'bg-ink'],
        ['nama' => 'Ibrahim', 'peran' => 'Team Leader', 'warna' => 'bg-lime'],
        ['nama' => 'Rendi', 'peran' => 'System Analyst', 'warna' => 'bg-violet'],
        ['nama' => 'Kiki', 'peran' => 'Backend Developer', 'warna' => 'bg-sun'],
    ];

    // cari foto tim tanpa peduli huruf besar/kecil dan ekstensi file
    $cariFoto = function (string $nama) {
        foreach (glob(public_path('images/*/*')) as $path) {
            $file = ltrim(str_replace('\\', '/', substr($path, strlen(public_path()))), '/');
            if (preg_match('#^images/tim/'.preg_quote($nama, '#').'\.(jpe?g|png|webp)$#i', $file)) {
                return $file;
            }
        }
        return null;
    };
@endphp

@section('content')
<section class="border-b-2 border-ink">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 lg:grid-cols-[1.4fr_1fr]">
        <div>
            <p class="eyebrow">Tentang Kami</p>
            <h1 class="mt-2 text-5xl font-extrabold sm:text-6xl">PT Media Creative</h1>
            <p class="mt-4 max-w-xl text-slate-700">Kami siap melayani. Berdiri sejak tahun 2000, beberapa layanan telah kami sediakan untuk Anda.</p>
        </div>
        <div aria-hidden="true" class="hidden grid-cols-2 gap-4 lg:grid">
            <div class="flex aspect-square items-center justify-center rounded-2xl border-2 border-ink bg-ink text-lime shadow-[4px_4px_0_0_var(--color-violet)]"><x-icon name="camera" class="size-2/5" /></div>
            <div class="flex aspect-square items-center justify-center rounded-full border-2 border-ink bg-lime shadow-hard"><x-icon name="shapes" class="size-2/5" /></div>
            <div class="flex aspect-square items-center justify-center rounded-[50%_50%_0_50%] border-2 border-ink bg-violet text-white shadow-hard"><x-icon name="play" class="size-2/5" /></div>
            <div class="flex aspect-square items-center justify-center rounded-2xl border-2 border-ink bg-sun shadow-hard"><x-icon name="shirt" class="size-2/5" /></div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-16">
    <div class="grid gap-5 sm:grid-cols-2">
        <div class="card p-5"><p class="eyebrow">Visi</p><p class="mt-2 font-semibold">Menjadi perusahaan media kreatif yang inovatif, profesional, dan terpercaya dalam menghasilkan karya kreatif serta solusi digital berkualitas untuk membantu mengembangkan identitas dan potensi bisnis di era digital.</p></div>
        <div class="card bg-lime p-5"><p class="eyebrow text-ink">Misi</p><p class="mt-2 font-semibold">Berkomitmen untuk menghadirkan layanan kreatif yang berkualitas, mengembangkan ide-ide inovatif, memanfaatkan teknologi digital, serta memberikan pelayanan profesional sesuai kebutuhan klien. Membangun hubungan kerja sama yang baik, menjaga kepercayaan, dan terus meningkatkan kualitas karya agar mampu bersaing serta memberikan dampak positif di industri kreatif.</p></div>
    </div>

    <p class="eyebrow mt-16">Cara Kami Bekerja</p>
    <h2 class="mt-2 text-4xl font-extrabold">Tiga hal yang kami pegang.</h2>
    <div class="mt-8 grid gap-6 sm:grid-cols-3">
        @foreach ($prinsip as $nomor => [$judul, $isi])
            <div class="border-t-2 border-ink pt-4">
                <div class="font-display text-3xl font-extrabold text-violet">0{{ $nomor + 1 }}</div>
                <div class="mt-2 font-bold">{{ $judul }}</div>
                <p class="mt-1 text-sm text-slate-600">{{ $isi }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="border-t-2 border-ink bg-sand">
    <div class="mx-auto max-w-6xl px-4 py-16">
        <p class="eyebrow">Tim Kami</p>
        <h2 class="mt-2 text-4xl font-extrabold">Orang di balik karya.</h2>
        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($tim as $anggota)
                <div class="card p-3">
                    {{-- foto di public/images/tim/; kalau belum ada tampil kotak warna --}}
                    @if ($foto = $cariFoto($anggota['nama']))
                        <img src="{{ asset($foto) }}" alt="{{ $anggota['nama'] }}" class="aspect-[3/4] w-full rounded-xl border-2 border-ink object-cover object-top {{ $anggota['warna'] }}">
                    @else
                        <div class="aspect-[3/4] rounded-xl border-2 border-ink {{ $anggota['warna'] }}"></div>
                    @endif
                    <div class="mt-3 px-1 font-bold">{{ $anggota['nama'] }}</div>
                    <div class="px-1 pb-1 text-sm text-slate-600">{{ $anggota['peran'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('website.cta')
@endsection