@extends('layouts.website')
@section('title', $layanan->name)

@section('content')
<section style="border-bottom: 2px solid var(--tinta);">
    <div class="wadah" style="padding-top: 40px; padding-bottom: 40px;">
        <nav class="teks-kecil tebal">
            <a href="{{ route('website.layanan') }}" class="tautan" style="color: var(--tinta);">Layanan</a> / {{ $layanan->name }}
        </nav>

        <div class="grid-2 jarak-atas-besar">
            <x-ikon-layanan :layanan="$layanan" class="kotak-ikon-raksasa" />

            <div>
                <p class="label-atas">Layanan {{ str_pad($layanan->sort_order, 2, '0', STR_PAD_LEFT) }}</p>
                <h1 class="hero-judul" style="margin-top: 8px; font-size: 48px;">{{ $layanan->name }}</h1>
                <p class="jarak-atas" style="color: #334155;">{{ $layanan->description ?? $layanan->short_description }}</p>

                @if ($layanan->workflow_steps)
                    <h2 class="label-atas jarak-atas-besar" style="color: var(--tinta); font-family: var(--font-biasa);">Alur pengerjaan</h2>
                    <ol class="teks-kecil">
                        @foreach ($layanan->workflow_steps as $langkah)
                            <li class="baris" style="gap: 8px; margin-top: 8px;"><x-icon name="check" class="ikon ikon-sedang teks-ungu" /> {{ $langkah }}</li>
                        @endforeach
                    </ol>
                @endif

                <div class="kotak-pesan jarak-atas-besar" style="background: var(--kuning-muda);">
                    <x-icon name="info" class="ikon ikon-kecil" />
                    <p>Harga disepakati setelah konsultasi lewat WhatsApp. Ketentuan revisi disepakati saat konsultasi.</p>
                </div>

                <div class="baris" style="flex-wrap: wrap;">
                    <a href="{{ route('pesanan.create', $layanan->slug) }}" class="tombol tombol-gelap">Ajukan Pesanan</a>
                    <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry($layanan) }}" target="_blank" rel="noopener" class="tombol">Tanya via WhatsApp</a>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($layananLain->isNotEmpty())
    <section style="background: var(--pasir);">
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
