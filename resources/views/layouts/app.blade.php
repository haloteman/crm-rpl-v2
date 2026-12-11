@extends('layouts.base')

@php
    $me = auth()->user();

    // badge angka di menu (sesuai desain): pesanan menunggu konsultasi, proyek belum ditugaskan, notifikasi belum dibaca
    $badgePesanan = $me->can('order.view') ? \App\Models\Order::whereRelation('status', 'code', 'menunggu_konsultasi')->count() : 0;
    $badgePenugasan = $me->can('project.assign') ? \App\Models\Project::whereRelation('status', 'code', 'menunggu_penugasan')->count() : 0;
    $badgeNotifikasi = $me->hasRole('Customer') ? $me->unreadNotifications->count() : 0;

    $menu = [
        ['route' => 'beranda', 'label' => 'Dashboard', 'icon' => 'dashboard', 'group' => 'Menu'],

        // customer
        ['route' => 'pesanan.index', 'label' => 'Pesanan Saya', 'icon' => 'shopping-bag', 'match' => 'pesanan.*', 'permission' => 'order.own'],
        ['route' => 'chat.index', 'label' => 'Chat', 'icon' => 'chat', 'match' => 'chat.*', 'role' => 'Customer'],
        ['route' => 'notifikasi.index', 'label' => 'Notifikasi', 'icon' => 'bell', 'match' => 'notifikasi.*', 'role' => 'Customer', 'badge' => $badgeNotifikasi],
        ['route' => 'profil.show', 'label' => 'Pengaturan', 'icon' => 'settings', 'match' => 'profil.*', 'role' => 'Customer'],

        // layanan dan proyek
        ['route' => 'pesanan-masuk.index', 'label' => 'Pesanan Masuk', 'icon' => 'penawaran', 'match' => 'pesanan-masuk.*', 'permission' => 'order.view', 'group' => 'Layanan dan Proyek', 'badge' => $badgePesanan],
        ['route' => 'katalog.index', 'label' => 'Katalog Layanan', 'icon' => 'folder', 'match' => 'katalog.*', 'permission' => 'service.manage', 'group' => 'Layanan dan Proyek'],
        ['route' => 'penugasan.index', 'label' => 'Penugasan Proyek', 'icon' => 'clipboard', 'match' => 'penugasan.*', 'permission' => 'project.assign', 'group' => 'Layanan dan Proyek', 'badge' => $badgePenugasan],
        ['route' => 'pemantauan.index', 'label' => 'Pemantauan Proyek', 'icon' => 'monitor', 'match' => 'pemantauan.*', 'anyrole' => ['Owner', 'Kepala Staf Desainer'], 'group' => 'Layanan dan Proyek'],
        ['route' => 'proyek-saya.index', 'label' => 'Proyek Saya', 'icon' => 'star', 'match' => 'proyek-saya.*', 'permission' => 'order.assigned', 'group' => 'Layanan dan Proyek'],
        ['route' => 'chat.index', 'label' => 'Chat Proyek', 'icon' => 'chat', 'match' => 'chat.*', 'anyrole' => ['Desainer', 'Kepala Staf Desainer'], 'group' => 'Layanan dan Proyek'],
        ['route' => 'kapasitas.index', 'label' => 'Kapasitas Mingguan', 'icon' => 'calendar', 'match' => 'kapasitas.*', 'role' => 'Owner', 'group' => 'Layanan dan Proyek'],

        // keuangan (Owner)
        ['route' => 'pendapatan.index', 'label' => 'Riwayat Pendapatan', 'icon' => 'pembayaran', 'match' => 'pendapatan.*', 'permission' => 'revenue.view', 'group' => 'Keuangan'],
        ['route' => 'skema.index', 'label' => 'Skema Bagi Hasil', 'icon' => 'chart-pie', 'match' => 'skema.*', 'permission' => 'revenue.manage', 'group' => 'Keuangan'],
        ['route' => 'rekap.index', 'label' => 'Rekap Bagi Hasil', 'icon' => 'chart-bar', 'match' => 'rekap.*', 'permission' => 'revenue.view', 'group' => 'Keuangan'],

        // marketing
        ['route' => 'segmentasi.index', 'label' => 'Segmentasi RFM', 'icon' => 'chart-bar', 'match' => 'segmentasi.*', 'permission' => 'marketing.view', 'group' => 'Marketing'],
        ['route' => 'template-promo.index', 'label' => 'Template Promo', 'icon' => 'gift', 'match' => 'template-promo.*', 'permission' => 'marketing.send', 'group' => 'Marketing'],
        ['route' => 'kirim-promo.index', 'label' => 'Kirim Promo', 'icon' => 'paper-airplane', 'match' => 'kirim-promo.*', 'permission' => 'marketing.send', 'group' => 'Marketing'],
        ['route' => 'pantau-marketing.index', 'label' => 'Pantau Marketing', 'icon' => 'monitor', 'match' => 'pantau-marketing.*', 'role' => 'Owner', 'group' => 'Marketing'],
        ['route' => 'pengaturan-rfm.edit', 'label' => 'Pengaturan RFM', 'icon' => 'settings', 'match' => 'pengaturan-rfm.*', 'role' => 'Owner', 'group' => 'Marketing'],

        // pelanggan dan akses
        ['route' => 'pelanggan.index', 'label' => 'Data Pelanggan', 'icon' => 'customer', 'match' => 'pelanggan.*', 'permission' => 'customer.view', 'group' => 'Pelanggan dan Akses'],
        ['route' => 'users.index', 'label' => 'User Management', 'icon' => 'user-cog', 'match' => 'users.*', 'permission' => 'user.view', 'group' => 'Pelanggan dan Akses'],
    ];

    $menu = array_filter($menu, function ($item) use ($me) {
        if (isset($item['role'])) {
            return $me->hasRole($item['role']);
        }

        if (isset($item['anyrole'])) {
            return $me->hasAnyRole($item['anyrole']);
        }

        return ! isset($item['permission']) || $me->can($item['permission']);
    });

    $inisial = collect(preg_split('/\s+/', trim($me->name)))
        ->filter()->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp

@section('body')
@if ($me->hasRole('Customer'))
    {{-- portal customer: navbar di atas --}}
    <div x-data="{ menu: false }" class="min-h-screen">
        <header class="sticky top-0 z-20 border-b-2 border-ink bg-white">
            <div class="mx-auto flex h-16 max-w-6xl items-center gap-5 px-4">
                <a href="{{ route('website.beranda') }}"><x-logo /></a>

                <nav class="hidden items-center gap-1 text-sm md:flex">
                    @foreach ($menu as $item)
                        @php $active = request()->routeIs($item['match'] ?? $item['route']); @endphp
                        <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                           class="inline-flex items-center gap-1.5 rounded-lg border-2 px-3 py-1.5 font-semibold {{ $active ? 'border-ink bg-lime shadow-hard-sm' : 'border-transparent hover:border-ink' }}">
                            {{ $item['label'] }}
                            @if (! empty($item['badge'])) <span class="rounded-full bg-coral px-1.5 text-[10px] font-bold leading-4 text-white">{{ $item['badge'] }}</span> @endif
                        </a>
                    @endforeach
                </nav>

                <div class="ml-auto hidden items-center gap-3 md:flex">
                    <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry() }}" target="_blank" rel="noopener" class="btn bg-sun py-1.5 text-[13px]">
                        <x-icon name="chat" class="size-4" /> Tanya via WhatsApp
                    </a>
                    <span class="flex items-center gap-2 rounded-full border-2 border-ink bg-white py-1 pl-1 pr-3 text-sm font-semibold">
                        <span class="flex size-7 items-center justify-center rounded-full border-2 border-ink bg-lime text-[11px] font-bold">{{ $inisial }}</span>
                        {{ $me->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline py-1.5 text-[13px]">Keluar</button>
                    </form>
                </div>

                <button type="button" class="ml-auto md:hidden" @click="menu = ! menu" aria-label="Buka menu"><x-icon name="menu" class="size-6" /></button>
            </div>

            <nav x-show="menu" x-cloak class="flex flex-col gap-1 border-t-2 border-ink px-4 py-3 text-sm md:hidden">
                @foreach ($menu as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center justify-between rounded-lg px-3 py-2 font-semibold">
                        {{ $item['label'] }}
                        @if (! empty($item['badge'])) <span class="rounded-full bg-coral px-1.5 text-[10px] font-bold leading-4 text-white">{{ $item['badge'] }}</span> @endif
                    </a>
                @endforeach
                <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry() }}" target="_blank" rel="noopener" class="btn bg-sun mt-2">Tanya via WhatsApp</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline mt-2 w-full">Keluar</button>
                </form>
            </nav>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8">
            @include('layouts.status')
            @yield('content')
        </main>
    </div>
@else
    {{-- CRM internal: sidebar di kiri --}}
    <div x-data="{ sidebar: false }" class="min-h-screen">
        <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-30 bg-ink/50 lg:hidden"></div>

        <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-40 flex w-[256px] flex-col border-r-2 border-ink bg-paper transition-transform">
            <div class="px-6 pt-6">
                <a href="{{ route('beranda') }}"><x-logo /></a>
            </div>

            <nav class="mt-5 flex-1 overflow-y-auto px-4 pb-4">
                @php $grupSebelumnya = null; @endphp
                @foreach ($menu as $item)
                    @php $active = request()->routeIs($item['match'] ?? $item['route']); @endphp
                    @if (isset($item['group']) && $item['group'] !== $grupSebelumnya)
                        <div class="mb-2 mt-4 px-2 text-[11px] font-bold uppercase tracking-[0.12em] text-slate-600 first:mt-0">{{ $item['group'] }}</div>
                        @php $grupSebelumnya = $item['group']; @endphp
                    @endif
                    <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                       class="mb-1 flex min-h-11 items-center gap-3 rounded-xl border-2 px-3 py-2 text-sm {{ $active ? 'border-ink bg-lime font-bold shadow-hard-sm' : 'border-transparent font-medium hover:border-ink' }}">
                        <x-icon :name="$item['icon']" class="size-5 shrink-0" />
                        <span class="flex-1 leading-tight">{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="rounded-full border-2 border-ink bg-coral px-1.5 text-[11px] font-bold leading-4">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- kartu pengguna --}}
            <div class="m-4 rounded-2xl border-2 border-ink bg-white p-4">
                <div class="flex items-center gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs font-bold">{{ $inisial }}</span>
                    <div class="min-w-0">
                        <div class="truncate text-sm font-bold">{{ $me->name }}</div>
                        <div class="font-mono text-xs text-slate-600">{{ $me->internalProfile?->nip }}</div>
                    </div>
                </div>
                <span class="badge badge-green mt-3">{{ $me->getRoleNames()->first() }}</span>
                <a href="{{ route('password.edit') }}" class="btn-outline mt-3 w-full py-2 text-[13px]">
                    <x-icon name="key" class="size-4" /> Ganti password
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline mt-2 w-full py-2 text-[13px]">
                        <x-icon name="logout" class="size-4" /> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="lg:pl-[256px]">
            <header class="flex h-12 items-center justify-between gap-3 border-b-2 border-ink bg-paper px-4 text-xs sm:px-8">
                <div class="flex items-center gap-2">
                    <button type="button" class="lg:hidden" @click="sidebar = true" aria-label="Buka menu"><x-icon name="menu" class="size-5" /></button>
                    <x-icon name="clock" class="hidden size-4 sm:block" />
                    <span class="hidden sm:inline">Sesi aktif. Berakhir otomatis setelah 12 jam tanpa aktivitas.</span>
                </div>
                <span class="text-slate-600">{{ now()->translatedFormat('l, d F Y') }}</span>
            </header>

            <main class="p-4 sm:p-8">
                @include('layouts.status')
                @yield('content')
            </main>
        </div>
    </div>
@endif
@endsection