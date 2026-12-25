@props(['name', 'title', 'eyebrow' => null, 'size' => 'max-w-lg', 'side' => false, 'persistent' => false])
{{-- popup / panel samping. Induknya harus punya x-data="{ dialog: null }" --}}
<div x-show="dialog === '{{ $name }}'" x-cloak x-transition.opacity
     @if (! $persistent) @keydown.escape.window="if (dialog === '{{ $name }}') dialog = null" @endif
     class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 {{ $side ? 'flex justify-end' : 'p-4' }}" role="dialog" aria-modal="true">
    <div class="{{ $side ? 'min-h-full h-fit self-start w-full max-w-md border-l-2 border-ink bg-white' : 'card mx-auto my-6 w-full overflow-hidden '.$size }}" @if (! $persistent) @click.outside="dialog = null" @endif>
        <div class="flex items-start justify-between gap-4 border-b border-line px-5 pb-4 pt-5 sm:px-6">
            <div>
                @if ($eyebrow) <p class="eyebrow">{{ $eyebrow }}</p> @endif
                <h2 class="font-display text-2xl font-extrabold leading-tight">{{ $title }}</h2>
            </div>
            <button type="button" @click="dialog = null" aria-label="Tutup" class="flex size-9 shrink-0 items-center justify-center rounded-lg border-2 border-ink bg-white hover:bg-lime">
                <x-icon name="x-mark" class="size-4" />
            </button>
        </div>
        {{ $slot }}
    </div>
</div>