@props(['project', 'bare' => false])
@if ($project->stages->isNotEmpty())
    @php
        // kenaikan tiap tahap per desainer: [nama tahap => [nama orang => %]]
        $pengerja = [];
        foreach ($project->progressUpdates->groupBy('updated_by') as $milik) {
            foreach (\App\Services\Kontribusi::perTahap($milik->pluck('changes')) as $tahap => $naik) {
                $pengerja[$tahap][$milik->first()->updater?->name ?? '-'] = $naik;
            }
        }
    @endphp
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
                    @if (! empty($pengerja[$t->name]))
                        <p class="mt-1 text-xs text-slate-600">Oleh: {{ collect($pengerja[$t->name])->map(fn ($naik, $nama) => $nama.' (+'.$naik.'%)')->implode(', ') }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </{{ $bare ? 'div' : 'section' }}>
@endif
