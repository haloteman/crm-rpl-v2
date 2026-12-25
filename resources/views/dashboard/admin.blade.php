@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $panduan = \App\Models\CustomerRfmScore::PANDUAN;
    $total = max(1, $d['totalSegmen']);
@endphp

<x-dash.header eyebrow="Dashboard Operasional" peran="Admin">
    @can('order.create-for') <a href="{{ route('pesanan-masuk.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Buat pesanan</a> @endcan
    <a href="{{ route('template-promo.create') }}" class="btn-outline">Buat template</a>
    <a href="{{ route('kirim-promo.index') }}" class="btn-dark"><x-icon name="paper-airplane" class="size-4" /> Kirim promo</a>
</x-dash.header>

<x-angka class="mt-6" :items="[
    ['label' => 'Jumlah pelanggan', 'nilai' => $d['pelanggan'], 'sub' => '+'.$d['pelangganBaru'].' baru bulan ini', 'warna' => 'lime', 'href' => route('pelanggan.index')],
    ['label' => 'Sudah tersegmentasi', 'nilai' => $d['totalSegmen'], 'sub' => 'punya skor RFM', 'href' => route('segmentasi.index')],
    ['label' => 'Promo terkirim', 'warna' => 'ink', 'nilai' => $d['terkirimBulanIni'], 'sub' => 'bulan ini', 'href' => route('template-promo.index')],
    ['label' => 'Antre / gagal', 'nilai' => $d['antre'].' / '.$d['gagal'], 'sub' => 'pesan WhatsApp otomatis', 'warna' => $d['gagal'] ? 'sun' : 'white', 'href' => route('template-promo.index')],
]" />

<x-dash.panel judul="Alur pesanan" sub="Klik tahap untuk menindaklanjuti." class="mt-5">
    <x-dash.alur :tahap="$d['alur']" />
</x-dash.panel>

<div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="min-w-0 space-y-5">
        <x-dash.panel judul="Segmentasi RFM" :sub="'Dihitung terakhir: '.($d['dihitungPada'] ? \Carbon\Carbon::parse($d['dihitungPada'])->translatedFormat('d M Y, H:i') : 'belum pernah')" :href="route('segmentasi.index')" link="Detail" isi="">
            <div class="divide-y divide-line">
                @foreach ($segmen as $kode => $nama)
                    @php $n = $d['perSegmen'][$kode] ?? 0; @endphp
                    <a href="{{ route('kirim-promo.index', ['segmen' => $kode]) }}" class="grid items-center gap-x-4 gap-y-1 px-5 py-3 hover:bg-thead sm:grid-cols-[190px_1fr_auto]">
                        <span class="text-sm font-bold">{{ $simbol[$kode] }} {{ $nama }}</span>
                        <span class="min-w-0">
                            <span class="block h-3 overflow-hidden rounded-full border-2 border-ink bg-white"><span class="block h-full bg-violet" style="width: {{ $n / $total * 100 }}%"></span></span>
                            <span class="mt-1 block truncate text-xs text-slate-500">{{ $panduan[$kode]['saran'] }}</span>
                        </span>
                        <span class="text-right"><span class="font-display text-2xl font-extrabold">{{ $n }}</span> <span class="text-xs text-slate-500">orang</span></span>
                    </a>
                @endforeach
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Jadwal kirim otomatis" :href="route('template-promo.index')" link="Kelola" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['akanKirim'] as $t)
                    @php
                        $hari = (int) now()->startOfDay()->diffInDays($t->scheduled_at->copy()->startOfDay(), false);
                        $kelas = $hari <= 1 ? 'bg-coral' : ($hari <= 7 ? 'bg-sun' : 'bg-lime-tint');
                    @endphp
                    <a href="{{ route('template-promo.edit', $t) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-thead">
                        <span class="flex w-16 shrink-0 justify-center rounded-xl border-2 border-ink py-2 font-display text-lg font-extrabold leading-none {{ $kelas }}">{{ $hari === 0 ? 'Hari ini' : 'H-'.$hari }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-bold">{{ $t->event_name ?: $t->title }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $t->scheduled_at->translatedFormat('d M Y, H:i') }} · {{ $t->namaSegmen() }}</span>
                        </span>
                        <span class="shrink-0 text-xs font-bold text-violet">± {{ $t->penerima }} penerima</span>
                    </a>
                @empty
                    <x-dash.kosong teks="Belum ada promo terjadwal. Buat template dan atur tanggal kirimnya." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Promo terakhir dikirim" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['riwayatKirim'] as $k)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <x-avatar :nama="$k->customer->name" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-bold">{{ $k->customer->name }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $k->template->title }} · {{ $k->sender?->name ?? 'Otomatis' }}</span>
                        </span>
                        <span class="badge {{ $k->status === 'gagal' ? 'badge-red' : ($k->status === 'antre' ? 'badge-amber' : 'badge-tint') }}">{{ $k->status === 'gagal' ? 'Gagal' : ($k->status === 'antre' ? 'Antre' : 'Terkirim') }}</span>
                    </div>
                @empty
                    <x-dash.kosong teks="Belum ada promo yang dikirim." />
                @endforelse
            </div>
        </x-dash.panel>
    </div>

    <div class="min-w-0 space-y-5">
        <x-dash.tindakan :items="[
            ['jumlah' => $d['pesananBaru']['jumlah'], 'judul' => 'Tindak lanjuti pesanan', 'keterangan' => 'Menunggu konsultasi', 'href' => route('pesanan-masuk.index', ['status' => 'menunggu_konsultasi']), 'warna' => 'sun'],
            ['jumlah' => $d['gagal'], 'judul' => 'Kirim ulang promo gagal', 'keterangan' => 'Periksa nomor lalu kirim ulang', 'href' => route('template-promo.index'), 'warna' => 'coral'],
            ['jumlah' => $d['terlewat'], 'judul' => 'Promo lewat jadwal', 'keterangan' => 'Pastikan schedule:work berjalan', 'href' => route('template-promo.index'), 'warna' => 'coral'],
            ['jumlah' => $d['antre'], 'judul' => 'Pesan masih antre', 'keterangan' => 'Dikirim bertahap', 'href' => route('template-promo.index'), 'warna' => 'white'],
        ]" />

        <x-dash.panel judul="Pesanan masuk" :jumlah="$d['pesananBaru']['jumlah']" :href="route('pesanan-masuk.index')" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['pesananBaru']['daftar'] as $o)
                    <x-dash.pesanan :order="$o" />
                @empty
                    <x-dash.kosong teks="Tidak ada pesanan baru." />
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Pelanggan terbaru" :href="route('pelanggan.index')" isi="">
            <div class="divide-y divide-line">
                @forelse ($d['pelangganTerbaru'] as $c)
                    <a href="{{ route('pelanggan.show', $c) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-thead">
                        <x-avatar :nama="$c->name" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-bold">{{ $c->name }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $c->customerProfile?->institution ?? 'Perorangan' }} · {{ $c->created_at->diffForHumans() }}</span>
                        </span>
                        @if ($c->customerProfile) <x-status-pelanggan :status="$c->customerProfile->status" /> @endif
                    </a>
                @empty
                    <x-dash.kosong teks="Belum ada pelanggan." />
                @endforelse
            </div>
        </x-dash.panel>
    </div>
</div>