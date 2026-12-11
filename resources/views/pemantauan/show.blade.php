@extends('layouts.app')
@section('title', $project->order->order_code)
@section('heading', 'Pemantauan Proyek')

@section('content')
@php
    $order = $project->order;
    $isOwner = auth()->user()->hasRole('Owner');
    $selesai = $project->status->code === 'selesai';
    $terlambat = ! $selesai && $project->sisaHari() < 0;
    $bolehPindah = auth()->user()->can('project.assign') && in_array($project->status->code, ['dikerjakan', 'revisi']);
    $pengganti = $desainer->where('id', '!=', $project->designer_id)->values();
    $cocok = fn ($d) => $d->designerSkills->contains(fn ($s) => $s->service?->name === $order->service->name);
    $pengganti = $pengganti->sortBy([fn ($a, $b) => $cocok($b) <=> $cocok($a), fn ($a, $b) => $a->proyek_aktif <=> $b->proyek_aktif])->values();
@endphp
<div x-data="{ dialog: @js($errors->hasAny(['designer_id', 'note']) ? 'pindah' : null) }">
    <nav class="text-sm">
        <a href="{{ route('pemantauan.index') }}" class="font-bold text-violet underline underline-offset-4">{{ $isOwner ? 'Pemantauan Proyek' : 'Semua Proyek' }}</a>
        <span class="text-slate-500">/ <span class="font-mono">{{ $order->order_code }}</span></span>
    </nav>

    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <x-status :code="$project->status->code" :label="$project->status->label" />
                <span class="tag">{{ $order->service->name }}</span>
                @if ($terlambat) <span class="badge badge-coral">terlambat {{ abs($project->sisaHari()) }} hari</span> @endif
            </div>
            <h1 class="page-title mt-2">{{ $order->title }}</h1>
        </div>
        @if ($bolehPindah)
            <button type="button" @click="dialog = 'pindah'" class="btn-outline self-start sm:self-auto"><x-icon name="arrows-right-left" class="size-4" /> Pindahkan</button>
        @endif
    </div>

    @if ($isOwner)
        <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
            <x-icon name="info" class="mt-0.5 size-5 shrink-0" /> <p><strong>Mode lihat:</strong> Owner tidak mengubah proyek.</p>
        </div>
    @endif

    @error('status')
        <div class="mt-5 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">{{ $message }}</div>
    @enderror

    <div class="mt-6 grid items-start gap-5 lg:grid-cols-[1fr_340px]">
        <section class="card p-5">
            <div class="flex items-baseline justify-between gap-3">
                <h2 class="font-display text-xl font-extrabold">Timeline progres</h2>
                <span class="text-xs text-slate-500">Hanya-baca, terbaru di atas</span>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs font-bold"><span>Progres keseluruhan</span></div>
            <x-progress :value="$project->progress_percentage" :late="$terlambat" class="mt-1" />

            <ol class="mt-6 space-y-5 border-l-2 border-ink pl-6">
                @forelse ($project->progressUpdates as $u)
                    <li class="relative">
                        <span class="absolute -left-[37px] top-0 flex size-7 items-center justify-center rounded-full border-2 border-ink {{ $u->stage === 'Ditandai Revisi' ? 'bg-sun' : 'bg-lime' }}"><x-icon name="check" class="size-3.5" /></span>
                        <div class="font-bold">{{ $u->percentage }}% · {{ $u->stage }}</div>
                        <div class="text-xs text-slate-500">{{ $u->created_at->translatedFormat('d M Y') }}</div>
                        @if ($u->note) <p class="mt-1 whitespace-pre-line text-sm">{{ $u->note }}</p> @endif
                        @if ($u->attachments->isNotEmpty())
                            <div class="mt-2 flex flex-wrap gap-2">@foreach ($u->attachments as $lampiran) <x-lampiran :lampiran="$lampiran" /> @endforeach</div>
                        @endif
                    </li>
                @empty
                    <li class="text-sm text-slate-600">Belum ada pembaruan progres dari desainer.</li>
                @endforelse
            </ol>
        </section>

        <div class="space-y-5">
            <section class="card bg-warn-tint p-5">
                <h2 class="flex items-center gap-2 font-display text-xl font-extrabold"><x-icon name="lock" class="size-5" /> Ketentuan revisi yang disepakati</h2>
                <p class="mt-2 whitespace-pre-line text-sm font-semibold">{{ $order->consultation?->revision_terms ?: 'Belum ada ketentuan revisi yang dicatat.' }}</p>
                <p class="mt-3 text-xs text-slate-600">Dicatat Owner saat konsultasi. Hanya-baca.</p>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Ringkasan</h2>
                <dl class="mt-3 grid grid-cols-[90px_1fr] gap-y-2 text-sm">
                    <dt class="text-slate-500">Layanan</dt><dd class="font-semibold">{{ $order->service->name }}</dd>
                    <dt class="text-slate-500">Customer</dt><dd class="font-semibold">{{ $order->customer->name }}</dd>
                    <dt class="text-slate-500">Desainer</dt><dd class="font-semibold">{{ $project->designer?->name ?? 'Belum ditugaskan' }}</dd>
                    <dt class="text-slate-500">Tenggat</dt><dd class="font-semibold">{{ $project->deadline->translatedFormat('d M Y') }} @unless ($selesai) · {{ $project->sisaHari() < 0 ? 'terlambat '.abs($project->sisaHari()).' hari' : $project->sisaHari().' hari lagi' }} @endunless</dd>
                    <dt class="text-slate-500">Diperbarui</dt><dd class="font-semibold">{{ $project->updated_at->translatedFormat('d M') }}</dd>
                </dl>
                <div class="mt-4 text-xs font-bold">Progres</div>
                <x-progress :value="$project->progress_percentage" :late="$terlambat" class="mt-1" />
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Brief dan referensi</h2>
                <p class="mt-2 whitespace-pre-line text-sm">{{ $order->description }}</p>
                <div class="mt-3"><x-referensi :order="$order" /></div>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Riwayat penugasan</h2>
                @if ($project->assignments->isEmpty())
                    <p class="mt-2 text-sm text-slate-600">Belum ditugaskan.</p>
                @else
                    <ol class="mt-4 space-y-4">
                        @foreach ($project->assignments->sortByDesc('assigned_at') as $a)
                            <li class="flex gap-3">
                                <span class="flex size-7 shrink-0 items-center justify-center rounded-full border-2 border-ink {{ $a->assignment_type === 'transfer' ? 'bg-sun' : 'bg-lime' }}">
                                    <x-icon :name="$a->assignment_type === 'transfer' ? 'arrows-right-left' : 'plus'" class="size-3.5" />
                                </span>
                                <div class="text-sm">
                                    <div class="font-bold">{{ $a->assignment_type === 'transfer' ? 'Dipindahkan' : 'Penugasan awal' }}: {{ $a->designer->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $a->assigned_at->translatedFormat('d M Y') }}</div>
                                    @if ($a->note) <p class="mt-1">{{ $a->note }}</p> @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>
        </div>
    </div>

    @can('project.assign')
    @if ($bolehPindah)
    <x-dialog name="pindah" :title="$order->order_code.' · '.$order->title" eyebrow="Pindahkan Proyek">
        <form method="POST" action="{{ route('penugasan.pindah', $project) }}">
            @csrf
            <div class="space-y-4 px-5 py-5 sm:px-6">
                <p class="text-sm">Saat ini dikerjakan oleh <strong>{{ $project->designer?->name }}</strong>. Pilih Desainer pengganti.</p>

                <div class="space-y-3">
                    @foreach ($pengganti as $d)
                        <label class="block cursor-pointer rounded-xl border-2 border-ink bg-white p-3.5 has-[input:checked]:bg-lime has-[input:checked]:shadow-hard-sm">
                            <input type="radio" name="designer_id" value="{{ $d->id }}" class="sr-only" @checked((string) old('designer_id') === (string) $d->id)>
                            <div class="flex items-center gap-3">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs font-bold">{{ collect(explode(' ', $d->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</span>
                                <span class="font-bold">{{ $d->name }}</span>
                                @if ($cocok($d)) <span class="badge badge-green">Cocok</span> @endif
                                <span class="ml-auto flex items-center gap-2 text-xs font-bold">
                                    <span class="flex gap-0.5">@for ($i = 1; $i <= 4; $i++) <span class="h-2.5 w-3.5 rounded-sm border-[1.5px] border-ink {{ $i <= $d->proyek_aktif ? 'bg-violet' : 'bg-white' }}"></span> @endfor</span>
                                    {{ $d->proyek_aktif }} proyek aktif
                                </span>
                            </div>
                            <div class="mt-2 flex flex-wrap gap-1.5">@foreach ($d->designerSkills as $skill) <span class="tag">{{ $skill->service?->name }}</span> @endforeach</div>
                        </label>
                    @endforeach
                </div>
                @error('designer_id') <p class="err">{{ $message }}</p> @enderror

                <div>
                    <label for="note-pindah" class="label">Alasan pemindahan</label>
                    <textarea id="note-pindah" name="note" rows="3" required placeholder="Contoh: Ilham mendapat proyek foto dengan tenggat berdekatan." class="field mt-1.5 @error('note') border-lost @enderror">{{ old('note') }}</textarea>
                    @error('note') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
                    <x-icon name="info" class="mt-0.5 size-5 shrink-0" /> Riwayat progres tetap tersimpan. Desainer sebelumnya tidak lagi melihat proyek ini.
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                <button type="submit" class="btn-dark">Pindahkan proyek</button>
            </div>
        </form>
    </x-dialog>
    @endif
    @endcan
</div>
@endsection