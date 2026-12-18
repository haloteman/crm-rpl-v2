@php($p = $proyek)
<a href="{{ route($rute, $p) }}" class="flex items-center justify-between gap-4 rounded-xl border-2 border-ink bg-white px-4 py-3 transition hover:-translate-y-0.5 hover:bg-lime-tint hover:shadow-hard-sm">
    <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-mono text-xs font-bold">{{ $p->order->order_code }}</span>
            <span class="tag">{{ $p->order->service->name }}</span>
            @if ($p->status->code === 'revisi') <span class="badge badge-coral">Revisi</span> @endif
        </div>
        <div class="mt-1 truncate font-bold">{{ $p->order->title }}</div>
        @if (! empty($tim) && $p->members->isNotEmpty()) <div class="truncate text-xs text-slate-500">{{ $p->namaTim() }}</div> @endif
        @if ($p->status->code !== 'selesai') <x-progress :value="$p->progress_percentage" class="mt-2 max-w-xs" /> @endif
    </div>
    <div class="shrink-0 text-right text-sm"><x-tenggat :project="$p" /></div>
</a>
