{{-- jumlah per tahap, dibaca dari kiri ke kanan. tahap: [label, jumlah, href] --}}
@props(['tahap'])
<div {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-2 sm:grid-cols-3 lg:flex']) }}>
    @foreach ($tahap as $t)
        <a href="{{ $t['href'] }}" class="flex flex-1 flex-col justify-between gap-2 rounded-xl border-2 border-ink p-3 transition hover:-translate-y-0.5 hover:shadow-hard-sm {{ $t['jumlah'] ? 'bg-lime-tint' : 'bg-white' }}">
            <span class="text-[11px] font-bold leading-tight">{{ $loop->iteration }}. {{ $t['label'] }}</span>
            <span class="font-display text-3xl font-extrabold leading-none">{{ $t['jumlah'] }}</span>
        </a>
    @endforeach
</div>