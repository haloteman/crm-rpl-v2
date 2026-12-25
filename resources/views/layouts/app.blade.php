@extends('layouts.base')

@php
    $me = auth()->user();
    $customer = $me->hasRole('Customer');

    // ---- angka notifikasi di menu ----
    // hanya menghitung hal baru sejak menu itu terakhir dibuka
    $sejak = fn ($menu, $awal = '1970-01-02 00:00:00') => $me->meta['menu_dilihat'][$menu] ?? $awal;
    $badgePesananMasuk = $me->can('order.view') ? \App\Models\Order::whereRelation('status', 'code', 'menunggu_konsultasi')->where('created_at', '>', $sejak('pesanan-masuk.index'))->count() : 0;
    $badgePenugasan = $me->can('project.assign') ? \App\Models\Project::whereRelation('status', 'code', 'menunggu_penugasan')->where('created_at', '>', $sejak('penugasan.index'))->count() : 0;

    // pelanggan baru (kalau menu belum pernah dibuka: 7 hari terakhir)
    $badgePelangganBaru = $me->can('customer.view') ? \App\Models\User::role('Customer')->where('created_at', '>', $sejak('pelanggan.index', now()->subDays(7)->toDateTimeString()))->count() : 0;

    // pesan chat yang belum dibaca (customer, desainer, kepala staf)
    $badgeChat = 0;
    if ($me->hasAnyRole(['Customer', 'Desainer', 'Kepala Staf Desainer'])) {
        $badgeChat = \App\Models\ChatParticipant::with('chat')->where('user_id', $me->id)->whereNull('left_at')->get()
            ->sum(fn ($peserta) => $peserta->jumlahBelumDibaca());
    }

    // customer: angka tetap ada sampai notifikasinya diklik (atau "tandai semua dibaca"), seperti chat
    $badgeNotifikasi = $customer ? $me->unreadNotifications->count() : 0;
    $badgePesananSaya = $customer
        ? $me->unreadNotifications->where('created_at', '>', $sejak('pesanan.index'))->map(fn ($n) => $n->data['order_code'] ?? null)->filter()->unique()->count()
        : 0;

    $menu = [
        ['route' => 'beranda', 'label' => 'Dashboard', 'icon' => 'dashboard', 'group' => 'Menu'],

        // customer
        ['route' => 'pesanan.index', 'label' => 'Pesanan Saya', 'icon' => 'shopping-bag', 'match' => 'pesanan.*', 'permission' => 'order.own', 'badge' => $badgePesananSaya],
        ['route' => 'chat.index', 'label' => 'Chat', 'icon' => 'chat', 'match' => 'chat.*', 'role' => 'Customer', 'badge' => $badgeChat],
        ['route' => 'notifikasi.index', 'label' => 'Notifikasi', 'icon' => 'bell', 'match' => 'notifikasi.*', 'role' => 'Customer', 'badge' => $badgeNotifikasi],
        ['route' => 'profil.show', 'label' => 'Pengaturan', 'icon' => 'settings', 'match' => 'profil.*', 'role' => 'Customer'],

        // layanan dan proyek
        ['route' => 'pesanan-masuk.index', 'label' => 'Pesanan Masuk', 'icon' => 'penawaran', 'match' => 'pesanan-masuk.*', 'permission' => 'order.view', 'group' => 'Layanan dan Proyek', 'badge' => $badgePesananMasuk],
        ['route' => 'katalog.index', 'label' => 'Katalog Layanan', 'icon' => 'folder', 'match' => 'katalog.*', 'permission' => 'service.manage', 'group' => 'Layanan dan Proyek'],
        ['route' => 'penugasan.index', 'label' => 'Penugasan Proyek', 'icon' => 'clipboard', 'match' => 'penugasan.*', 'permission' => 'project.assign', 'group' => 'Layanan dan Proyek', 'badge' => $badgePenugasan],
        ['route' => 'pemantauan.index', 'label' => 'Pemantauan Proyek', 'icon' => 'monitor', 'match' => 'pemantauan.*', 'anyrole' => ['Owner', 'Kepala Staf Desainer'], 'group' => 'Layanan dan Proyek'],
        ['route' => 'proyek-saya.index', 'label' => 'Proyek Saya', 'icon' => 'star', 'match' => 'proyek-saya.*', 'permission' => 'order.assigned', 'group' => 'Layanan dan Proyek'],
        ['route' => 'chat.index', 'label' => 'Chat Proyek', 'icon' => 'chat', 'match' => 'chat.*', 'anyrole' => ['Desainer', 'Kepala Staf Desainer'], 'group' => 'Layanan dan Proyek', 'badge' => $badgeChat],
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
        ['route' => 'pelanggan.index', 'label' => 'Data Pelanggan', 'icon' => 'customer', 'match' => 'pelanggan.*', 'permission' => 'customer.view', 'group' => 'Pelanggan dan Akses', 'badge' => $badgePelangganBaru],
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
@if ($customer)
    {{-- portal customer: navbar di atas --}}
    <div x-data="{ menu: false }" class="min-h-screen">
                <header class="sticky top-0 z-20 border-b-2 border-ink bg-white">
            <div class="mx-auto flex h-16 max-w-6xl items-center gap-3 px-4 xl:gap-5">
                <a href="{{ route('website.beranda') }}" class="shrink-0"><x-logo /></a>

                <nav class="hidden items-center gap-0.5 text-[13px] lg:flex xl:gap-1 xl:text-sm">
                    {{-- kembali ke website company profile --}}
                    <a href="{{ route('website.beranda') }}" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border-2 border-ink bg-white px-2 py-1.5 font-semibold shadow-hard-sm hover:bg-lime-tint xl:px-3"
                        <x-icon name="home" class="size-4" /> Beranda
                    </a>
                    @foreach ($menu as $item)
                        @php $active = request()->routeIs($item['match'] ?? $item['route']); @endphp
                        <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                           class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg border-2 px-2 py-1.5 font-semibold xl:px-3 {{ $active ? 'border-ink bg-lime shadow-hard-sm' : 'border-transparent hover:border-ink' }}">
                            {{ $item['label'] }}
                            @if (! empty($item['badge'])) <span class="rounded-full bg-coral px-1.5 text-[10px] font-bold leading-4 text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span> @endif
                        </a>
                    @endforeach
                </nav>

                <div class="ml-auto hidden items-center gap-2 lg:flex">
                    <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry() }}" target="_blank" rel="noopener"
                       title="Tanya via WhatsApp" aria-label="Tanya via WhatsApp"
                       class="btn whitespace-nowrap bg-sun px-3 py-1.5 text-xs shadow-[2px_2px_0_0_#121826]">
                        <x-icon name="chat" class="size-3.5" /> <span class="hidden xl:inline">Tanya via WhatsApp</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-outline whitespace-nowrap px-3 py-1.5 text-xs shadow-[2px_2px_0_0_#121826]">Keluar</button>
                    </form>
                </div>

                <button type="button" class="relative ml-auto lg:hidden" @click="menu = ! menu" aria-label="Buka menu">
                    <x-icon name="menu" class="size-6" />
                    @if (($badgeNotifikasi + $badgeChat) > 0) <span class="absolute -right-1 -top-1 size-2.5 rounded-full border border-ink bg-coral"></span> @endif
                </button>
            </div>

            <nav x-show="menu" x-cloak class="flex flex-col gap-1 border-t-2 border-ink px-4 py-3 text-sm lg:hidden">
                <a href="{{ route('website.beranda') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 font-semibold"><x-icon name="home" class="size-4" /> Beranda</a>
                @foreach ($menu as $item)
                    <a href="{{ route($item['route']) }}" class="flex items-center justify-between rounded-lg px-3 py-2 font-semibold">
                        {{ $item['label'] }}
                        @if (! empty($item['badge'])) <span class="rounded-full bg-coral px-1.5 text-[10px] font-bold leading-4 text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span> @endif
                    </a>
                @endforeach
                <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry() }}" target="_blank" rel="noopener" class="btn bg-sun mt-2 py-2 text-xs">Tanya via WhatsApp</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline mt-2 w-full py-2 text-xs">Keluar</button>
                </form>
            </nav>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8">
            @include('layouts.status')
            @yield('content')
        </main>
    </div>
@else
    {{-- CRM internal: sidebar di kiri, kartu user di kanan atas --}}
    <div x-data="{ sidebar: false }" class="min-h-screen">
        <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-30 bg-ink/50 lg:hidden"></div>

        <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-40 flex w-[256px] flex-col border-r-2 border-ink bg-paper transition-transform">
            <div class="px-6 pt-6">
                <a href="{{ route('beranda') }}"><x-logo /></a>
            </div>

            <nav class="mt-5 flex-1 overflow-y-auto px-4 pb-6">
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
                            <span class="rounded-full border-2 border-ink bg-coral px-1.5 text-[11px] font-bold leading-4">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="lg:pl-[256px]">
            <header class="relative z-20 flex h-16 items-center justify-between gap-3 border-b-2 border-ink bg-paper px-4 text-xs sm:px-8">
                <div class="flex min-w-0 items-center gap-2">
                    <button type="button" class="lg:hidden" @click="sidebar = true" aria-label="Buka menu"><x-icon name="menu" class="size-5" /></button>
                </div>

                <div class="flex items-center gap-4">
                    <span class="hidden text-slate-600 md:inline">{{ now()->translatedFormat('l, d F Y') }}</span>

                    {{-- kartu user, pojok kanan atas --}}
                    <div class="relative" x-data="{ akun: false }" @keydown.escape.window="akun = false">
                        <button type="button" @click="akun = ! akun" :aria-expanded="akun" aria-haspopup="true"
                                class="flex items-center gap-2 rounded-full border-2 border-ink bg-white py-1 pl-1 pr-3 text-sm font-semibold shadow-hard-sm hover:bg-lime-tint">
                            <span class="flex size-8 items-center justify-center rounded-full border-2 border-ink bg-lime text-[11px] font-bold">{{ $inisial }}</span>
                            <span class="hidden max-w-[140px] truncate sm:inline">{{ $me->name }}</span>
                            <x-icon name="chevron-right" class="size-4 rotate-90 transition" x-bind:class="akun && '-rotate-90'" />
                        </button>

                        <div x-show="akun" x-cloak x-transition.origin.top.right @click.outside="akun = false"
                             class="card absolute right-0 top-full z-50 mt-3 w-[300px] p-4 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="flex size-12 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime text-sm font-bold">{{ $inisial }}</span>
                                <div class="min-w-0">
                                    <div class="truncate font-bold">{{ $me->name }}</div>
                                    <div class="font-mono text-xs text-slate-600">{{ $me->internalProfile?->nip }}</div>
                                </div>
                            </div>
                            <span class="badge badge-sun mt-3">{{ $me->getRoleNames()->first() }}</span>
                            <a href="{{ route('password.edit') }}" class="btn-outline mt-3 w-full">
                                <x-icon name="key" class="size-4" /> Ganti password
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-outline mt-2 w-full">
                                    <x-icon name="logout" class="size-4" /> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-8">
                @include('layouts.status')
                @yield('content')
            </main>
        </div>
    </div>
@endif
@endsection
