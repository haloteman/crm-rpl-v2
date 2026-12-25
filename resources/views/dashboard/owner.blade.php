@php
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $ringkas = fn ($x) => $x >= 1000000 ? rtrim(rtrim(number_format($x / 1000000, 1, ',', '.'), '0'), ',').' jt' : ($x >= 1000 ? round($x / 1000).' rb' : (string) $x);
    $selisih = $d['bersihLalu'] > 0 ? round(($d['bersih'] - $d['bersihLalu']) / $d['bersihLalu'] * 100) : null;
    $p = $d['proyek'];
    $maksLayanan = max(1, $d['layanan']->max('jumlah'));
@endphp

<x-dash.header eyebrow="Dashboard Bisnis" peran="Owner">
    <a href="{{ route('pesanan-masuk.index') }}" class="btn-primary">Lihat pesanan</a>
    <a href="{{ route('rekap.index') }}" class="btn-outline">Rekap bagi hasil</a>
    <a href="{{ route('pendapatan.index') }}" class="btn-dark">Pendapatan</a>
</x-dash.header>

<x-angka class="mt-6" :items="[
    ['label' => 'Pendapatan bersih', 'nilai' => $rp($d['bersih']), 'warna' => 'lime', 'href' => route('pendapatan.index'),
     'sub' => is_null($selisih) ? now()->translatedFormat('F Y').' · bulan lalu belum ada data' : ($selisih >= 0 ? '▲ ' : '▼ ').abs($selisih).'% dari bulan lalu'],
    ['label' => 'Pesanan bulan ini', 'nilai' => $d['pesananBulanIni'], 'sub' => $d['pesananBaru']['jumlah'].' menunggu konsultasi', 'href' => route('pesanan-masuk.index')],
    ['label' => 'Proyek aktif', 'nilai' => $p['aktif'], 'sub' => $p['mendekati'].' mendekati tenggat · '.$p['terlambat'].' terlambat', 'href' => route('pemantauan.index')],
    ['label' => 'Selesai bulan ini', 'nilai' => $p['selesaiBulanIni'], 'warna' => 'ink', 'sub' => $p['selesaiTotal'].' proyek selesai total', 'href' => route('pemantauan.index', ['status' => 'selesai'])],
]" />

<x-dash.panel judul="Alur pesanan" sub="Jumlah pesanan di tiap tahap. Klik untuk melihat daftarnya." class="mt-5">
    <x-dash.alur :tahap="$d['alur']" />
</x-dash.panel>

<div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="min-w-0 space-y-5">
        <x-dash.panel judul="Pendapatan bersih 6 bulan" sub="Dari bagi hasil proyek yang sudah selesai dan lunas." :href="route('pendapatan.index')" link="Riwayat">
            <x-dash.grafik :data="$d['tren']->map(fn ($t) => ['label' => $t['bulan']->translatedFormat('M'), 'nilai' => $t['bersih'], 'teks' => $t['bersih'] > 0 ? $ringkas($t['bersih']) : '-'])" />
        </x-dash.panel>

        <x-dash.panel judul="Tenggat proyek" :jumlah="$p['aktif']" :href="route('pemantauan.index')" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['tenggat'] as $proyek)
                    <x-dash.proyek :project="$proyek" :href="route('pemantauan.show', $proyek)" tim />
                @empty
                    <x-dash.kosong teks="Tidak ada proyek yang sedang berjalan." />
                @endforelse
            </div>
        </x-dash.panel>

        <div class="grid gap-5 md:grid-cols-2">
            <x-dash.panel judul="Top customer" :href="route('pelanggan.index')" isi="">
                <ol class="divide-y divide-line">
                    @forelse ($d['topCustomer'] as $c)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <x-avatar :nama="$c['nama']" :warna="$loop->first ? 'bg-sun' : 'bg-lime'" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-bold">{{ $c['nama'] }}</span>
                                <span class="block truncate text-xs text-slate-500">{{ $c['pesanan'] }} pesanan{{ $c['segmen'] ? ' · '.$c['segmen'] : '' }}</span>
                            </span>
                            <span class="shrink-0 font-mono text-sm font-bold">Rp{{ $ringkas($c['total']) }}</span>
                        </li>
                    @empty
                        <li><x-dash.kosong teks="Belum ada pembayaran pelanggan." /></li>
                    @endforelse
                </ol>
            </x-dash.panel>

            <x-dash.panel judul="Layanan terlaris">
                <div class="space-y-3.5">
                    @forelse ($d['layanan'] as $baris)
                        <div class="flex items-center gap-3">
                            <x-ikon-layanan :layanan="$baris->service" class="size-9! [&>svg]:size-4.5!" />
                            <div class="min-w-0 flex-1">
                                <div class="flex justify-between gap-2 text-sm"><span class="truncate font-bold">{{ $baris->service->name }}</span><span class="shrink-0 text-xs">{{ $baris->jumlah }} pesanan</span></div>
                                <div class="mt-1 h-2.5 overflow-hidden rounded-full border-2 border-ink bg-white"><div class="h-full bg-violet" style="width: {{ $baris->jumlah / $maksLayanan * 100 }}%"></div></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-slate-500">Belum ada pesanan.</p>
                    @endforelse
                </div>
            </x-dash.panel>
        </div>
    </div>

    <div class="min-w-0 space-y-5">
        <x-dash.tindakan :items="[
            ['jumlah' => $d['pesananBaru']['jumlah'], 'judul' => 'Tetapkan harga', 'keterangan' => 'Pesanan menunggu konsultasi', 'href' => route('pesanan-masuk.index', ['status' => 'menunggu_konsultasi']), 'warna' => 'sun'],
            ['jumlah' => $d['menungguDp'], 'judul' => 'Menunggu DP', 'keterangan' => 'Catat bila pelanggan sudah membayar', 'href' => route('pesanan-masuk.index', ['status' => 'menunggu_dp']), 'warna' => 'white'],
            ['jumlah' => $d['menungguBagiHasil'], 'judul' => 'Isi bagi hasil', 'keterangan' => 'Proyek selesai dan lunas', 'href' => route('rekap.index'), 'warna' => 'lime'],
            ['jumlah' => $p['terlambat'], 'judul' => 'Proyek terlambat', 'keterangan' => 'Sudah lewat tenggat', 'href' => route('pemantauan.index'), 'warna' => 'coral'],
        ]" />

        <x-dash.panel judul="Kapasitas minggu ini" :href="route('kapasitas.index')" link="Atur">
            <x-dash.kapasitas :minggu="$d['kapasitas']" />
        </x-dash.panel>

        <x-dash.panel judul="Pesanan baru" :jumlah="$d['pesananBaru']['jumlah']" :href="route('pesanan-masuk.index')" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['pesananBaru']['daftar'] as $o)
                    <x-dash.pesanan :order="$o" />
                @empty
                    <x-dash.kosong teks="Tidak ada pesanan baru yang menunggu." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Ulasan pelanggan" :href="route('website.ulasan')" isi="">
            <x-dash.ulasan :rata="$d['ulasan']['rata']" :jumlah="$d['ulasan']['jumlah']" :daftar="$d['ulasan']['daftar']" />
        </x-dash.panel>
    </div>
</div>

<x-dash.panel judul="Informasi terbaru" sub="Pesanan, pembayaran, dan proyek selesai." class="mt-5" isi="">
    <ul class="grid md:grid-cols-2">
        @forelse ($d['aktivitas'] as $a)
            <li class="border-b border-line md:odd:border-r">
                <a href="{{ $a['url'] }}" class="flex items-center gap-3 px-5 py-3 hover:bg-thead">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-ink {{ $a['warna'] }}"><x-icon :name="$a['ikon']" class="size-5" /></span>
                    <span class="min-w-0 flex-1"><span class="block truncate text-sm font-bold">{{ $a['judul'] }}</span><span class="block truncate text-xs text-slate-500">{{ $a['detail'] }}</span></span>
                    <span class="shrink-0 text-[11px] text-slate-500">{{ $a['waktu']->diffForHumans(short: true) }}</span>
                </a>
            </li>
        @empty
            <li class="md:col-span-2"><x-dash.kosong teks="Belum ada aktivitas." /></li>
        @endforelse
    </ul>
</x-dash.panel>