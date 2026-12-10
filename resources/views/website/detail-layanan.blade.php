@extends('layouts.website')
@section('title', $layanan->name)

@section('content')
<section class="garis-bawah-tebal">
    <div class="wadah dalam-atas-40 dalam-bawah-40">
        <nav class="teks-kecil tebal">
            <a href="{{ route('website.layanan') }}" class="tautan warna-tinta">Layanan</a> / {{ $layanan->name }}
        </nav>

        <div class="grid-2 jarak-atas-besar">
            <x-ikon-layanan :layanan="$layanan" class="kotak-ikon-raksasa" />

            <div>
                <p class="label-atas">Layanan {{ str_pad($layanan->sort_order, 2, '0', STR_PAD_LEFT) }}</p>
                <h1 class="hero-judul atas-8 ukuran-48">{{ $layanan->name }}</h1>
                <p class="jarak-atas warna-tinta-muda">{{ $layanan->description ?? $layanan->short_description }}</p>

                @if ($layanan->workflow_steps)
                    <h2 class="label-atas jarak-atas-besar warna-tinta huruf-biasa">Alur pengerjaan</h2>
                    <ol class="teks-kecil">
                        @foreach ($layanan->workflow_steps as $langkah)
                            <li class="baris celah-8 atas-8"><x-icon name="check" class="ikon ikon-sedang teks-ungu" /> {{ $langkah }}</li>
                        @endforeach
                    </ol>
                @endif

                <div class="kotak-pesan jarak-atas-besar isi-kuning-muda">
                    <x-icon name="info" class="ikon ikon-kecil" />
                    <p>Harga disepakati setelah konsultasi lewat WhatsApp. Ketentuan revisi disepakati saat konsultasi.</p>
                </div>

                <div class="baris boleh-turun">
                    <a href="{{ route('pesanan.create', $layanan->slug) }}" class="tombol tombol-gelap">Ajukan Pesanan</a>
                    <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry($layanan) }}" target="_blank" rel="noopener" class="tombol">Tanya via WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($layananLain->isNotEmpty())
    <section class="isi-pasir">
        <div class="wadah bagian">
            <p class="label-atas">Layanan Lainnya</p>
            <h2 class="judul-bagian">Mungkin Anda juga butuh.</h2>
            <div class="grid-3 jarak-atas-besar">
                @foreach ($layananLain as $layanan)
                    @include('website.kartu-layanan')
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
