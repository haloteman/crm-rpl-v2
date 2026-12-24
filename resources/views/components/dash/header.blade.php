@props(['eyebrow', 'peran'])
<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">{{ $eyebrow }} · {{ $peran }}</p>
        <h1 class="page-title mt-1">Halo, <span class="mark">{{ strtok(auth()->user()->name, ' ') }}</span>.</h1>
        <p class="page-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    {{-- tombol pintas sesuai role --}}
    <div class="flex flex-wrap gap-2">{{ $slot }}</div>
</div>