@props(['layanan'])
@php
    $ikon = [
        'desain-logo' => 'shapes',
        'desain-kaos' => 'shirt',
        'editing-video' => 'play',
        'editing-foto' => 'camera',
        'poster' => 'document',
        'flyer' => 'penawaran',
        'banner' => 'banner',
    ];
    // warna kotak bergiliran: warna-1 sampai warna-4
    $warna = 'warna-' . (($layanan->sort_order - 1) % 4 + 1);
@endphp
<span {{ $attributes->merge(['class' => 'kotak-ikon ' . $warna]) }}>
    <x-icon :name="$ikon[$layanan->slug] ?? 'folder'" class="ikon ikon-besar" />
</span>
