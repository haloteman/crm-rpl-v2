@extends('layouts.base')

@section('body')
<div class="halaman-tamu">

    {{-- kolom kiri: hanya tampil di layar lebar --}}
    <aside class="tamu-kiri {{ request()->routeIs('login') ? 'ungu' : 'gelap' }}">
        <a href="{{ route('website.beranda') }}"><x-logo /></a>

        <div class="tamu-kiri-isi">
            @if (request()->routeIs('login'))
                <span class="lencana lencana-gelap">CRM</span>
                <h2 class="jarak-atas">Masuk dengan <span class="sorot">NIP</span> Anda.</h2>
                <ul class="jarak-atas-besar">
                    <li><x-icon name="check" class="ikon ikon-sedang teks-ungu" /> NIP dan password awal diberikan oleh Super Admin</li>
                    <li><x-icon name="check" class="ikon ikon-sedang teks-ungu" /> Password awal wajib diganti saat login pertama</li>
                </ul>
            @else
                <h2>Desain rapi, <span class="sorot">proses jelas.</span></h2>
                <p class="jarak-atas" style="opacity: 0.75;">Konsultasi, pesanan, dan progres proyek PT Media Creative dalam satu tempat.</p>
            @endif
        </div>

        <p class="tamu-kiri-bawah">&copy; PT Media Creative</p>

        <div class="hiasan-bulat" aria-hidden="true"></div>
        <div class="hiasan-kotak" aria-hidden="true"></div>
    </aside>

    {{-- kolom kanan: kartu form --}}
    <main class="tamu-kanan">
        <a href="{{ route('website.beranda') }}" class="tamu-logo-hp"><x-logo /></a>
        <div class="kartu">
            @yield('content')
        </div>
        @hasSection('luar-kartu')
            <div class="jarak-atas-besar teks-tengah teks-kecil teks-redup">@yield('luar-kartu')</div>
        @endif
    </main>
</div>
@endsection
