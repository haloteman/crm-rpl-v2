@extends('layouts.app')
@section('title', 'Penugasan Proyek')
@section('heading', 'Penugasan Proyek')

@section('content')
@php $saya = auth()->user(); @endphp
<div x-data="{ dialog: null }">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="eyebrow">Penugasan Proyek</p>
            <h1 class="page-title mt-1">Proyek belum ditugaskan.</h1>
            <p class="page-sub max-w-xl">Hanya proyek yang DP-nya sudah diterima Owner yang muncul di sini. Pilih Desainer berdasarkan keahlian dan beban kerja.</p>
        </div>
        <span class="badge badge-sun self-start px-3 py-1.5 text-xs sm:self-auto"><span class="size-1.5 rounded-full bg-ink"></span>{{ $proyek->count() }} menunggu penugasan</span>
    </div>

    @error('designer_id')
        <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">
            <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" /> {{ $message }}
        </div>
    @enderror

    <div class="mt-6 grid gap-5 lg:grid-cols-2">
        @forelse ($proyek as $p)
            @php $order = $p->order; @endphp
            <article class="card p-5">
                <div class="flex items-start gap-4">
                    <x-ikon-layanan :layanan="$order->service" />
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-semibold">{{ $order->order_code }}</span>
                            <x-status code="dp_diterima" label="DP diterima" />
                        </div>
                        <h2 class="mt-1 font-display text-xl font-extrabold leading-tight">{{ $order->title }}</h2>
                        <p class="text-sm text-slate-500">{{ $order->service->name }} · {{ $order->contact_name }}</p>
                    </div>
                </div>
                <p class="mt-4 text-sm">{{ \Illuminate\Support\Str::limit($order->description, 170) }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <span class="tag">{{ $order->references->count() }} referensi</span>
                    <x-tenggat :project="$p" :tag="true" />
                </div>
                <div class="mt-4 flex gap-2">
                    <button type="button" @click="dialog = 'tugas-{{ $p->id }}'" class="btn-primary">Tugaskan</button>
                    <a href="{{ route('pemantauan.show', $p) }}" class="btn-outline">Detail</a>
                </div>
            </article>

            {{-- panel samping: pilih desainer --}}
            <x-dialog name="tugas-{{ $p->id }}" :title="$order->order_code.' · '.$order->title" eyebrow="Penugasan Proyek" :side="true">
                @php
                    $namaLayanan = $order->service->name;
                    $cocok = fn ($d) => $d->designerSkills->contains(fn ($s) => $s->service?->name === $namaLayanan);
                    $urut = $desainer->where('id', '!=', $saya->id)
                        ->sortBy([fn ($a, $b) => $cocok($b) <=> $cocok($a), fn ($a, $b) => $a->proyek_aktif <=> $b->proyek_aktif])
                        ->values();
                    $dirinya = $desainer->firstWhere('id', $saya->id);
                @endphp
                <form method="POST" action="{{ route('penugasan.simpan', $p) }}" class="flex min-h-[calc(100vh-5rem)] flex-col">
                    @csrf
                    <div class="flex-1 space-y-4 px-5 py-5 sm:px-6">
                        <div class="rounded-xl border-2 border-ink bg-canvas p-4 text-sm">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="tag">{{ $namaLayanan }}</span>
                                <x-tenggat :project="$p" :tag="true" />
                            </div>
                            <p class="mt-3">{{ $order->description }}</p>
                            @if ($order->consultation?->revision_terms)
                                <p class="mt-3"><strong>Ketentuan revisi:</strong> {{ $order->consultation->revision_terms }}</p>
                            @endif
                            @if ($order->references->isNotEmpty())
                                <div class="mt-3"><x-referensi :order="$order" /></div>
                            @endif
                        </div>

                        <p class="text-sm"><strong>Pilih Desainer</strong> <span class="text-slate-500">urut berdasarkan kecocokan keahlian</span></p>

                        <div class="space-y-3">
                            @foreach ($urut as $d)
                                <label class="block cursor-pointer rounded-xl border-2 border-ink bg-white p-3.5 has-[input:checked]:bg-lime has-[input:checked]:shadow-hard-sm">
                                    <input type="radio" name="designer_id" value="{{ $d->id }}" class="sr-only">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs font-bold">{{ collect(explode(' ', $d->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</span>
                                        <span class="font-bold">{{ $d->name }}</span>
                                        @if ($cocok($d)) <span class="badge badge-green">Cocok</span> @endif
                                        <span class="ml-auto flex items-center gap-2 text-xs font-bold">
                                            <span class="flex gap-0.5">
                                                @for ($i = 1; $i <= 4; $i++) <span class="h-2.5 w-3.5 rounded-sm border-[1.5px] border-ink {{ $i <= $d->proyek_aktif ? 'bg-violet' : 'bg-white' }}"></span> @endfor
                                            </span>
                                            {{ $d->proyek_aktif }} proyek aktif
                                        </span>
                                    </div>
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @forelse ($d->designerSkills as $skill) <span class="tag">{{ $skill->service?->name }}</span> @empty <span class="text-xs text-slate-500">Belum ada keahlian tercatat</span> @endforelse
                                    </div>
                                </label>
                            @endforeach

                            @if ($dirinya)
                                <label class="block cursor-pointer rounded-xl border-2 border-dashed border-ink bg-white p-3.5 has-[input:checked]:border-solid has-[input:checked]:bg-lime has-[input:checked]:shadow-hard-sm">
                                    <input type="radio" name="designer_id" value="{{ $dirinya->id }}" class="sr-only">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-pink-200 text-xs font-bold">{{ collect(explode(' ', $dirinya->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</span>
                                        <span class="font-bold">Kerjakan sendiri</span>
                                        <span class="ml-auto text-xs font-bold">{{ $dirinya->proyek_aktif }} proyek aktif</span>
                                    </div>
                                    <p class="mt-2 text-xs text-slate-600">Anda menugaskan proyek ini kepada diri sendiri dan memperbarui progres seperti Desainer.</p>
                                </label>
                            @endif
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                        <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                        <button type="submit" class="btn-dark">Tugaskan</button>
                    </div>
                </form>
            </x-dialog>
        @empty
            <div class="card p-10 text-center lg:col-span-2">
                <x-icon name="check-circle" class="mx-auto size-10" />
                <p class="mt-3 font-display text-xl font-extrabold">Semua proyek sudah ditugaskan.</p>
                <p class="mt-1 text-sm text-slate-600">Proyek baru muncul di sini setelah Owner mencatat DP.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection