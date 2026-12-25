@php
    $me = auth()->user();
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $tahap = ['Konsultasi', 'DP', 'Antrean', 'Pengerjaan', 'Selesai'];
    $posisi = ['menunggu_konsultasi' => 0, 'menunggu_dp' => 1, 'dp_diterima' => 2, 'dikerjakan' => 3, 'revisi' => 3, 'selesai' => 4];
@endphp

<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Panel Pelanggan</p>
        <h1 class="page-title mt-1">Halo, <span class="mark">{{ strtok($me->name, ' ') }}</span>.</h1>
        <p class="page-sub flex flex-wrap items-center gap-2">Ringkasan pesanan dan progres proyek Anda. <x-status-pelanggan :status="$me->customerProfile->status" /></p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('website.layanan') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Pesan layanan</a>
        <a href="{{ route('chat.index') }}" class="btn-outline"><x-icon name="chat" class="size-4" /> Chat desainer</a>
    </div>
</div>

<x-angka class="mt-6" :items="[
    ['label' => 'Total nilai pesanan', 'nilai' => $rp($totalNilai), 'sub' => 'pembayaran yang sudah diterima', 'warna' => 'ink'],
    ['label' => 'Jumlah pesanan', 'nilai' => $jumlahPesanan, 'sub' => 'pesanan tercatat', 'href' => route('pesanan.index')],
    ['label' => 'Pesanan aktif', 'nilai' => $pesananAktif, 'sub' => 'masih berjalan', 'warna' => 'sun', 'href' => route('pesanan.index')],
    ['label' => 'Selesai', 'nilai' => $pesananSelesai, 'sub' => 'pesanan selesai', 'warna' => 'lime', 'href' => route('pesanan.index')],
]" />

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_330px]">
    <div class="min-w-0 space-y-5">
        <x-dash.panel judul="Pesanan berjalan" :jumlah="$berjalan->count()" :href="route('pesanan.index')" isi="">
            <div class="max-h-[560px] divide-y divide-line overflow-y-auto">
                @forelse ($berjalan as $order)
                    @php $kini = $posisi[$order->status->code] ?? 0; @endphp
                    <div class="px-5 py-4">
                        <div class="flex flex-wrap items-start gap-3">
                            <x-ikon-layanan :layanan="$order->service" class="size-11! [&>svg]:size-5!" />
                            <div class="min-w-0 flex-1 basis-40">
                                <p class="truncate font-bold">{{ $order->title }}</p>
                                <p class="truncate text-xs text-slate-500"><span class="font-mono font-bold text-ink">{{ $order->order_code }}</span> · {{ $order->service->name }} · tenggat {{ $order->expected_deadline->translatedFormat('d M') }}</p>
                            </div>
                            <x-status :code="$order->status->code" :label="$order->status->customer_label" />
                        </div>
                        <ol class="mt-3 grid grid-cols-5 gap-1.5">
                            @foreach ($tahap as $i => $nama)
                                <li>
                                    <span class="block h-2.5 rounded-full border-2 border-ink {{ $i < $kini ? 'bg-ink' : ($i === $kini ? 'bg-lime' : 'bg-white') }}"></span>
                                    <span class="mt-1 block text-center text-[10px] sm:text-[11px] {{ $i === $kini ? 'font-bold' : 'text-slate-500' }}">{{ $nama }}</span>
                                </li>
                            @endforeach
                        </ol>
                        @if ($kini === 3 && $order->project) <x-progress :value="$order->project->progress_percentage" class="mt-3" /> @endif
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('pesanan.show', $order) }}" class="btn-outline px-3 py-1.5 text-xs">Detail</a>
                            @if ($kini === 3) <a href="{{ route('pesanan.tracking', $order) }}" class="btn-primary px-3 py-1.5 text-xs">Lacak progres</a> @endif
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center">
                        <p class="text-sm text-slate-600">Belum ada pesanan yang berjalan.</p>
                        <a href="{{ route('website.layanan') }}" class="btn-primary mt-4">Lihat layanan →</a>
                    </div>
                @endforelse
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Transaksi terakhir" isi="">
            <div class="divide-y divide-line">
                @forelse ($transaksiTerakhir as $order)
                    <a href="{{ route('pesanan.show', $order) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 px-5 py-3 text-sm hover:bg-thead">
                        <span class="min-w-0 flex-1">
                            <span class="block font-mono font-semibold">{{ $order->order_code }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $order->service->name }} · {{ $order->created_at->translatedFormat('d M Y') }}</span>
                        </span>
                        <span class="flex flex-col items-end gap-1">
                            <span class="font-semibold">{{ $rp($order->pricing->final_price) }}</span>
                            <x-status-bayar :status="$order->payment_status" />
                        </span>
                    </a>
                @empty
                    <x-dash.kosong teks="Belum ada transaksi." />
                @endforelse
            </div>
        </x-dash.panel>
    </div>

    <div class="min-w-0 space-y-5">
        <x-dash.tindakan :items="[
            ['jumlah' => $menungguDp->count(), 'judul' => 'Bayar DP', 'keterangan' => 'Pesanan menunggu pembayaran', 'href' => $menungguDp->isEmpty() ? route('pesanan.index') : route('pesanan.show', $menungguDp->first()), 'warna' => 'sun'],
            ['jumlah' => $belumDiulas->count(), 'judul' => 'Beri ulasan', 'keterangan' => 'Proyek selesai belum dinilai', 'href' => $belumDiulas->isEmpty() ? route('pesanan.index') : route('pesanan.show', $belumDiulas->first()), 'warna' => 'lime'],
        ]" />

        <x-dash.panel judul="Kabar terbaru" :href="route('notifikasi.index')" isi="">
            <div class="divide-y divide-line">
                @forelse ($kabar as $n)
                    <form method="POST" action="{{ route('notifikasi.baca', $n->id) }}">
                        @csrf
                        <button class="flex w-full items-start gap-3 px-5 py-3 text-left hover:bg-thead">
                            <span class="mt-1.5 size-2.5 shrink-0 rounded-full border border-ink bg-coral"></span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-bold">{{ $n->data['judul'] ?? $n->data['order_code'] ?? 'Pemberitahuan' }}</span>
                                <span class="block text-xs text-slate-500">{{ $n->data['status'] ?? '' }} · {{ $n->created_at->diffForHumans() }}</span>
                            </span>
                        </button>
                    </form>
                @empty
                    <x-dash.kosong teks="Tidak ada pemberitahuan baru." />
                @endforelse
            </div>
        </x-dash.panel>

        @if ($layananTersering)
            <section class="card bg-lime p-5">
                <p class="eyebrow text-ink">Layanan yang sering dipesan</p>
                <div class="mt-3 flex items-center gap-3">
                    <x-ikon-layanan :layanan="$layananTersering" />
                    <p class="font-display text-xl font-extrabold leading-tight">{{ $layananTersering->name }}</p>
                </div>
                <a href="{{ route('pesanan.create', $layananTersering->slug) }}" class="btn-dark mt-4 w-full">Pesan lagi →</a>
            </section>
        @endif
    </div>
</div>

