@props(['layanan', 'data' => null])
{{-- rata-rata rating satu layanan; diklik membuka ulasan layanan tersebut --}}
<a href="{{ route('website.ulasan', ['layanan' => $layanan->slug]) }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 whitespace-nowrap rounded-full border-2 border-ink bg-white px-2.5 py-0.5 text-xs font-bold hover:bg-lime']) }}
   aria-label="{{ $data ? 'Rating '.number_format($data->rata, 1, ',', '.').' dari 5, '.$data->jumlah.' ulasan '.$layanan->name : 'Belum ada ulasan '.$layanan->name }}">
    @if ($data)
        <x-icon name="star" class="size-3.5 fill-sun" /> {{ number_format($data->rata, 1, ',', '.') }} <span class="font-medium text-slate-500">({{ $data->jumlah }})</span>
    @else
        <x-icon name="star" class="size-3.5 text-slate-400" /> <span class="font-medium text-slate-500">Baru</span>
    @endif
</a>