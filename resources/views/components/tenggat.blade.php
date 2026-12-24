@props(['project', 'tag' => false])
@php
    $selesai = $project->status->code === 'selesai';
    $sisa = $project->sisaHari();
    $badge = null;

    if ($project->status->code === 'dibatalkan') {
        $selesai = true;
        $rel = 'Dibatalkan';
    } elseif ($selesai) {
        $tepat = ! $project->completed_at || $project->completed_at->startOfDay()->lte($project->deadline);
        $rel = $tepat ? 'Selesai tepat waktu' : 'Selesai terlambat';
    } elseif ($sisa < 0) {
        $rel = 'terlambat '.abs($sisa).' hari';
        $badge = ['Terlambat', 'badge-coral'];
    } elseif ($sisa === 0) {
        $rel = 'hari ini';
        $badge = ['Mendekati tenggat', 'badge-sun'];
    } else {
        $rel = $sisa.' hari lagi';
        $badge = $sisa <= 3 ? ['Mendekati tenggat', 'badge-sun'] : null;
    }
@endphp
@if ($tag)
    <span class="tag">Tenggat {{ $project->deadline->translatedFormat('d M Y') }}</span>
    <span class="tag {{ ! $selesai && $sisa < 0 ? 'bg-lost-tint text-lost' : '' }}">{{ $rel }}</span>
    @if ($badge) <span class="badge {{ $badge[1] }}">{{ $badge[0] }}</span> @endif
@else
    <div class="font-medium">{{ $project->deadline->translatedFormat('d M Y') }}</div>
    <div class="text-xs {{ ! $selesai && $sisa < 0 ? 'font-semibold text-lost' : 'text-slate-500' }}">{{ $rel }}</div>
    @if ($badge) <span class="badge {{ $badge[1] }} mt-1">{{ $badge[0] }}</span> @endif
@endif
