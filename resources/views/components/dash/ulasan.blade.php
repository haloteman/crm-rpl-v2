{{-- rata-rata rating dan ulasan terbaru --}}
@props(['rata', 'jumlah', 'daftar'])
<div {{ $attributes }}>
    <div class="flex items-center gap-3 border-b border-line px-5 py-4">
        <span class="font-display text-4xl font-extrabold leading-none">{{ $jumlah ? number_format($rata, 1, ',', '.') : '-' }}</span>
        <span>
            <span class="flex gap-0.5" aria-hidden="true">
                @for ($i = 1; $i <= 5; $i++) <span class="text-lg leading-none {{ $i <= round($rata) ? 'text-ink' : 'text-slate-300' }}">★</span> @endfor
            </span>
            <span class="block text-xs text-slate-500">dari {{ $jumlah }} ulasan</span>
        </span>
    </div>
    <div class="divide-y divide-line">
        @forelse ($daftar as $u)
            <div class="px-5 py-3 text-sm">
                <p class="flex items-center justify-between gap-2"><span class="truncate font-bold">{{ $u->customer->name ?? 'Pelanggan' }}</span><span class="shrink-0 text-xs font-bold">★ {{ $u->rating }}</span></p>
                <p class="line-clamp-2 text-xs text-slate-600">{{ $u->review ?: 'Tanpa komentar.' }}</p>
            </div>
        @empty
            <x-dash.kosong teks="Belum ada ulasan." />
        @endforelse
    </div>
</div>