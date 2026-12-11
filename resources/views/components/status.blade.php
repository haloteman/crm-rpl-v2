@props(['code', 'label'])
@php
    $kelas = [
        'menunggu_konsultasi' => 'badge-sky',
        'menunggu_dp' => 'badge-amber',
        'dp_diterima' => 'badge-tint',
        'menunggu_penugasan' => 'badge-amber',
        'dikerjakan' => 'badge-blue',
        'revisi' => 'badge-pink',
        'selesai' => 'badge-green',
        'dibatalkan' => 'badge-gray',
        'ditolak' => 'badge-gray',
    ][$code] ?? 'badge-gray';
@endphp
<span {{ $attributes->merge(['class' => 'badge '.$kelas]) }}><span class="size-1.5 rounded-full bg-ink"></span>{{ $label }}</span>