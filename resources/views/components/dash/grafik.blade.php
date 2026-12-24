{{-- grafik batang sederhana. data: [label, nilai, teks]; batang terakhir (bulan berjalan) diwarnai --}}
@props(['data'])
@php $maks = max(1, collect($data)->max('nilai')); @endphp
<div {{ $attributes->merge(['class' => '']) }}>
    <div class="flex h-44 items-end gap-2 border-b-2 border-ink sm:gap-4">
        @foreach ($data as $d)
            @php $tinggi = $d['nilai'] > 0 ? max(5, round($d['nilai'] / $maks * 85)) : 0; @endphp
            <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                <span class="whitespace-nowrap text-[11px] font-bold">{{ $d['teks'] }}</span>
                <div class="w-full max-w-12 rounded-t-lg border-2 border-b-0 border-ink {{ $loop->last ? 'bg-lime' : 'bg-violet' }}" style="height: {{ $tinggi }}%"></div>
            </div>
        @endforeach
    </div>
    <div class="flex gap-2 pt-1.5 sm:gap-4">
        @foreach ($data as $d)
            <span class="flex-1 text-center text-[11px] font-bold uppercase {{ $loop->last ? 'text-violet' : 'text-slate-500' }}">{{ $d['label'] }}</span>
        @endforeach
    </div>
</div>