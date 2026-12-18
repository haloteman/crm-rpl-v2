@props(['label', 'value', 'sub' => null, 'warna' => 'white', 'ikon' => 'chart-bar', 'href' => null])
@php
    $kelas = [
        'lime' => 'bg-lime text-ink',
        'sun' => 'bg-sun text-ink',
        'coral' => 'bg-coral text-ink',
        'violet' => 'bg-violet text-white',
        'ink' => 'bg-ink text-white',
        'white' => 'bg-white text-ink',
    ][$warna];
    $tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'card group relative flex flex-col justify-between p-5 '.$kelas.($href ? ' transition hover:-translate-x-0.5 hover:-translate-y-0.5 hover:shadow-[6px_6px_0_0_#121826]' : '')]) }}>
    <div class="flex items-start justify-between gap-3">
        <span class="text-[11px] font-bold uppercase leading-tight tracking-[0.12em]">{{ $label }}</span>
        <span class="flex size-9 shrink-0 -rotate-6 items-center justify-center rounded-lg border-2 border-ink bg-white text-ink shadow-hard-sm"><x-icon :name="$ikon" class="size-5" /></span>
    </div>
    <div class="mt-4">
        <div class="font-display text-5xl font-extrabold leading-none">{{ $value }}</div>
        @if ($sub) <div class="mt-2 text-xs font-semibold opacity-80">{{ $sub }}</div> @endif
    </div>
    @if ($href) <span class="absolute bottom-3 right-4 text-lg font-black opacity-0 transition group-hover:opacity-100">→</span> @endif
</{{ $tag }}>
