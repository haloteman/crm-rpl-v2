<section class="card p-5">
    <h2 class="font-display text-xl font-extrabold">Riwayat status</h2>
    <ol class="mt-4 space-y-4 border-l-2 border-ink pl-6">
        @foreach ($order->statusHistories->sortBy('changed_at') as $riwayat)
            <li class="relative">
                <span class="absolute -left-[37px] top-0 flex size-7 items-center justify-center rounded-full border-2 border-ink {{ $loop->last ? 'bg-sun' : 'bg-lime' }}"><x-icon name="check" class="size-3.5" /></span>
                <div class="font-bold">{{ $riwayat->from_status ? ($labelStatus[$riwayat->to_status] ?? $riwayat->to_status) : 'Pesanan diajukan' }}</div>
                <div class="text-xs text-slate-500">{{ $riwayat->changed_at->translatedFormat('d M Y') }}</div>
            </li>
        @endforeach
    </ol>
</section>