@php
    $r = $d['ringkasan'];
    $utama = $d['daftarAktif']->first();
    // proyek di kotak "Kerjakan lebih dulu" tidak diulang di daftar tenggat
    $tenggatLain = $d['mendekati']->reject(fn ($p) => $p->id === $utama?->id);
    $jumlahLain = $r['mendekati'] + $r['terlambat'] - ($d['mendekati']->count() - $tenggatLain->count());
@endphp

<x-dash.header eyebrow="Dashboard Kerja" peran="Desainer">
    <a href="{{ route('proyek-saya.index') }}" class="btn-primary"><x-icon name="star" class="size-4" /> Proyek saya</a>
    <a href="{{ route('chat.index') }}" class="btn-outline"><x-icon name="chat" class="size-4" /> Chat proyek</a>
</x-dash.header>

<x-angka class="mt-6" :items="[
    ['label' => 'Proyek aktif', 'nilai' => $r['aktif'], 'sub' => 'sedang saya kerjakan', 'warna' => 'lime', 'href' => route('proyek-saya.index')],
    ['label' => 'Perlu dikejar', 'nilai' => $r['mendekati'] + $r['terlambat'], 'sub' => $r['terlambat'] ? $r['terlambat'].' sudah terlambat' : 'tenggat 3 hari ke depan', 'warna' => $r['terlambat'] ? 'coral' : 'white', 'href' => route('proyek-saya.index')],
    ['label' => 'Proyek revisi', 'nilai' => $r['revisi'], 'sub' => 'diminta pelanggan', 'warna' => $r['revisi'] ? 'sun' : 'white', 'href' => route('proyek-saya.index')],
    ['label' => 'Selesai bulan ini', 'nilai' => $r['selesaiBulanIni'], 'sub' => $r['selesaiTotal'].' selesai total', 'warna' => 'ink', 'href' => route('proyek-saya.index')],
]" />

@if ($utama)
    <section class="card mt-5 flex flex-col gap-4 bg-coral p-5 md:flex-row md:items-center">
        <x-ikon-layanan :layanan="$utama->order->service" />
        <div class="min-w-0 flex-1">
            <p class="eyebrow text-ink!">Kerjakan lebih dulu · tenggat {{ $utama->deadline->translatedFormat('d M Y') }}</p>
            <h2 class="mt-1 truncate font-display text-2xl font-extrabold">{{ $utama->order->title }}</h2>
            <p class="text-xs font-semibold"><span class="font-mono font-bold">{{ $utama->order->order_code }}</span> · {{ $utama->order->service->name }} · {{ $utama->namaTim() }}</p>
            <x-progress :value="$utama->progress_percentage" class="mt-3 max-w-md" />
        </div>
        <a href="{{ route('proyek-saya.show', $utama) }}" class="btn-dark self-start md:self-center">Perbarui progres →</a>
    </section>
@endif

<div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="min-w-0 space-y-5">
        @if ($tenggatLain->isNotEmpty() || $d['mendekati']->isEmpty())
            <x-dash.panel :judul="$utama ? 'Tenggat mendekati lainnya' : 'Tenggat mendekati'" sub="3 hari ke depan, termasuk yang terlambat" :jumlah="$jumlahLain" :href="route('proyek-saya.index')" isi="">
                <div class="divide-y divide-line">
                    @forelse ($tenggatLain as $proyek)
                        <x-dash.proyek :project="$proyek" :href="route('proyek-saya.show', $proyek)" tim />
                    @empty
                        <x-dash.kosong teks="Tidak ada proyek yang mendekati tenggat. Aman." />
                    @endforelse
                </div>
            </x-dash.panel>
        @endif

        <x-dash.panel judul="Proyek yang sedang berjalan" :jumlah="$r['aktif']" :href="route('proyek-saya.index')" isi="">
            <div class="max-h-[420px] divide-y divide-line overflow-y-auto">
                @forelse ($d['daftarAktif'] as $proyek)
                    <x-dash.proyek :project="$proyek" :href="route('proyek-saya.show', $proyek)" tim />
                @empty
                    <x-dash.kosong teks="Belum ada proyek yang ditugaskan kepada Anda." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Baru diselesaikan" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['selesaiTerbaru'] as $proyek)
                    <a href="{{ route('proyek-saya.show', $proyek) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-thead">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime"><x-icon name="check-circle" class="size-5" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-bold">{{ $proyek->order->title }}</span>
                            <span class="block truncate text-xs text-slate-500"><span class="font-mono font-bold text-ink">{{ $proyek->order->order_code }}</span> · selesai {{ $proyek->completed_at?->translatedFormat('d M Y') }}</span>
                        </span>
                        <span class="shrink-0 text-xs font-bold">{{ $proyek->rating ? '★ '.$proyek->rating->rating : 'belum diulas' }}</span>
                    </a>
                @empty
                    <x-dash.kosong teks="Belum ada proyek yang selesai." />
                @endforelse
            </div>
        </x-dash.panel>
    </div>

    <div class="min-w-0 space-y-5">
        <x-dash.tindakan :items="[
            ['jumlah' => $r['terlambat'], 'judul' => 'Proyek terlambat', 'keterangan' => 'Kejar secepatnya', 'href' => route('proyek-saya.index'), 'warna' => 'coral'],
            ['jumlah' => $r['revisi'], 'judul' => 'Kerjakan revisi', 'keterangan' => 'Diminta pelanggan', 'href' => route('proyek-saya.index'), 'warna' => 'sun'],
            ['jumlah' => $d['chatBelumDibaca'], 'judul' => 'Balas pesan', 'keterangan' => 'Belum dibaca di chat proyek', 'href' => route('chat.index'), 'warna' => 'lime'],
        ]" />

        <x-dash.panel judul="Proyek revisi" :jumlah="$r['revisi']" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['revisi'] as $proyek)
                    <x-dash.proyek :project="$proyek" :href="route('proyek-saya.show', $proyek)" />
                @empty
                    <x-dash.kosong teks="Tidak ada revisi dari pelanggan." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Ulasan hasil kerja saya" isi="">
            <x-dash.ulasan :rata="$d['ulasan']['rata']" :jumlah="$d['ulasan']['jumlah']" :daftar="$d['ulasan']['daftar']" />
        </x-dash.panel>
    </div>
</div>