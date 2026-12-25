{{-- satu baris proyek gaya agenda: tanggal tenggat di kiri --}}
@props(['project', 'href', 'tim' => false])
@php
    $selesai = $project->status->code === 'selesai';
    $sisa = $project->sisaHari();
    [$kotak, $teks] = match (true) {
        $selesai => ['bg-lime', 'selesai'],
        $sisa < 0 => ['bg-coral', 'terlambat '.abs($sisa).' hari'],
        $sisa === 0 => ['bg-[#ff9f43]', 'hari ini'],
        $sisa <= 3 => ['bg-sun', $sisa.' hari lagi'],
        default => ['bg-white', $sisa.' hari lagi'],
  };
@endphp
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-start gap-3 px-5 py-3.5 hover:bg-thead']) }}>
    <span class="flex w-14 shrink-0 flex-col items-center rounded-xl border-2 border-ink py-1.5 {{ $kotak }}">
        <span class="font-display text-xl font-extrabold leading-none">{{ $project->deadline->format('d') }}</span>
        <span class="text-[10px] font-bold uppercase">{{ $project->deadline->translatedFormat('M') }}</span>
    </span>
    <span class="min-w-0 flex-1">
        <span class="block truncate font-bold">{{ $project->order->title }}</span>
        <span class="block truncate text-xs text-slate-500">
            <span class="font-mono font-bold text-ink">{{ $project->order->order_code }}</span> · {{ $project->order->service->name }}@if ($tim && $project->members->isNotEmpty()) · {{ $project->namaTim() }}@endif
        </span>
        @if (! $selesai) <x-progress :value="$project->progress_percentage" class="mt-1.5 max-w-sm" /> @endif
    </span>
    <span class="flex shrink-0 flex-col items-end gap-1">
        <span class="whitespace-nowrap text-xs font-semibold {{ ! $selesai && $sisa < 0 ? 'text-lost' : 'text-slate-600' }}">{{ $teks }}</span>
        @if ($project->status->code === 'revisi') <span class="badge badge-coral">Revisi</span> @endif
    </span>
</a>