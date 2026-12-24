@extends('layouts.app')
@section('title', isset($template) ? 'Ubah Template Promo' : 'Buat Template Promo')
@section('heading', 'Template Promo')

@section('content')
@php
    $terkunci = isset($template) && $template->dispatched_at;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $langkah = 'flex size-8 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime font-display text-base font-extrabold';
@endphp
<a href="{{ route('template-promo.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink"><x-icon name="arrow-left" class="size-3.5" /> Kembali ke template</a>
<p class="eyebrow mt-3">Marketing</p>
<h1 class="page-title mt-1">{{ isset($template) ? 'Ubah' : 'Buat' }} template <span class="mark">promo</span>.</h1>

<form method="POST" action="{{ isset($template) ? route('template-promo.update', $template) : route('template-promo.store') }}" enctype="multipart/form-data"
      class="mt-5 grid max-w-5xl items-start gap-5 lg:grid-cols-[minmax(0,1fr)_320px]"
      x-data="{ teks: @js(old('body', $template->body ?? 'Halo {nama}, ')), poster: @js(isset($template) ? route('promo.poster', $template) : null),
                sisipNama() { const el = this.$refs.isi; const a = el.selectionStart, b = el.selectionEnd; this.teks = this.teks.slice(0, a) + '{nama}' + this.teks.slice(b); this.$nextTick(() => { el.focus(); el.setSelectionRange(a + 6, a + 6); }); } }">
    @csrf
    <div class="space-y-4">
        <section class="card p-5">
            <h2 class="flex items-center gap-3 font-display text-lg font-extrabold"><span class="{{ $langkah }}">1</span> Untuk siapa</h2>
            <fieldset class="mt-3">
                <legend class="label">Segmen tujuan</legend>
                <div class="mt-1.5 grid grid-cols-2 gap-2 sm:grid-cols-3">
                    @foreach (\App\Models\CustomerRfmScore::SEGMEN as $kode => $nama)
                        <label class="cursor-pointer">
                            <input type="radio" name="segment" value="{{ $kode }}" class="peer sr-only" @checked(old('segment', $template->segment ?? '') == $kode)>
                            <span class="block h-full rounded-xl border-2 border-ink px-3 py-2 text-sm font-bold peer-checked:bg-lime peer-checked:shadow-hard-sm peer-focus-visible:ring-4 peer-focus-visible:ring-violet">{{ $simbol[$kode] }} {{ $nama }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
            <p class="mt-1.5 text-xs text-slate-500">Promo hanya dikirim ke pelanggan di segmen ini.</p>
            @error('segment') <p class="err">{{ $message }}</p> @enderror
        </section>

        <section class="card space-y-4 p-5">
            <h2 class="flex items-center gap-3 font-display text-lg font-extrabold"><span class="{{ $langkah }}">2</span> Isi pesan</h2>
            <div>
                <label for="title" class="label">Judul promo</label>
                <input id="title" name="title" value="{{ old('title', $template->title ?? '') }}" maxlength="100" placeholder="Contoh: Diskon 20% desain logo" class="field mt-1.5 @error('title') border-lost @enderror">
                @error('title') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <div class="flex items-center justify-between gap-2">
                    <label for="body" class="label">Teks promo</label>
                    <button type="button" @click="sisipNama()" class="chip px-2.5 py-1">+ nama pelanggan</button>
                </div>
                <textarea id="body" name="body" rows="6" maxlength="1000" x-model="teks" x-ref="isi" class="field mt-1.5 @error('body') border-lost @enderror"></textarea>
                <div class="mt-1 flex justify-between text-xs text-slate-500"><span>{nama} diganti nama pelanggan.</span><span x-text="teks.length + '/1000'"></span></div>
                @error('body') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="poster" class="label">Poster (JPG, maks. 2 MB)</label>
                <input id="poster" name="poster" type="file" accept=".jpg,.jpeg" @change="poster = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : poster" class="field mt-1.5 @error('poster') border-lost @enderror">
                @isset($template) <p class="mt-1 text-xs text-slate-500">Kosongkan jika poster tidak diganti.</p> @endisset
                @error('poster') <p class="err">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="card p-5">
            <h2 class="flex items-center gap-3 font-display text-lg font-extrabold"><span class="{{ $langkah }}">3</span> Kapan dikirim <span class="tag">Opsional</span></h2>
            <div class="mt-3 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="event_name" class="label">Nama event</label>
                    <input id="event_name" name="event_name" value="{{ old('event_name', $template->event_name ?? '') }}" maxlength="100" placeholder="Contoh: Hari Raya Idulfitri" class="field mt-1.5 @error('event_name') border-lost @enderror">
                    @error('event_name') <p class="err">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="scheduled_at" class="label">Jadwal kirim otomatis</label>
                    <input id="scheduled_at" name="scheduled_at" type="datetime-local" @disabled($terkunci) value="{{ old('scheduled_at', isset($template) ? $template->scheduled_at?->format('Y-m-d\TH:i') : '') }}" min="{{ now()->format('Y-m-d\TH:i') }}" max="{{ now()->addYear()->format('Y-m-d\TH:i') }}" class="field mt-1.5 @error('scheduled_at') border-lost @enderror">
                    <p class="mt-1 text-xs text-slate-500">{{ $terkunci ? 'Promo ini sudah diantrekan, jadwal tidak bisa diubah.' : 'Maksimal 1 tahun ke depan. Kosongkan jika tidak dikirim otomatis.' }}</p>
                    @error('scheduled_at') <p class="err">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <button class="btn-primary">{{ isset($template) ? 'Simpan Perubahan' : 'Simpan Template' }}</button>
    </div>

    <section class="overflow-hidden rounded-[28px] border-2 border-ink bg-ink p-2 shadow-hard lg:sticky lg:top-6">
        <div class="overflow-hidden rounded-[20px] bg-lime-tint">
            <p class="border-b-2 border-ink bg-white px-4 py-2.5 text-xs font-bold">Pratinjau pesan WhatsApp</p>
            <div class="max-h-[520px] overflow-y-auto p-3">
                <div class="rounded-2xl rounded-tl-none border-2 border-ink bg-white p-2">
                    <template x-if="poster"><img :src="poster" alt="Pratinjau poster" class="w-full rounded-xl"></template>
                    <template x-if="! poster"><div class="flex aspect-video items-center justify-center rounded-xl border-2 border-dashed border-ink text-xs text-slate-500">Poster belum dipilih</div></template>
                    <p class="whitespace-pre-line break-words px-1.5 py-2 text-sm" x-text="teks.replaceAll('{nama}', 'Budi') + '\n\n(tautan poster)'"></p>
                </div>
            </div>
        </div>
    </section>
</form>
@endsection