@extends('layouts.app')
@section('title', isset($template) ? 'Ubah Template Promo' : 'Buat Template Promo')
@section('heading', 'Template Promo')

@section('content')
<a href="{{ route('template-promo.index') }}" class="text-sm font-semibold">&larr; Kembali ke template</a>
<h1 class="page-title mt-2">{{ isset($template) ? 'Ubah' : 'Buat' }} template promo.</h1>

<form method="POST" action="{{ isset($template) ? route('template-promo.update', $template) : route('template-promo.store') }}" enctype="multipart/form-data" class="card mt-5 max-w-2xl space-y-4 p-5 sm:p-6" x-data="{ teks: @js(old('body', $template->body ?? 'Halo {nama}, ')) }">
    @csrf
    <div>
        <label for="title" class="label">Judul promo</label>
        <input id="title" name="title" value="{{ old('title', $template->title ?? '') }}" maxlength="100" class="field mt-1.5 @error('title') border-lost @enderror">
        @error('title') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="body" class="label">Teks promo</label>
        <textarea id="body" name="body" rows="5" maxlength="1000" x-model="teks" class="field mt-1.5 @error('body') border-lost @enderror"></textarea>
        <p class="mt-1 text-xs text-slate-500">Tulis {nama} di tempat nama pelanggan.</p>
        @error('body') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="poster" class="label">Poster (JPG, maks. 2 MB)</label>
        @isset($template)
            <img src="{{ route('promo.poster', $template) }}" alt="Poster saat ini" class="mt-1.5 w-48 rounded-lg border-2 border-ink">
            <p class="mt-1 text-xs text-slate-500">Kosongkan jika poster tidak diganti.</p>
        @endisset
        <input id="poster" name="poster" type="file" accept=".jpg,.jpeg" class="field mt-1.5 @error('poster') border-lost @enderror">
        @error('poster') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div>
        <p class="label">Pratinjau pesan</p>
        <p class="mt-1.5 whitespace-pre-line rounded-xl border-2 border-ink bg-lime-tint p-4 text-sm" x-text="teks.replaceAll('{nama}', 'Budi') + '\n\n(tautan poster)'"></p>
    </div>
    <button class="btn-primary">{{ isset($template) ? 'Simpan Perubahan' : 'Simpan Template' }}</button>
</form>
@endsection
