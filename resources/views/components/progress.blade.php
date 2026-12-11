@props(['value' => 0, 'late' => false, 'label' => true])
<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <div class="h-3 flex-1 overflow-hidden rounded-full border-2 border-ink bg-white">
        <div class="h-full {{ $late ? 'bg-coral' : 'bg-violet' }}" style="width: {{ max(0, min(100, (int) $value)) }}%"></div>
    </div>
    @if ($label) <span class="w-10 text-right text-xs font-bold">{{ (int) $value }}%</span> @endif
</div>