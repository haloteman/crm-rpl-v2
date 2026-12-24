@props(['status'])
@php
    $peta = [
        'unpaid' => ['Belum dibayar', 'badge-red'],
        'dp_received' => ['Termin berjalan', 'badge-tint'],
        'paid' => ['Lunas', 'badge-green'],
    ][$status] ?? ['—', 'badge-gray'];
@endphp
<span {{ $attributes->merge(['class' => 'badge '.$peta[1]]) }}>{{ $peta[0] }}</span>
