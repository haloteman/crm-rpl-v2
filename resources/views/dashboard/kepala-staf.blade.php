@php $r = $d['ringkasan']; @endphp

<x-dash.header eyebrow="Dashboard Operasional" peran="Kepala Staf Desainer" />

<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
    <x-dash.stat label="Pesanan masuk" :value="$d['pesananMasuk']['jumlah']" sub="menunggu konsultasi" warna="sun" ikon="penawaran" :href="route('pesanan-masuk.index', ['status' => 'menunggu_konsultasi'])" />
    <x-dash.stat label="Penugasan masuk" :value="$d['penugasan']['jumlah']" sub="belum ditugaskan" warna="lime" ikon="clipboard" :href="route('penugasan.index')" />
    <x-dash.stat label="Proyek aktif" :value="$r['aktif']" :sub="$d['milikSaya'].' saya kerjakan'" warna="violet" ikon="monitor" :href="route('pemantauan.index')" />
    <x-dash.stat label="Proyek revisi" :value="$r['revisi']" sub="diminta customer" warna="coral" ikon="arrows-right-left" :href="route('pemantauan.index', ['status' => 'revisi'])" />
    <x-dash.stat label="Selesai bulan ini" :value="$r['selesaiBulanIni']" :sub="$r['selesaiTotal'].' selesai total'" warna="ink" ikon="check-circle" :href="route('pemantauan.index', ['status' => 'selesai'])" />
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-2">
    <x-dash.panel judul="Pesanan masuk baru" ikon="penawaran" :href="route('pesanan-masuk.index')" :jumlah="$d['pesananMasuk']['jumlah']">
        <div class="space-y-2.5">
            @forelse ($d['pesananMasuk']['daftar'] as $o)
                <a href="{{ route('pesanan-masuk.show', $o) }}" class="block rounded-xl border-2 border-ink bg-white px-4 py-3 transition hover:-translate-y-0.5 hover:bg-lime-tint hover:shadow-hard-sm">
                    <div class="flex items-center justify-between gap-2"><span class="font-mono text-xs font-bold">{{ $o->order_code }}</span><span class="text-[11px] text-slate-500">{{ $o->created_at->diffForHumans() }}</span></div>
                    <div class="mt-1 truncate font-bold">{{ $o->title }}</div>
                    <div class="text-xs text-slate-600">{{ $o->service->name }} · {{ $o->contact_name }} · tenggat {{ $o->expected_deadline->translatedFormat('d M') }}</div>
                </a>
            @empty
                <x-dash.kosong teks="Tidak ada pesanan baru." />
            @endforelse
        </div>
    </x-dash.panel>

    <x-dash.panel judul="Penugasan proyek masuk" ikon="clipboard" :href="route('penugasan.index')" :jumlah="$d['penugasan']['jumlah']">
        <div class="space-y-2.5">
            @forelse ($d['penugasan']['daftar'] as $proyek)
                @include('dashboard._proyek', ['rute' => 'penugasan.index', 'tim' => false])
            @empty
                <x-dash.kosong teks="Semua proyek sudah ditugaskan." />
            @endforelse
        </div>
    </x-dash.panel>

    <x-dash.panel judul="Tenggat mendekati" ikon="clock" :href="route('pemantauan.index')" :jumlah="$r['mendekati'] + $r['terlambat']">
        <div class="space-y-2.5">
            @forelse ($d['mendekati'] as $proyek)
                @include('dashboard._proyek', ['rute' => 'pemantauan.show', 'tim' => true])
            @empty
                <x-dash.kosong teks="Tidak ada proyek yang mendekati tenggat." />
            @endforelse
        </div>
    </x-dash.panel>

    <x-dash.panel judul="Proyek revisi" ikon="arrows-right-left" :href="route('pemantauan.index', ['status' => 'revisi'])" :jumlah="$r['revisi']">
        <div class="space-y-2.5">
            @forelse ($d['revisi'] as $proyek)
                @include('dashboard._proyek', ['rute' => 'pemantauan.show', 'tim' => true])
            @empty
                <x-dash.kosong teks="Tidak ada proyek yang sedang direvisi." />
            @endforelse
        </div>
    </x-dash.panel>
</div>
