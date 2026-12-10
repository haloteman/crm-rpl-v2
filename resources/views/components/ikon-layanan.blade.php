@props(['layanan'])
@php
    // ikon dan warna kotak mengikuti slug dan urutan layanan di katalog
    $ikon = [
        'desain-logo' => 'shapes',
        'desain-kaos' => 'shirt',
        'editing-video' => 'play',
        'editing-foto' => 'camera',
        'poster' => 'document',
        'flyer' => 'penawaran',
        'banner' => 'banner',
    ];
    $warna = ['bg-ink text-lime', 'bg-lime text-ink', 'bg-violet text-white', 'bg-sand text-ink'];
    $urutan = max(1, (int) ($layanan->sort_order ?? 1));
@endphp
<span {{ $attributes->merge(['class' => 'flex size-14 shrink-0 items-center justify-center rounded-xl border-2 border-ink shadow-hard-sm '.$warna[($urutan - 1) % 4]]) }}>
    <x-icon :name="$ikon[$layanan->slug] ?? 'folder'" class="size-7" />
</span>