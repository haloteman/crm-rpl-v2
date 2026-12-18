@props(['desainer', 'layanan', 'terpilih' => [], 'pic' => null])
{{-- pilih anggota tim (boleh lebih dari satu) dan penanggung jawab --}}
@php
    $cocok = fn ($d) => $d->designerSkills->contains(fn ($s) => $s->service?->name === $layanan);
    $urut = $desainer->sortBy([fn ($a, $b) => $cocok($b) <=> $cocok($a), fn ($a, $b) => $a->proyek_aktif <=> $b->proyek_aktif])->values();
@endphp
<div x-data="{ tim: @js(array_map('strval', $terpilih)), pic: @js((string) $pic) }" class="space-y-3">
    <p class="text-sm"><strong>Pilih tim desain</strong> <span class="text-slate-500">boleh lebih dari satu</span></p>
    @foreach ($urut as $d)
        <label class="block cursor-pointer rounded-xl border-2 border-ink bg-white p-3.5 has-[input:checked]:bg-lime has-[input:checked]:shadow-hard-sm">
            <div class="flex items-center gap-3">
                <input type="checkbox" name="anggota[]" value="{{ $d->id }}" x-model="tim" class="size-4 accent-violet">
                <span class="font-bold">{{ $d->name }}{{ $d->id === auth()->id() ? ' (saya)' : '' }}</span>
                @if ($cocok($d)) <span class="badge badge-green">Cocok</span> @endif
                <span class="ml-auto text-xs font-bold">{{ $d->proyek_aktif }} proyek aktif</span>
            </div>
            <div class="mt-2 flex flex-wrap gap-1.5">
                @forelse ($d->designerSkills as $skill) <span class="tag">{{ $skill->service?->name }}</span> @empty <span class="text-xs text-slate-500">Belum ada keahlian tercatat</span> @endforelse
            </div>
        </label>
    @endforeach
    <div x-show="tim.length" x-cloak>
        <label class="label">Penanggung jawab (bisa menandai Revisi dan Selesai)</label>
        <select name="pic" x-model="pic" class="field mt-1.5">
            <option value="">Pilih penanggung jawab</option>
            @foreach ($urut as $d)
                <template x-if="tim.includes('{{ $d->id }}')"><option value="{{ $d->id }}" :selected="pic === '{{ $d->id }}'">{{ $d->name }}</option></template>
            @endforeach
        </select>
    </div>
</div>
