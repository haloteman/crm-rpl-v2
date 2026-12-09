@extends('layouts.base')

@php
    $menu = [
        ['route' => 'beranda', 'label' => 'Dashboard', 'icon' => 'dashboard'],
        ['route' => 'pesanan.index', 'label' => 'Pesanan Saya', 'icon' => 'shopping-bag', 'match' => 'pesanan.*', 'permission' => 'order.own'],
        ['route' => 'chat.index', 'label' => 'Chat Proyek', 'icon' => 'envelope', 'match' => 'chat.*', 'permission' => ['order.own', 'order.assigned']],
        ['route' => 'notifikasi.index', 'label' => 'Notifikasi', 'icon' => 'bell', 'match' => 'notifikasi.*', 'role' => 'Customer'],
        ['route' => 'profil.show', 'label' => 'Pengaturan', 'icon' => 'settings', 'match' => 'profil.*', 'role' => 'Customer'],
        ['route' => 'pelanggan.index', 'label' => 'Data Pelanggan', 'icon' => 'customer', 'match' => 'pelanggan.*', 'permission' => 'customer.view'],
        ['route' => 'katalog.index', 'label' => 'Katalog Layanan', 'icon' => 'folder', 'match' => 'katalog.*', 'permission' => 'service.manage'],
        ['route' => 'pesanan-masuk.index', 'label' => 'Pesanan Masuk', 'icon' => 'penawaran', 'match' => 'pesanan-masuk.*', 'permission' => 'order.view'],
        ['route' => 'penugasan.index', 'label' => 'Proyek Belum Ditugaskan', 'icon' => 'plus', 'match' => 'penugasan.*', 'permission' => 'project.assign'],
        ['route' => 'pemantauan.index', 'label' => 'Pemantauan Proyek', 'icon' => 'trend-up', 'match' => 'pemantauan.*', 'role' => 'Owner|Kepala Staf Desainer'],
        ['route' => 'proyek-saya.index', 'label' => 'Proyek Saya', 'icon' => 'document', 'match' => 'proyek-saya.*', 'permission' => 'order.assigned'],
        ['route' => 'kapasitas.index', 'label' => 'Kapasitas Mingguan', 'icon' => 'calendar', 'match' => 'kapasitas.*', 'role' => 'Owner'],
        ['route' => 'pendapatan.index', 'label' => 'Riwayat Pendapatan', 'icon' => 'pembayaran', 'match' => 'pendapatan.*', 'permission' => 'revenue.view'],
        ['route' => 'skema.index', 'label' => 'Skema Bagi Hasil', 'icon' => 'kesepakatan', 'match' => 'skema.*', 'permission' => 'revenue.manage'],
        ['route' => 'rekap.index', 'label' => 'Rekap Bagi Hasil', 'icon' => 'shapes', 'match' => 'rekap.*', 'permission' => 'revenue.view'],
        ['route' => 'users.index', 'label' => 'User Management', 'icon' => 'user-cog', 'match' => 'users.*', 'permission' => 'user.view'],
    ];

    $menu = array_filter($menu, function ($item) {
        if (isset($item['role'])) {
            return auth()->user()->hasRole($item['role']);
        }

        return ! isset($item['permission']) || auth()->user()->canAny((array) $item['permission']);
    });

    $me = auth()->user();
    $inisial = collect(preg_split('/\s+/', trim($me->name)))
        ->filter()->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp

@section('body')
@if ($me->hasRole('Customer'))
    {{-- portal customer: navbar di atas --}}
    <header class="navbar">
        <div class="wadah navbar-isi">
            <a href="{{ route('website.beranda') }}"><x-logo /></a>

            <nav class="navbar-menu">
                @foreach ($menu as $item)
                    <a href="{{ route($item['route']) }}"
                       class="navbar-link {{ request()->routeIs($item['match'] ?? $item['route']) ? 'aktif' : '' }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="navbar-kanan">
                <span>{{ $me->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="tombol tombol-kecil">Keluar</button>
                </form>
            </div>

            <button type="button" class="tombol-menu-hp" onclick="tukarTampil('menu-hp')" aria-label="Buka menu"><x-icon name="menu" /></button>
        </div>

        {{-- menu versi HP --}}
        <nav id="menu-hp" class="navbar-hp">
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}" class="navbar-link">{{ $item['label'] }}</a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="tombol tombol-penuh jarak-atas">Keluar</button>
            </form>
        </nav>
    </header>

    <main class="wadah isi-customer">
        @include('layouts.status')
        @yield('content')
    </main>
@else
    {{-- CRM internal: sidebar di kiri --}}

    {{-- bar atas khusus HP, berisi tombol buka sidebar --}}
    <div class="bar-hp">
        <button type="button" onclick="tukarTampil('sidebar')" aria-label="Buka menu"><x-icon name="menu" /></button>
        <x-logo />
    </div>

    <aside id="sidebar" class="sidebar">
        <div class="sidebar-logo baris-antara">
            <a href="{{ route('beranda') }}"><x-logo /></a>
            <button type="button" class="tutup-sidebar" onclick="tukarTampil('sidebar')" aria-label="Tutup menu"><x-icon name="x-mark" /></button>
        </div>

        <nav class="sidebar-menu">
            <div class="sidebar-judul">Menu</div>
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}"
                   class="menu-link {{ request()->routeIs($item['match'] ?? $item['route']) ? 'aktif' : '' }}">
                    <x-icon :name="$item['icon']" class="ikon ikon-sedang" />
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- kartu pengguna --}}
        <div class="kartu-pengguna">
            <div class="baris">
                <span class="bulatan bulatan-lime">{{ $inisial }}</span>
                <div>
                    <div class="tebal teks-kecil">{{ $me->name }}</div>
                    <div class="kode teks-redup">{{ $me->internalProfile?->nip }}</div>
                </div>
            </div>
            <span class="lencana lencana-hijau jarak-atas">{{ $me->getRoleNames()->first() }}</span>
            <a href="{{ route('password.edit') }}" class="tombol">
                <x-icon name="key" class="ikon ikon-kecil" /> Ganti password
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="tombol">
                    <x-icon name="logout" class="ikon ikon-kecil" /> Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="isi-halaman">
        @include('layouts.status')
        @yield('content')
    </main>
@endif
@endsection
