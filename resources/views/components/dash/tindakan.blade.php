{{-- daftar hal yang menunggu dikerjakan. items: [jumlah, judul, keterangan, href, warna]; yang jumlahnya nol disembunyikan --}}
@props(['items'])
@php
    $items = array_values(array_filter($items, fn ($i) => $i['jumlah'] > 0));
    $warna = ['lime' => 'bg-lime', 'sun' => 'bg-sun', 'coral' => 'bg-coral', 'violet' => 'bg-violet text-white', 'white' => 'bg-white'];
@endphp
<x-dash.panel judul="Perlu tindakan" :jumlah="count($items)" isi="" {{ $attributes }}>
    <div class="divide-y divide-line">
        @forelse ($items as $item)
            <a href="{{ $item['href'] }}" class="flex items-center gap-3 px-5 py-3 hover:bg-thead">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl border-2 border-ink font-display text-xl font-extrabold shadow-hard-sm {{ $warna[$item['warna'] ?? 'white'] }}">{{ $item['jumlah'] }}</span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-bold">{{ $item['judul'] }}</span>
                    <span class="block text-xs text-slate-500">{{ $item['keterangan'] }}</span>
                </span>
                <x-icon name="chevron-right" class="size-4 shrink-0" />
            </a>
        @empty
            <div class="flex items-center gap-3 px-5 py-5 text-sm">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl border-2 border-ink bg-lime shadow-hard-sm"><x-icon name="check-circle" class="size-5" /></span>
                <span><span class="block font-bold">Semua beres.</span><span class="block text-xs text-slate-500">Tidak ada yang menunggu saat ini.</span></span>
            </div>
        @endforelse
    </div>
</x-dash.panel>