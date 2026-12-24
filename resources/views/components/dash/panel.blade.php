@props(['judul', 'sub' => null, 'href' => null, 'link' => 'Lihat semua', 'jumlah' => null, 'isi' => 'p-5'])
<section {{ $attributes->merge(['class' => 'card flex min-w-0 flex-col overflow-hidden']) }}>
    <header class="flex flex-wrap items-center justify-between gap-2 border-b border-line px-5 py-4">
        <div>
            <h2 class="flex items-center gap-2 font-display text-xl font-extrabold">
                {{ $judul }}
                @if (! is_null($jumlah)) <span class="rounded-full border-2 border-ink bg-sun px-2 font-sans text-xs font-bold tracking-normal">{{ $jumlah }}</span> @endif
            </h2>
            @if ($sub) <p class="text-xs text-slate-500">{{ $sub }}</p> @endif
        </div>
        @if ($href) <a href="{{ $href }}" class="shrink-0 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink">{{ $link }} →</a> @endif
    </header>
    <div class="{{ $isi }}">{{ $slot }}</div>
</section>