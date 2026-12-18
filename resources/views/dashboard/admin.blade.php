@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $warnaSegmen = [
        'champions' => 'bg-lime', 'cant_lose_them' => 'bg-coral', 'at_risk' => 'bg-sun',
        'loyal_customers' => 'bg-violet text-white', 'potential_loyalists' => 'bg-lime-tint', 'hibernating' => 'bg-white',
    ];
    $total = max(1, $d['totalSegmen']);
@endphp

<x-dash.header eyebrow="Dashboard Operasional" peran="Admin" />

@if ($d['terlewat'] || $d['gagal'] || $d['antre'])
    <div class="mt-6 space-y-3">
        @if ($d['terlewat'])
            <a href="{{ route('template-promo.index') }}" class="flex items-center gap-3 rounded-xl border-2 border-ink bg-coral px-4 py-3 text-sm font-bold shadow-hard-sm"><x-icon name="exclamation-triangle" class="size-5 shrink-0" /> {{ $d['terlewat'] }} promo sudah lewat jadwal tapi belum dikirim. Pastikan penjadwal (schedule:work) berjalan. →</a>
        @endif
        @if ($d['gagal'])
            <a href="{{ route('template-promo.index') }}" class="flex items-center gap-3 rounded-xl border-2 border-ink bg-sun px-4 py-3 text-sm font-bold shadow-hard-sm"><x-icon name="exclamation-circle" class="size-5 shrink-0" /> {{ $d['gagal'] }} pesan promo gagal terkirim. Periksa lalu kirim ulang. →</a>
        @endif
        @if ($d['antre'])
            <div class="flex items-center gap-3 rounded-xl border-2 border-ink bg-white px-4 py-3 text-sm font-bold shadow-hard-sm"><x-icon name="clock" class="size-5 shrink-0" /> {{ $d['antre'] }} pesan promo sedang antre dan dikirim bertahap.</div>
        @endif
    </div>
@endif

<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <x-dash.stat label="Jumlah pelanggan" :value="$d['pelanggan']" :sub="'+'.$d['pelangganBaru'].' baru bulan ini'" warna="lime" ikon="customer" :href="route('pelanggan.index')" />
    <x-dash.stat label="Tersegmentasi RFM" :value="$d['totalSegmen']" sub="sudah punya skor belanja" warna="violet" ikon="chart-bar" :href="route('segmentasi.index')" />
    <x-dash.stat label="Promo terjadwal" :value="$d['akanKirim']->count()" sub="menunggu waktu kirim" warna="sun" ikon="gift" :href="route('template-promo.index')" />
    <x-dash.stat label="Pesan antre / gagal" :value="$d['antre'].' / '.$d['gagal']" sub="kirim otomatis WhatsApp" :warna="$d['gagal'] ? 'coral' : 'white'" ikon="paper-airplane" />
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-5">
    <x-dash.panel judul="Segmentasi RFM" ikon="chart-pie" :href="route('segmentasi.index')" link="Detail" class="lg:col-span-3">
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ($segmen as $kode => $nama)
                @php $n = $d['perSegmen'][$kode] ?? 0; @endphp
                <a href="{{ route('segmentasi.index', ['segmen' => $kode]) }}" class="rounded-xl border-2 border-ink p-3.5 shadow-hard-sm transition hover:-translate-y-0.5 {{ $warnaSegmen[$kode] }}">
                    <div class="flex items-center justify-between gap-2"><span class="text-sm font-bold">{{ $simbol[$kode] }} {{ $nama }}</span><span class="font-display text-3xl font-extrabold">{{ $n }}</span></div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full border-2 border-ink bg-white"><div class="h-full bg-ink" style="width: {{ $n / $total * 100 }}%"></div></div>
                    <div class="mt-1 text-[11px] font-semibold opacity-80">{{ round($n / $total * 100) }}% dari pelanggan</div>
                </a>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-slate-500">Dihitung terakhir: {{ $d['dihitungPada'] ? \Carbon\Carbon::parse($d['dihitungPada'])->translatedFormat('d M Y, H:i') : 'belum pernah' }}</p>
    </x-dash.panel>

    <x-dash.panel judul="Jadwal kirim otomatis" ikon="calendar" :href="route('template-promo.index')" link="Kelola" class="lg:col-span-2">
        <div class="space-y-3">
            @forelse ($d['akanKirim'] as $t)
                @php
                    $hari = (int) now()->startOfDay()->diffInDays($t->scheduled_at->copy()->startOfDay(), false);
                    $label = $hari === 0 ? 'Hari ini' : 'H-'.$hari;
                    $kelas = $hari <= 1 ? 'bg-coral' : ($hari <= 7 ? 'bg-sun' : 'bg-lime-tint');
                @endphp
                <a href="{{ route('template-promo.edit', $t) }}" class="flex items-stretch overflow-hidden rounded-xl border-2 border-ink bg-white transition hover:-translate-y-0.5 hover:shadow-hard-sm">
                    <div class="flex w-20 shrink-0 flex-col items-center justify-center border-r-2 border-ink px-2 py-2 {{ $kelas }}"><span class="font-display text-xl font-extrabold leading-none">{{ $label }}</span><span class="mt-1 text-[10px] font-bold">{{ $t->scheduled_at->format('H:i') }}</span></div>
                    <div class="min-w-0 flex-1 px-3 py-2.5">
                        <div class="truncate text-sm font-bold">{{ $t->event_name ?: $t->title }}</div>
                        <div class="text-xs text-slate-600">{{ $t->scheduled_at->translatedFormat('d M Y') }} · {{ $t->namaSegmen() }}</div>
                        <div class="text-xs font-semibold text-violet">± {{ $t->penerima }} penerima</div>
                    </div>
                </a>
            @empty
                <x-dash.kosong teks="Belum ada promo terjadwal. Buat template dan atur tanggal kirimnya." />
            @endforelse
        </div>
    </x-dash.panel>
</div>
