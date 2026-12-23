@props(['update'])
<span class="inline-flex items-center gap-1.5 rounded-full border-2 border-ink bg-lime px-2.5 py-0.5 text-xs font-bold">
    Dikerjakan oleh {{ $update->updater?->name ?? '-' }}
</span>
