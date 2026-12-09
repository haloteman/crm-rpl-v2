@extends('layouts.website')
@section('title', 'Kontak')

@section('content')
<section class="wadah" style="padding-top: 64px;">
    <h1 class="hero-judul" style="margin-top: 0; font-size: 48px;">Ada yang ingin <span class="sorot">ditanyakan?</span></h1>
    <p class="jarak-atas teks-redup">Hubungi kami lewat WhatsApp tanpa perlu membuat akun.</p>

    <div class="grid-2 jarak-atas-besar" style="gap: 20px; align-items: stretch;">
        <div>
            <div class="kartu kartu-isi kartu-lime">
                <p class="label-atas" style="color: var(--tinta);">WhatsApp Admin</p>
                <div class="angka-besar" style="color: var(--tinta); font-size: 24px; margin-top: 8px;">+{{ $waAdmin }}</div>
                <p class="teks-kecil" style="margin-top: 8px;">Pertanyaan umum dijawab Admin. Setelah Anda mengajukan pesanan, konsultasi dilanjutkan dengan Owner.</p>
                <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry() }}" target="_blank" rel="noopener" class="tombol tombol-gelap jarak-atas">Chat via WhatsApp</a>
            </div>
            <dl class="kartu daftar-info jarak-atas-besar">
                <div><dt class="label-atas">Email</dt><dd>Mediacreative@gmail.com</dd></div>
                <div><dt class="label-atas">Alamat</dt><dd>JL. Raya Bogor, No. 123, Jakarta</dd></div>
                <div><dt class="label-atas">Jam Layanan</dt><dd>09.00 - 20.00 WIB</dd></div>
            </dl>
        </div>

        {{-- peta lokasi, isi $lokasiPeta dengan alamat seperti yang diketik di Google Maps --}}
        @php $lokasiPeta = 'Nama tempat atau alamat lengkap, Kota'; @endphp
        <div class="kartu peta">
            <iframe title="Peta lokasi perusahaan"
                    src="https://www.google.com/maps?q={{ urlencode($lokasiPeta) }}&output=embed"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    </div>
</section>

@include('website.cta')
@endsection
