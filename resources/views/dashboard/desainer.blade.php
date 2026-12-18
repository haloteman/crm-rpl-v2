@php $r = $d['ringkasan']; @endphp

<x-dash.header eyebrow="Dashboard Desainer" peran="Desainer" />

<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <x-dash.stat label="Proyek aktif" :value="$r['aktif']" sub="sedang saya kerjakan" warna="violet" ikon="star" :href="route('proyek-saya.index')" />
    <x-dash.stat label="Tenggat mendekati" :value="$r['mendekati'] + $r['terlambat']" :sub="$r['terlambat'] ? $r['terlambat'].' sudah terlambat' : '3 hari ke depan'" :warna="$r['terlambat'] ? 'coral' : 'sun'" ikon="clock" :href="route('proyek-saya.index')" />
    <x-dash.stat label="Proyek revisi" :value="$r['revisi']" sub="diminta customer" warna="lime" ikon="arrows-right-left" :href="route('proyek-saya.index')" />
    <x-dash.stat label="Selesai bulan ini" :value="$r['selesaiBulanIni']" :sub="$r['selesaiTotal'].' selesai total'" warna="ink" ikon="check-circle" :href="route('proyek-saya.index')" />
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-2">
    <x-dash.panel judul="Tenggat mendekati" ikon="clock" :href="route('proyek-saya.index')" :jumlah="$r['mendekati'] + $r['terlambat']">
        <div class="space-y-2.5">
            @forelse ($d['mendekati'] as $proyek)
                @include('dashboard._proyek', ['rute' => 'proyek-saya.show', 'tim' => true])
            @empty
                <x-dash.kosong teks="Tidak ada proyek yang mendekati tenggat. Aman." />
            @endforelse
        </div>
    </x-dash.panel>

    <x-dash.panel judul="Proyek revisi" ikon="arrows-right-left" :href="route('proyek-saya.index')" :jumlah="$r['revisi']">
        <div class="space-y-2.5">
            @forelse ($d['revisi'] as $proyek)
                @include('dashboard._proyek', ['rute' => 'proyek-saya.show', 'tim' => true])
            @empty
                <x-dash.kosong teks="Tidak ada revisi dari customer." />
            @endforelse
        </div>
    </x-dash.panel>
</div>

<x-dash.panel judul="Proyek yang sedang berjalan" ikon="star" :href="route('proyek-saya.index')" :jumlah="$r['aktif']" class="mt-5">
    <div class="grid gap-2.5 lg:grid-cols-2">
        @forelse ($d['daftarAktif'] as $proyek)
            @include('dashboard._proyek', ['rute' => 'proyek-saya.show', 'tim' => true])
        @empty
            <div class="lg:col-span-2"><x-dash.kosong teks="Belum ada proyek yang ditugaskan kepada Anda." /></div>
        @endforelse
    </div>
</x-dash.panel>
