@extends('layouts.app')
@section('title', isset($template) ? 'Ubah Template Promo' : 'Buat Template Promo')
@section('heading', 'Template Promo')

@section('content')
<a href="{{ route('template-promo.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink"><x-icon name="arrow-left" class="size-3.5" /> Kembali ke template</a>
<h1 class="page-title mt-3">{{ isset($template) ? 'Ubah' : 'Buat' }} template promo.</h1>

<form method="POST" action="{{ isset($template) ? route('template-promo.update', $template) : route('template-promo.store') }}" enctype="multipart/form-data"
      class="mt-5 grid max-w-5xl items-start gap-5 lg:grid-cols-[1fr_360px]"
      x-data="{ teks: @js(old('body', $template->body ?? 'Halo {nama}, ')), poster: @js(isset($template) ? route('promo.poster', $template) : null) }">
    @csrf
    <section class="card space-y-4 p-5 sm:p-6">
        <div>
            <label for="title" class="label">Judul promo</label>
            <input id="title" name="title" value="{{ old('title', $template->title ?? '') }}" maxlength="100" placeholder="Contoh: Diskon 20% desain logo" class="field mt-1.5 @error('title') border-lost @enderror">
            @error('title') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="segment" class="label">Segmen tujuan</label>
            <select id="segment" name="segment" class="field mt-1.5 @error('segment') border-lost @enderror">
                <option value="">Pilih segmen pelanggan</option>
                @foreach (\App\Models\CustomerRfmScore::SEGMEN as $kode => $nama)
                    <option value="{{ $kode }}" @selected(old('segment', $template->segment ?? '') == $kode)>{{ $nama }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Promo hanya dikirim ke pelanggan di segmen ini.</p>
            @error('segment') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="event_name" class="label">Nama event <span class="tag ml-1">Opsional</span></label>
                <input id="event_name" name="event_name" value="{{ old('event_name', $template->event_name ?? '') }}" maxlength="100" placeholder="Contoh: Hari Raya Idulfitri" class="field mt-1.5 @error('event_name') border-lost @enderror">
                @error('event_name') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="scheduled_at" class="label">Jadwal kirim otomatis <span class="tag ml-1">Opsional</span></label>
                @php $terkunci = isset($template) && $template->dispatched_at; @endphp
                <input id="scheduled_at" name="scheduled_at" type="datetime-local" @disabled($terkunci) value="{{ old('scheduled_at', isset($template) ? $template->scheduled_at?->format('Y-m-d\TH:i') : '') }}" min="{{ now()->format('Y-m-d\TH:i') }}" max="{{ now()->addYear()->format('Y-m-d\TH:i') }}" class="field mt-1.5 @error('scheduled_at') border-lost @enderror">
                <p class="mt-1 text-xs text-slate-500">{{ $terkunci ? 'Promo ini sudah diantrekan, jadwal tidak bisa diubah.' : 'Maksimal 1 tahun ke depan. Kosongkan jika tidak dikirim otomatis.' }}</p>
                @error('scheduled_at') <p class="err">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="body" class="label">Teks promo</label>
            <textarea id="body" name="body" rows="6" maxlength="1000" x-model="teks" class="field mt-1.5 @error('body') border-lost @enderror"></textarea>
            <div class="mt-1 flex justify-between text-xs text-slate-500"><span>Tulis {nama} di tempat nama pelanggan.</span><span x-text="teks.length + '/1000'"></span></div>
            @error('body') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="poster" class="label">Poster (JPG, maks. 2 MB)</label>
            <input id="poster" name="poster" type="file" accept=".jpg,.jpeg" @change="poster = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : poster" class="field mt-1.5 @error('poster') border-lost @enderror">
            @isset($template) <p class="mt-1 text-xs text-slate-500">Kosongkan jika poster tidak diganti.</p> @endisset
            @error('poster') <p class="err">{{ $message }}</p> @enderror
        </div>
        <button class="btn-primary">{{ isset($template) ? 'Simpan Perubahan' : 'Simpan Template' }}</button>
    </section>

    <section class="card overflow-hidden lg:sticky lg:top-6">
        <p class="border-b border-line px-5 py-3 text-xs font-bold uppercase tracking-[0.12em]">Pratinjau pesan WhatsApp</p>
        <div class="space-y-3 bg-lime-tint p-5">
            <template x-if="poster"><img :src="poster" alt="Pratinjau poster" class="w-full rounded-lg border-2 border-ink"></template>
            <template x-if="! poster"><div class="flex aspect-video items-center justify-center rounded-lg border-2 border-dashed border-ink text-xs text-slate-500">Poster belum dipilih</div></template>
            <p class="whitespace-pre-line rounded-xl border-2 border-ink bg-white p-4 text-sm" x-text="teks.replaceAll('{nama}', 'Budi') + '\n\n(tautan poster)'"></p>
        </div>
    </section>
</form>
@endsection
