@props(['eyebrow', 'peran'])
<div class="card relative overflow-hidden bg-white p-6 sm:p-7">
    <div class="absolute -right-8 -top-10 size-32 rounded-full border-2 border-ink bg-lime"></div>
    <div class="absolute right-16 top-14 size-10 rotate-12 rounded-lg border-2 border-ink bg-violet"></div>
    <div class="relative flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="eyebrow">{{ $eyebrow }}</p>
            <h1 class="page-title mt-1">Halo, <span class="mark">{{ strtok(auth()->user()->name, ' ') }}</span>.</h1>
            <p class="page-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <span class="badge badge-sun px-3 py-1 text-xs shadow-hard-sm">{{ $peran }}</span>
    </div>
</div>
