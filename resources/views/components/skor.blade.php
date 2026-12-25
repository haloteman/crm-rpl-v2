{{-- skor RFM 1-5: huruf dan angka, warna mengikuti tinggi rendahnya --}}
@props(['huruf', 'nilai'])
@php $warna = $nilai >= 4 ? 'bg-violet text-white' : ($nilai == 3 ? 'bg-sun' : 'bg-coral'); @endphp
<span {{ $attributes->merge(['class' => 'inline-flex w-16 shrink-0 overflow-hidden rounded-lg border-2 border-ink text-xs font-bold']) }} title="{{ $huruf }} = {{ $nilai }} dari 5">
    <span class="w-6 border-r-2 border-ink bg-white py-1 text-center">{{ $huruf }}</span>
    <span class="flex-1 py-1 text-center font-mono {{ $warna }}">{{ $nilai }}</span>
</span>