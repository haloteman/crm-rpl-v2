{{-- deretan angka dalam satu kartu. items: [label, nilai, sub, href, warna] --}}
@props(['items'])
@php
    $n = count($items);
    $kolom = [3 => 'sm:grid-cols-3', 4 => 'grid-cols-2 xl:grid-cols-4', 5 => 'grid-cols-2 xl:grid-cols-5'][$n] ?? 'grid-cols-2';
    $warnaSel = ['lime' => 'bg-lime', 'sun' => 'bg-sun', 'coral' => 'bg-coral', 'ink' => 'bg-ink text-white', 'white' => 'bg-white'];
@endphp
<div {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    <div class="grid gap-0.5 bg-ink {{ $kolom }}">
        @foreach ($items as $item)
            @php
                $tag = empty($item['href']) ? 'div' : 'a';
                $warna = $item['warna'] ?? 'white';
                // jumlah ganjil: sel terakhir melebar di layar kecil supaya tidak ada kotak kosong
                $lebar = $n === 5 && $loop->last ? 'col-span-2 xl:col-span-1' : '';
            @endphp
            <{{ $tag }} @if (! empty($item['href'])) href="{{ $item['href'] }}" @endif
                class="group block px-4 py-4 sm:px-5 {{ $warnaSel[$warna] }} {{ $lebar }} {{ $tag === 'a' && $warna === 'white' ? 'hover:bg-lime-tint' : '' }}">
                <p class="flex items-center justify-between gap-2 text-[11px] font-bold uppercase tracking-[0.1em]">
                    {{ $item['label'] }}
                    @if ($tag === 'a') <span aria-hidden="true" class="opacity-40 group-hover:opacity-100">→</span> @endif
                </p>
                <p class="mt-2 break-words font-display font-extrabold leading-none {{ strlen((string) $item['nilai']) > 8 ? 'text-xl sm:text-3xl' : 'text-3xl' }} {{ $warna === 'ink' ? 'text-lime' : '' }}">{{ $item['nilai'] }}</p>
                @if (! empty($item['sub'])) <p class="mt-1.5 text-xs opacity-70">{{ $item['sub'] }}</p> @endif
            </{{ $tag }}>
        @endforeach
    </div>
</div>