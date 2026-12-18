@php
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $ringkas = fn ($x) => $x >= 1000000 ? 'Rp'.rtrim(rtrim(number_format($x / 1000000, 1, ',', '.'), '0'), ',').' jt' : ($x >= 1000 ? 'Rp'.round($x / 1000).' rb' : 'Rp'.$x);
    $selisih = $d['bersihLalu'] > 0 ? round(($d['bersih'] - $d['bersihLalu']) / $d['bersihLalu'] * 100) : null;
    $maks = max(1, $d['tren']->max('bersih'));
    $p = $d['proyek'];
    $warnaKapasitas = ['available' => 'bg-lime', 'almost_full' => 'bg-sun', 'full' => 'bg-coral'];
    $labelKapasitas = ['available' => 'Tersedia', 'almost_full' => 'Hampir penuh', 'full' => 'Penuh'];
    $minggu = $d['kapasitas'][0];
@endphp

<x-dash.header eyebrow="Dashboard Bisnis" peran="Owner" />

<div class="mt-6 grid gap-5 lg:grid-cols-4">
    <section class="card relative overflow-hidden bg-lime p-6 sm:col-span-2">
        <div class="absolute -bottom-10 -right-10 size-40 rounded-full border-2 border-ink bg-sun"></div>
        <p class="relative text-[11px] font-bold uppercase tracking-[0.12em]">Pendapatan bersih · {{ now()->translatedFormat('F Y') }}</p>
        <div class="relative mt-3 font-display text-5xl font-extrabold leading-none sm:text-6xl">{{ $rp($d['bersih']) }}</div>
        <div class="relative mt-4 flex flex-wrap items-center gap-2">
            @if (! is_null($selisih))
                <span class="badge bg-white shadow-hard-sm">{{ $selisih >= 0 ? '▲' : '▼' }} {{ abs($selisih) }}% dari bulan lalu</span>
            @else
                <span class="badge bg-white shadow-hard-sm">Bulan lalu belum ada data</span>
            @endif
            @if ($d['menungguBagiHasil'])
                <a href="{{ route('rekap.index') }}" class="badge bg-ink text-white shadow-hard-sm">{{ $d['menungguBagiHasil'] }} proyek menunggu dibagi →</a>
            @endif
        </div>
    </section>

    <x-dash.stat label="Pesanan baru" :value="$d['pesananBaru']['jumlah']" sub="menunggu konsultasi" warna="sun" ikon="penawaran" :href="route('pesanan-masuk.index', ['status' => 'menunggu_konsultasi'])" />
    <x-dash.stat label="Proyek selesai" :value="$p['selesaiBulanIni']" :sub="'bulan ini · '.$p['selesaiTotal'].' total'" warna="violet" ikon="check-circle" :href="route('pemantauan.index', ['status' => 'selesai'])" />
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-3">
    <x-dash.panel judul="Pendapatan bersih 6 bulan" ikon="chart-bar" :href="route('pendapatan.index')" link="Riwayat" class="lg:col-span-2">
        <div class="flex h-48 items-end gap-3 sm:gap-5">
            @foreach ($d['tren'] as $t)
                @php $aktif = $loop->last; $tinggi = $t['bersih'] > 0 ? max(6, round($t['bersih'] / $maks * 100)) : 3; @endphp
                <div class="flex h-full flex-1 flex-col justify-end gap-1.5 text-center">
                    <span class="text-[11px] font-bold">{{ $t['bersih'] > 0 ? $ringkas($t['bersih']) : '-' }}</span>
                    <div class="rounded-t-lg border-2 border-ink shadow-hard-sm {{ $aktif ? 'bg-lime' : 'bg-white' }}" style="height: {{ $tinggi }}%"></div>
                    <span class="text-[11px] font-bold uppercase tracking-wider {{ $aktif ? 'text-violet' : 'text-slate-500' }}">{{ $t['bulan']->translatedFormat('M') }}</span>
                </div>
            @endforeach
        </div>
        <p class="mt-4 border-t-2 border-dashed border-ink/30 pt-3 text-xs text-slate-500">Dihitung dari bagi hasil proyek yang sudah selesai dan lunas.</p>
    </x-dash.panel>

    <x-dash.panel judul="Kapasitas minggu ini" ikon="calendar" :href="route('kapasitas.index')" link="Atur">
        <div class="flex items-end justify-between gap-3">
            <div class="font-display text-5xl font-extrabold leading-none">{{ $minggu['terisi'] }}<span class="text-2xl text-slate-400">/{{ $minggu['kapasitas'] }}</span></div>
            <span class="badge shadow-hard-sm {{ $warnaKapasitas[$minggu['status']] }}">{{ $labelKapasitas[$minggu['status']] }}</span>
        </div>
        <p class="mt-1 text-xs text-slate-500">{{ $minggu['awal_minggu']->translatedFormat('d M') }} – {{ $minggu['akhir_minggu']->translatedFormat('d M') }} · sisa {{ $minggu['sisa'] }} slot</p>
        @if ($minggu['kapasitas'] > 0 && $minggu['kapasitas'] <= 24)
            <div class="mt-4 flex flex-wrap gap-1.5">
                @for ($i = 1; $i <= $minggu['kapasitas']; $i++)
                    <span class="size-5 rounded border-2 border-ink {{ $i <= $minggu['terisi'] ? $warnaKapasitas[$minggu['status']] : 'bg-white' }}"></span>
                @endfor
            </div>
        @else
            <x-progress :value="$minggu['kapasitas'] ? $minggu['terisi'] / $minggu['kapasitas'] * 100 : 0" :late="$minggu['status'] === 'full'" :label="false" class="mt-4" />
        @endif
        <div class="mt-5 space-y-2 border-t-2 border-dashed border-ink/30 pt-3">
            @foreach ($d['kapasitas']->slice(1) as $m)
                <div class="flex items-center gap-3 text-xs">
                    <span class="w-24 shrink-0 font-semibold">{{ $m['awal_minggu']->translatedFormat('d M') }} – {{ $m['akhir_minggu']->translatedFormat('d M') }}</span>
                    <x-progress :value="$m['kapasitas'] ? $m['terisi'] / $m['kapasitas'] * 100 : 0" :late="$m['status'] === 'full'" :label="false" class="flex-1" />
                    <span class="w-9 text-right font-bold">{{ $m['terisi'] }}/{{ $m['kapasitas'] }}</span>
                </div>
            @endforeach
        </div>
    </x-dash.panel>
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-3">
    <x-dash.panel judul="Top customer" ikon="star" :href="route('pelanggan.index')">
        <ol class="space-y-2.5">
            @forelse ($d['topCustomer'] as $c)
                <li class="flex items-center gap-3 rounded-xl border-2 border-ink px-3 py-2.5 {{ $loop->first ? 'bg-sun shadow-hard-sm' : 'bg-white' }}">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg border-2 border-ink font-display text-lg font-extrabold {{ $loop->first ? 'bg-white' : 'bg-lime' }}">{{ $loop->iteration }}</span>
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-bold">{{ $c['nama'] }}</div>
                        <div class="text-xs text-slate-600">{{ $c['pesanan'] }} pesanan{{ $c['segmen'] ? ' · '.$c['segmen'] : '' }}</div>
                    </div>
                    <span class="shrink-0 text-sm font-extrabold">{{ $ringkas($c['total']) }}</span>
                </li>
            @empty
                <x-dash.kosong teks="Belum ada pembayaran pelanggan." />
            @endforelse
        </ol>
    </x-dash.panel>

    <x-dash.panel judul="Tenggat proyek" ikon="clock" :href="route('pemantauan.index')" :jumlah="$p['aktif']">
        <div class="mb-4 grid grid-cols-3 gap-2 text-center">
            <div class="rounded-lg border-2 border-ink bg-white py-2"><div class="font-display text-2xl font-extrabold">{{ $p['aktif'] }}</div><div class="text-[10px] font-bold uppercase">Aktif</div></div>
            <div class="rounded-lg border-2 border-ink bg-sun py-2"><div class="font-display text-2xl font-extrabold">{{ $p['mendekati'] }}</div><div class="text-[10px] font-bold uppercase">≤ 3 hari</div></div>
            <div class="rounded-lg border-2 border-ink bg-coral py-2"><div class="font-display text-2xl font-extrabold">{{ $p['terlambat'] }}</div><div class="text-[10px] font-bold uppercase">Terlambat</div></div>
        </div>
        <div class="space-y-2.5">
            @forelse ($d['tenggat'] as $proyek)
                @include('dashboard._proyek', ['rute' => 'pemantauan.show', 'tim' => true])
            @empty
                <x-dash.kosong teks="Tidak ada proyek yang sedang berjalan." />
            @endforelse
        </div>
    </x-dash.panel>

    <x-dash.panel judul="Pesanan baru" ikon="penawaran" :href="route('pesanan-masuk.index')" :jumlah="$d['pesananBaru']['jumlah']">
        <div class="space-y-2.5">
            @forelse ($d['pesananBaru']['daftar'] as $o)
                <a href="{{ route('pesanan-masuk.show', $o) }}" class="block rounded-xl border-2 border-ink bg-white px-4 py-3 transition hover:-translate-y-0.5 hover:bg-lime-tint hover:shadow-hard-sm">
                    <div class="flex items-center justify-between gap-2"><span class="font-mono text-xs font-bold">{{ $o->order_code }}</span><span class="text-[11px] text-slate-500">{{ $o->created_at->diffForHumans() }}</span></div>
                    <div class="mt-1 truncate font-bold">{{ $o->title }}</div>
                    <div class="text-xs text-slate-600">{{ $o->service->name }} · {{ $o->contact_name }}</div>
                </a>
            @empty
                <x-dash.kosong teks="Tidak ada pesanan baru yang menunggu." />
            @endforelse
        </div>
    </x-dash.panel>
</div>

<x-dash.panel judul="Informasi terbaru" ikon="bell" class="mt-5">
    <ul class="grid gap-3 md:grid-cols-2">
        @forelse ($d['aktivitas'] as $a)
            <li>
                <a href="{{ $a['url'] }}" class="flex items-center gap-3 rounded-xl border-2 border-ink bg-white px-3 py-2.5 transition hover:-translate-y-0.5 hover:shadow-hard-sm">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-lg border-2 border-ink {{ $a['warna'] }}"><x-icon :name="$a['ikon']" class="size-5" /></span>
                    <div class="min-w-0 flex-1"><div class="truncate text-sm font-bold">{{ $a['judul'] }}</div><div class="truncate text-xs text-slate-600">{{ $a['detail'] }}</div></div>
                    <span class="shrink-0 text-[11px] font-semibold text-slate-500">{{ $a['waktu']->diffForHumans() }}</span>
                </a>
            </li>
        @empty
            <li class="md:col-span-2"><x-dash.kosong teks="Belum ada aktivitas." /></li>
        @endforelse
    </ul>
</x-dash.panel>
