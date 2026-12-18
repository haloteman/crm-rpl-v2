@props(['project', 'bare' => false])
@if ($project->stages->isNotEmpty())
    <{{ $bare ? 'div' : 'section' }} @class(['card p-5' => ! $bare])>
        @unless ($bare) <h2 class="font-display text-xl font-extrabold">Tahapan pengerjaan</h2> @endunless
        <ol class="{{ $bare ? 'mt-5' : 'mt-4' }} space-y-4">
            @foreach ($project->stages as $t)
                <li>
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex items-center gap-2 font-semibold">
                            <span class="flex size-5 items-center justify-center rounded-full border-2 border-ink {{ $t->percentage >= 100 ? 'bg-lime' : 'bg-white' }}">@if ($t->percentage >= 100) <x-icon name="check" class="size-3" /> @endif</span>
                            {{ $t->name }}
                        </span>
                        <span class="font-bold">{{ $t->percentage }}%</span>
                    </div>
                    <x-progress :value="$t->percentage" :label="false" class="mt-1.5" />
                </li>
            @endforeach
        </ol>
    </{{ $bare ? 'div' : 'section' }}>
@endif
