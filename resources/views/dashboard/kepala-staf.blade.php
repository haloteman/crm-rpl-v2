@php
    $r = $d['ringkasan'];
    $maksBeban = max(1, $d['tim']->max('proyek_aktif'));
@endphp

<x-dash.header eyebrow="Dashboard Operasional" peran="Kepala Staf Desainer">
    <a href="{{ route('penugasan.index') }}" class="btn-primary"><x-icon name="clipboard" class="size-4" /> Tugaskan proyek</a>
    <a href="{{ route('pemantauan.index') }}" class="btn-outline">Pantau proyek</a>
    <a href="{{ route('proyek-saya.index') }}" class="btn-dark">Proyek saya</a>
</x-dash.header>

<x-angka class="mt-6" :items="[
    ['label' => 'Pesanan masuk', 'nilai' => $d['pesananMasuk']['jumlah'], 'sub' => 'menunggu konsultasi', 'href' => route('pesanan-masuk.index', ['status' => 'menunggu_konsultasi'])],
    ['label' => 'Belum ditugaskan', 'nilai' => $d['penugasan']['jumlah'], 'sub' => 'proyek menunggu tim', 'warna' => $d['penugasan']['jumlah'] ? 'sun' : 'white', 'href' => route('penugasan.index')],
    ['label' => 'Proyek aktif', 'nilai' => $r['aktif'], 'sub' => $d['milikSaya'].' saya kerjakan', 'warna' => 'lime', 'href' => route('pemantauan.index')],
    ['label' => 'Proyek revisi', 'nilai' => $r['revisi'], 'sub' => 'diminta pelanggan', 'href' => route('pemantauan.index', ['status' => 'revisi'])],
    ['label' => 'Selesai bulan ini', 'nilai' => $r['selesaiBulanIni'], 'sub' => $r['selesaiTotal'].' selesai total', 'warna' => 'ink', 'href' => route('pemantauan.index', ['status' => 'selesai'])],
]" />

<div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="min-w-0 space-y-5">
        <x-dash.panel judul="Penugasan proyek masuk" :jumlah="$d['penugasan']['jumlah']" :href="route('penugasan.index')" link="Tugaskan" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['penugasan']['daftar'] as $proyek)
                    <x-dash.proyek :project="$proyek" :href="route('penugasan.index')" />
                @empty
                    <x-dash.kosong teks="Semua proyek sudah ditugaskan." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Tenggat mendekati" sub="3 hari ke depan, termasuk yang terlambat" :jumlah="$r['mendekati'] + $r['terlambat']" :href="route('pemantauan.index')" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['mendekati'] as $proyek)
                    <x-dash.proyek :project="$proyek" :href="route('pemantauan.show', $proyek)" tim />
                @empty
                    <x-dash.kosong teks="Tidak ada proyek yang mendekati tenggat." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Proyek yang sedang berjalan" :jumlah="$r['aktif']" :href="route('pemantauan.index')" isi="">
            <div class="max-h-[420px] divide-y divide-line overflow-y-auto">
                @forelse ($d['daftarAktif'] as $proyek)
                    <x-dash.proyek :project="$proyek" :href="route('pemantauan.show', $proyek)" tim />
                @empty
                    <x-dash.kosong teks="Belum ada proyek berjalan." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Proyek revisi" :jumlah="$r['revisi']" :href="route('pemantauan.index', ['status' => 'revisi'])" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['revisi'] as $proyek)
                    <x-dash.proyek :project="$proyek" :href="route('pemantauan.show', $proyek)" tim />
                @empty
                    <x-dash.kosong teks="Tidak ada proyek yang sedang direvisi." />
                @endforelse
            </div>
        </x-dash.panel>
    </div>

    <div class="min-w-0 space-y-5">
        <x-dash.panel judul="Beban tim" sub="Proyek yang belum selesai per orang" :href="route('penugasan.index')" link="Atur" isi="">
            <div class="max-h-[360px] divide-y divide-line overflow-y-auto">
                @forelse ($d['tim'] as $u)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <x-avatar :nama="$u->name" :warna="$u->proyek_aktif ? 'bg-lime' : 'bg-white'" />
                        <div class="min-w-0 flex-1">
                            <div class="flex justify-between gap-2 text-sm"><span class="truncate font-bold">{{ $u->name }}</span><span class="shrink-0 text-xs">{{ $u->proyek_aktif ? $u->proyek_aktif.' proyek' : 'Longgar' }}</span></div>
                            <div class="mt-1 h-2.5 overflow-hidden rounded-full border-2 border-ink bg-white"><div class="h-full bg-violet" style="width: {{ $u->proyek_aktif / $maksBeban * 100 }}%"></div></div>
                        </div>
                    </div>
                @empty
                    <x-dash.kosong teks="Belum ada desainer." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Pesanan masuk baru" :jumlah="$d['pesananMasuk']['jumlah']" :href="route('pesanan-masuk.index')" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['pesananMasuk']['daftar'] as $o)
                    <x-dash.pesanan :order="$o" />
                @empty
                    <x-dash.kosong teks="Tidak ada pesanan baru." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Kapasitas">
            <x-dash.kapasitas :minggu="$d['kapasitas']" />
        </x-dash.panel>
    </div>
</div>