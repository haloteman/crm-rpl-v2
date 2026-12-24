{{-- skor RFM 1-5 sebagai lima kotak kecil --}}
@props(['huruf', 'nilai'])
<span {{ $attributes->merge(['class' => 'flex items-center gap-1.5']) }} title="{{ $huruf }} = {{ $nilai }} dari 5">
    <span class="w-3 text-[11px] font-bold">{{ $huruf }}</span>
    <span class="flex gap-0.5" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++)
            <span class="h-3 w-2 rounded-[2px] border border-ink {{ $i <= $nilai ? 'bg-violet' : 'bg-white' }}"></span>
        @endfor
    </span>
    <span class="font-mono text-xs font-bold">{{ $nilai }}</span>
</span>