{{-- kapasitas beberapa minggu, minggu pertama = minggu ini --}}
@props(['minggu'])
@php
    $gaya = ['available' => ['bg-lime', 'Tersedia'], 'almost_full' => ['bg-sun', 'Hampir penuh'], 'full' => ['bg-coral', 'Penuh']];
@endphp
<div {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @foreach ($minggu as $m)
        @php $persen = $m['kapasitas'] ? min(100, $m['terisi'] / $m['kapasitas'] * 100) : ($m['terisi'] ? 100 : 0); @endphp
        <div>
            <div class="flex items-center justify-between gap-2 text-xs">
                <span class="font-bold">{{ $loop->first ? 'Minggu ini' : $m['awal_minggu']->translatedFormat('d M').' – '.$m['akhir_minggu']->translatedFormat('d M') }}</span>
                <span><strong>{{ $m['terisi'] }}</strong>/{{ $m['kapasitas'] }} · {{ $gaya[$m['status']][1] }}</span>
            </div>
            <div class="mt-1 overflow-hidden rounded-full border-2 border-ink bg-white {{ $loop->first ? 'h-5' : 'h-3' }}">
                <div class="h-full {{ $gaya[$m['status']][0] }}" style="width: {{ $persen }}%"></div>
            </div>
        </div>
    @endforeach
</div>