@extends('layouts.app')
@section('title', 'Template Promo')
@section('heading', 'Template Promo')

@section('content')
<div x-data="{ dialog: null }">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="eyebrow">Marketing</p>
            <h1 class="page-title mt-1">Template <span class="mark">promo</span>.</h1>
            <p class="page-sub max-w-xl">Template dipakai ulang saat mengirim promo. Tulis {nama} di teks untuk diganti nama pelanggan.</p>
        </div>
        <a href="{{ route('template-promo.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Buat Template</a>
    </div>

    <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($templates as $template)
            <article class="card flex flex-col overflow-hidden">
                <img src="{{ route('promo.poster', $template) }}" alt="Poster {{ $template->title }}" class="aspect-video w-full border-b-2 border-ink object-cover">
                <div class="flex flex-1 flex-col p-5">
                    <h2 class="font-display text-lg font-extrabold">{{ $template->title }}</h2>
                    <p class="mt-1 line-clamp-3 whitespace-pre-line text-sm text-slate-600">{{ $template->body }}</p>
                    <p class="mt-3 text-xs text-slate-500">Dibuat {{ $template->creator->name }}, {{ $template->created_at->translatedFormat('d M Y') }}</p>
                    <div class="mt-auto flex flex-wrap gap-2 pt-4">
                        <a href="{{ route('template-promo.edit', $template) }}" class="btn-outline px-3 py-1.5 text-xs">Ubah</a>
                        <form method="POST" action="{{ route('template-promo.duplikat', $template) }}">
                            @csrf
                            <button class="btn-outline px-3 py-1.5 text-xs"><x-icon name="copy" class="size-3.5" /> Duplikat</button>
                        </form>
                        <button type="button" @click="dialog = 'hapus-{{ $template->id }}'" class="btn-outline ml-auto px-3 py-1.5 text-xs text-lost" aria-label="Hapus {{ $template->title }}"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                    </div>
                </div>
            </article>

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
            <div class="card p-8 text-center text-sm text-slate-500 md:col-span-2 lg:col-span-3">Belum ada template promo. Buat template pertama untuk mulai mengirim promo.</div>
        @endforelse
    </div>
</div>
@endsection
