{{-- satu baris pesanan masuk, tanpa nominal --}}
@props(['order'])
<a href="{{ route('pesanan-masuk.show', $order) }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 px-5 py-3 hover:bg-thead']) }}>
    <x-ikon-layanan :layanan="$order->service" class="size-10! [&>svg]:size-5!" />
    <span class="min-w-0 flex-1">
        <span class="block truncate text-sm font-bold">{{ $order->title }}</span>
        <span class="block truncate text-xs text-slate-500"><span class="font-mono font-bold text-ink">{{ $order->order_code }}</span> · {{ $order->contact_name }} · tenggat {{ $order->expected_deadline->translatedFormat('d M') }}</span>
    </span>
    <span class="shrink-0 text-[11px] text-slate-500">{{ $order->created_at->diffForHumans(short: true) }}</span>
</a>