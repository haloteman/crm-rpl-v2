@extends('layouts.base')

@php
    $menu = [
        ['route' => 'website.beranda', 'label' => 'Beranda'],
        ['route' => 'website.tentang-kami', 'label' => 'Tentang Kami'],
        ['route' => 'website.layanan', 'label' => 'Layanan', 'match' => 'website.layanan*'],
        ['route' => 'website.kontak', 'label' => 'Kontak'],
    ];
    $layananFooter = \App\Models\Service::where('is_active', true)->orderBy('sort_order')->pluck('name');
@endphp

@section('body')
<header class="navbar">
    <div class="wadah navbar-isi">
        <a href="{{ route('website.beranda') }}"><x-logo /></a>

        <nav class="navbar-menu" style="margin-left: auto;">
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}"
                   class="navbar-link {{ request()->routeIs($item['match'] ?? $item['route']) ? 'aktif' : '' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="navbar-kanan">
            @auth
                <a href="{{ route('beranda') }}" class="tombol tombol-gelap tombol-kecil">Panel Saya</a>
            @else
                <a href="{{ route('customer.login') }}" class="tombol tombol-kecil">Masuk</a>
                <a href="{{ route('customer.register') }}" class="tombol tombol-gelap tombol-kecil">Daftar</a>
            @endauth
        </div>

        <button type="button" class="tombol-menu-hp" onclick="tukarTampil('menu-hp')" aria-label="Buka menu"><x-icon name="menu" /></button>
    </div>

    {{-- menu versi HP --}}
    <nav id="menu-hp" class="navbar-hp">
        @foreach ($menu as $item)
            <a href="{{ route($item['route']) }}" class="navbar-link">{{ $item['label'] }}</a>
        @endforeach
        @auth
            <a href="{{ route('beranda') }}" class="tombol tombol-gelap jarak-atas">Panel Saya</a>
        @else
            <a href="{{ route('customer.login') }}" class="tombol jarak-atas">Masuk</a>
            <a href="{{ route('customer.register') }}" class="tombol tombol-gelap jarak-atas">Daftar</a>
        @endauth
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="wadah grid-4">
        <div>
            <x-logo />
            <p class="footer-redup jarak-atas">PT Media Creative, jasa desain logo, kaos, editing video, foto, poster, flyer, dan banner.</p>
        </div>
        <div>
            <div class="footer-judul">Layanan</div>
            <ul class="footer-redup">
                @foreach ($layananFooter as $nama)
                    <li>{{ $nama }}</li>
                @endforeach
            </ul>
        </div>
        <div>
            <div class="footer-judul">Perusahaan</div>
            <ul class="footer-redup">
                <li><a href="{{ route('website.tentang-kami') }}">Tentang Kami</a></li>
                <li><a href="{{ route('website.kontak') }}">Kontak</a></li>
                <li><a href="{{ route('customer.login') }}">Masuk</a></li>
                <li><a href="{{ route('customer.register') }}">Daftar</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-judul">Kontak</div>
            <ul class="footer-redup">
                <li>WhatsApp: +{{ \App\Models\SystemSetting::get('wa_admin') }}</li>
                <li>Email: Mediacreative@gmail.com</li>
                <li>PT Media Creative</li>
            </ul>
        </div>
    </div>
    <div class="wadah footer-bawah">&copy; PT Media Creative</div>
</footer>
@endsection
