@props(['status'])
@php
    $peta = [
        'lead' => ['Lead', 'badge-gray'],
        'new_customer' => ['New Customer', 'badge-sky'],
        'returning_customer' => ['Pelanggan Lama', 'badge-blue'],
    ][$status] ?? [ucfirst(str_replace('_', ' ', (string) $status)), 'badge-gray'];
@endphp
<span {{ $attributes->merge(['class' => 'badge '.$peta[1]]) }}>{{ $peta[0] }}</span>