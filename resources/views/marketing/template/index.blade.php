@extends('layouts.app')
@section('title', 'Template Promo')
@section('heading', 'Template Promo')

@section('content')
@php $segmen = \App\Models\CustomerRfmScore::SEGMEN; @endphp
<div x-data="{ dialog: null, tab: 'daftar', saring: '' }">
    <x-tab-marketing />
    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="eyebrow">Marketing</p>
            <h1 class="page-title mt-1">Template <span class="mark">promo</span>.</h1>
            <p class="page-sub max-w-xl">Satu template untuk satu segmen, bisa dijadwalkan terkirim otomatis lewat WhatsApp. Tulis {nama} untuk diganti nama pelanggan.</p>
        </div>
        <a href="{{ route('template-promo.create') }}" class="btn-primary self-start"><x-icon name="plus" class="size-4" /> Buat Template</a>
    </div>

    <x-angka class="mt-5" :items="[
        ['label' => 'Semua template', 'nilai' => $templates->count()],
        ['label' => 'Menunggu jadwal', 'nilai' => $templates->filter(fn ($t) => $t->scheduled_at && ! $t->dispatched_at)->count(), 'warna' => 'lime'],
        ['label' => 'Sudah diantrekan', 'nilai' => $templates->whereNotNull('dispatched_at')->count()],
        ['label' => 'Pesan gagal', 'nilai' => $templates->sum('gagal_count'), 'warna' => $templates->sum('gagal_count') ? 'sun' : 'white'],
    ]" />

    <div class="mt-5 flex gap-2" role="tablist">
        <button type="button" role="tab" :aria-selected="tab === 'daftar'" @click="tab = 'daftar'" class="chip" :class="tab === 'daftar' && 'chip-active'">Daftar template</button>
        <button type="button" role="tab" :aria-selected="tab === 'kalender'" @click="tab = 'kalender'" class="chip" :class="tab === 'kalender' && 'chip-active'"><x-icon name="calendar" class="size-4" /> Jadwal 12 bulan</button>
    </div>

    <section class="card mt-3 overflow-hidden" x-show="tab === 'kalender'" x-cloak>
        <div class="max-h-[560px] divide-y divide-line overflow-y-auto">
            @foreach ($kalender as $bulan)
                <div class="flex gap-4 px-5 {{ $bulan['isi']->isEmpty() ? 'py-2' : 'py-4' }}">
                    <div class="w-24 shrink-0">
                        <p class="text-sm font-extrabold {{ $bulan['isi']->isEmpty() ? 'text-slate-400' : '' }}">{{ $bulan['bulan']->translatedFormat('F') }}</p>
                        <p class="text-xs text-slate-400">{{ $bulan['bulan']->format('Y') }}</p>
                    </div>
                    <div class="flex min-w-0 flex-1 flex-wrap items-center gap-2 border-l-2 border-ink pl-4">
                        @forelse ($bulan['isi'] as $t)
                            <a href="{{ route('template-promo.edit', $t) }}" class="flex min-w-52 items-center gap-3 rounded-xl border-2 border-ink px-3 py-2 hover:shadow-hard-sm {{ $t->dispatched_at ? 'bg-white' : 'bg-lime-tint' }}">
                                <span class="font-display text-xl font-extrabold">{{ $t->scheduled_at->format('d') }}</span>
                                <span class="min-w-0"><span class="block truncate text-sm font-bold">{{ $t->event_name ?: $t->title }}</span><span class="block text-xs text-slate-500">{{ $t->namaSegmen() }} · {{ $t->dispatched_at ? 'sudah diantrekan' : $t->scheduled_at->format('H:i') }}</span></span>
                            </a>
                        @empty
                            <span class="text-xs text-slate-400">Belum ada jadwal</span>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div x-show="tab === 'daftar'">
        <div class="mt-3 flex gap-1.5 overflow-x-auto pb-1">
            <button type="button" @click="saring = ''" class="chip" :class="saring === '' && 'bg-lime!'">Semua segmen</button>
            @foreach ($segmen as $kode => $nama)
                <button type="button" @click="saring = '{{ $kode }}'" class="chip" :class="saring === '{{ $kode }}' && 'bg-lime!'">{{ $nama }}</button>
            @endforeach
        </div>

        <div class="mt-3 space-y-4">
        @forelse ($templates as $template)
            <article class="card flex flex-col overflow-hidden md:flex-row" x-show="saring === '' || saring === '{{ $template->segment }}'">
                <img src="{{ route('promo.poster', $template) }}" alt="Poster {{ $template->title }}" class="aspect-video w-full border-b-2 border-ink object-cover md:aspect-auto md:w-44 md:self-stretch md:border-b-0 md:border-r-2">
                <div class="min-w-0 flex-1 p-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <h2 class="mr-1 font-display text-lg font-extrabold">{{ $template->title }}</h2>
                        @if ($template->segment) <span class="tag bg-lime">{{ $template->namaSegmen() }}</span> @else <span class="tag bg-warn-tint">Segmen belum diatur</span> @endif
                        @if ($template->event_name) <span class="tag">{{ $template->event_name }}</span> @endif
                    </div>
                    <p class="mt-1 line-clamp-2 whitespace-pre-line text-sm text-slate-600">{{ $template->body }}</p>
                    <div class="mt-2 text-sm font-semibold">
                        @if ($template->dispatched_at)
                            Diantrekan {{ $template->dispatched_at->translatedFormat('d M Y, H:i') }}
                            <span class="text-xs font-normal text-slate-500">· Terkirim {{ $template->terkirim_count }} · Antre {{ $template->antre_count }} · Gagal {{ $template->gagal_count }}</span>
                            @if ($template->antre_count) <span class="block text-xs font-normal text-slate-500">Pesan antre dikirim oleh proses <code>php artisan queue:work</code>. Pastikan sedang berjalan.</span> @endif
                        @elseif ($template->scheduled_at)
                            <x-icon name="clock" class="inline size-4 align-text-bottom" /> Terjadwal {{ $template->scheduled_at->translatedFormat('d M Y, H:i') }}
                        @else
                            <span class="text-slate-500">Tidak dijadwalkan (kirim manual)</span>
                        @endif
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <a href="{{ route('template-promo.edit', $template) }}" class="btn-outline px-3 py-1.5 text-xs">Ubah</a>
                        <form method="POST" action="{{ route('template-promo.duplikat', $template) }}">
                            @csrf
                            <button class="btn-outline px-3 py-1.5 text-xs"><x-icon name="copy" class="size-3.5" /> Duplikat</button>
                        </form>
                        @if ($template->gagal_count)
                            <form method="POST" action="{{ route('template-promo.kirim-ulang', $template) }}">@csrf <button type="submit" class="btn-outline px-3 py-1.5 text-xs">Kirim ulang {{ $template->gagal_count }} gagal</button></form>
                        @endif
                        @if ($template->segment && ! $template->dispatched_at)
                            <button type="button" @click="dialog = 'sekarang-{{ $template->id }}'" class="btn-primary px-3 py-1.5 text-xs"><x-icon name="paper-airplane" class="size-3.5" /> Kirim sekarang</button>
                        @endif
                        <button type="button" @click="dialog = 'hapus-{{ $template->id }}'" class="btn-outline px-3 py-1.5 text-xs text-lost" aria-label="Hapus {{ $template->title }}"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                        <span class="ml-auto text-xs text-slate-400">Dibuat {{ $template->creator->name }}, {{ $template->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
            </article>

            <x-dialog name="sekarang-{{ $template->id }}" title="Kirim promo sekarang?" eyebrow="Template Promo" size="max-w-md">
                <form method="POST" action="{{ route('template-promo.kirim-sekarang', $template) }}">
                    @csrf
                    <div class="px-5 py-5 sm:px-6">
                        <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                            <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
                            <p>Pesan teks <strong>{{ $template->title }}</strong> diantrekan ke semua pelanggan segmen <strong>{{ $template->namaSegmen() }}</strong> sekarang, tanpa menunggu jadwal. Tidak bisa dibatalkan.</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                        <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                        <button type="submit" class="btn-dark">Ya, kirim sekarang</button>
                    </div>
                </form>
            </x-dialog>

            <x-dialog name="hapus-{{ $template->id }}" title="Hapus template ini?" eyebrow="Template Promo" size="max-w-md">
                <form method="POST" action="{{ route('template-promo.hapus', $template) }}">
                    @csrf
                    <div class="px-5 py-5 sm:px-6">
                        <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                            <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
                            <p>Template <strong>{{ $template->title }}</strong> tidak bisa dipakai lagi. Riwayat promo yang sudah dikirim tetap tersimpan.</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                        <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                        <button type="submit" class="btn-danger">Ya, hapus</button>
                    </div>
                </form>
            </x-dialog>

        @empty
            <div class="card p-8 text-center text-sm text-slate-500">Belum ada template promo. Buat template pertama untuk mulai mengirim promo.</div>
        @endforelse
        </div>
    </div>
</div>
@endsection