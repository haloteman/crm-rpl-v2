@props(['judul', 'ikon' => null, 'href' => null, 'link' => 'Lihat semua', 'jumlah' => null])
<section {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    <header class="flex items-center justify-between gap-3 border-b-2 border-ink bg-paper px-5 py-3.5">
        <h2 class="flex items-center gap-2.5 font-display text-lg font-extrabold">
            @if ($ikon) <span class="flex size-7 items-center justify-center rounded-md border-2 border-ink bg-lime"><x-icon :name="$ikon" class="size-4" /></span> @endif
            {{ $judul }}
            @if (! is_null($jumlah)) <span class="rounded-full border-2 border-ink bg-sun px-2 text-xs font-bold">{{ $jumlah }}</span> @endif
        </h2>
        @if ($href) <a href="{{ $href }}" class="shrink-0 text-xs font-bold text-violet underline underline-offset-4">{{ $link }} →</a> @endif
    </header>
    <div class="p-5">{{ $slot }}</div>
</section>
