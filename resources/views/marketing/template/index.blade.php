@extends('layouts.app')
@section('title', 'Template Promo')
@section('heading', 'Template Promo')

@section('content')
<p class="eyebrow">Marketing</p>
<div class="flex flex-wrap items-end justify-between gap-3">
    <h1 class="page-title mt-1">Template promo.</h1>
    <a href="{{ route('template-promo.create') }}" class="btn-primary">Buat Template</a>
</div>
<p class="page-sub max-w-xl">Template dipakai ulang saat mengirim promo. Tulis {nama} di teks untuk diganti nama pelanggan.</p>

<div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
    @forelse ($templates as $template)
        <div class="card overflow-hidden">
            <img src="{{ route('promo.poster', $template) }}" alt="Poster {{ $template->title }}" class="aspect-video w-full border-b-2 border-ink object-cover">
            <div class="p-4">
                <p class="font-bold">{{ $template->title }}</p>
                <p class="mt-1 line-clamp-3 whitespace-pre-line text-sm text-slate-500">{{ $template->body }}</p>
                <p class="mt-3 text-xs text-slate-500">Dibuat {{ $template->creator->name }}, {{ $template->created_at->translatedFormat('d M Y') }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('template-promo.edit', $template) }}" class="btn-outline px-3 py-1.5 text-xs">Ubah</a>
                    <form method="POST" action="{{ route('template-promo.duplikat', $template) }}">
                        @csrf
                        <button class="btn-outline px-3 py-1.5 text-xs">Duplikat</button>
                    </form>
                    <form method="POST" action="{{ route('template-promo.hapus', $template) }}" onsubmit="return confirm('Hapus template ini? Riwayat promo yang sudah dikirim tetap tersimpan.')">
                        @csrf
                        <button class="btn-outline px-3 py-1.5 text-xs text-lost">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada template promo.</p>
    @endforelse
</div>
@endsection
