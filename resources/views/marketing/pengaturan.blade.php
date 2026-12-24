@extends('layouts.app')
@section('title', 'Pengaturan RFM')
@section('heading', 'Pengaturan RFM')

@section('content')
@php
    // kolom => [nama, penjelasan, tanda di depan isian, satuan]
    $baris = [
        'recency_limits' => ['Recency', 'Jarak dari pesanan terakhir. Makin kecil makin bagus.', 'paling lama', 'hari'],
        'frequency_limits' => ['Frequency', 'Jumlah pesanan. Makin banyak makin bagus.', 'minimal', 'pesanan'],
        'monetary_limits' => ['Monetary', 'Total belanja. Makin besar makin bagus.', 'lebih dari Rp', ''],
    ];
@endphp
<div x-data="{ dialog: null }">
    <x-tab-marketing />
    <p class="eyebrow mt-5">Marketing</p>
    <h1 class="page-title mt-1">Pengaturan <span class="mark">RFM</span>.</h1>
    <p class="page-sub max-w-xl">Atur ambang batas skor dan periode evaluasi sesuai karakter usaha.</p>

    @if ($errors->any())
        <div class="mt-4 flex max-w-5xl items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">
            <x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0" />
            <ul>@foreach (collect($errors->all())->unique() as $pesan) <li>{{ $pesan }}</li> @endforeach</ul>
        </div>
    @endif

    <form id="form-rfm" method="POST" action="{{ route('pengaturan-rfm.simpan') }}" class="mt-5 grid max-w-5xl items-start gap-5 lg:grid-cols-[minmax(0,1fr)_270px]"
          x-data="{ bagian: 'recency_limits', ke(id) { this.bagian = id; const kotak = this.$refs.kotak; kotak.scrollTo({ top: kotak.querySelector('#bagian-' + id).offsetTop, behavior: 'smooth' }); },
                    pantau() { const kotak = this.$refs.kotak; const lewat = [...kotak.querySelectorAll('[data-bagian]')].filter(e => e.offsetTop <= kotak.scrollTop + 40); if (lewat.length) this.bagian = lewat.at(-1).dataset.bagian; } }">
        @csrf
        {{-- satu kotak setinggi layar, isinya digulir --}}
        <section class="card flex h-[520px] max-h-[75vh] min-h-[360px] flex-col overflow-hidden">
            <div class="flex gap-1.5 overflow-x-auto border-b-2 border-ink bg-paper px-4 py-3">
                @foreach (array_merge(array_map(fn ($b) => $b[0], $baris), ['lainnya' => 'Periode & promo']) as $id => $nama)
                    <button type="button" @click="ke('{{ $id }}')" class="chip" :class="bagian === '{{ $id }}' && 'chip-active'">{{ $nama }}</button>
                @endforeach
            </div>

            <div x-ref="kotak" @scroll.debounce.50ms="pantau()" class="relative flex-1 overflow-y-auto">
                @foreach ($baris as $kolom => [$nama, $keterangan, $awalan, $satuan])
                    <div id="bagian-{{ $kolom }}" data-bagian="{{ $kolom }}">
                        <div class="sticky top-0 border-b border-line bg-white px-5 py-3">
                            <h2 class="font-display text-lg font-extrabold">{{ $nama }}</h2>
                            <p class="text-xs text-slate-500">{{ $keterangan }}</p>
                        </div>
                        <div class="divide-y divide-line border-b-2 border-ink">
                            @foreach ($pengaturan->$kolom as $i => $nilai)
                                <label class="flex items-center gap-3 px-5 py-2">
                                    <span class="w-16 shrink-0 rounded-lg border-2 border-ink bg-lime py-0.5 text-center text-xs font-bold">Skor {{ 5 - $i }}</span>
                                    <span class="w-24 shrink-0 text-right text-xs text-slate-500">{{ $awalan }}</span>
                                    <input name="{{ $kolom }}[]" type="number" min="0" value="{{ old($kolom.'.'.$i, $nilai) }}" aria-label="{{ $nama }} skor {{ 5 - $i }}"
                                           class="field w-32 min-w-0 py-1.5 font-mono @if ($errors->has($kolom) || $errors->has($kolom.'.*')) border-lost @endif">
                                    <span class="text-xs text-slate-500">{{ $satuan }}</span>
                                </label>
                            @endforeach
                            <p class="px-5 py-2 text-xs text-slate-500"><span class="mr-3 inline-block w-16 rounded-lg border-2 border-dashed border-ink/50 py-0.5 text-center font-bold">Skor 1</span> otomatis bila tidak memenuhi skor 2.</p>
                        </div>
                    </div>
                @endforeach

                <div id="bagian-lainnya" data-bagian="lainnya" class="min-h-full">
                    <div class="sticky top-0 border-b border-line bg-white px-5 py-3">
                        <h2 class="font-display text-lg font-extrabold">Periode &amp; promo</h2>
                        <p class="text-xs text-slate-500">Rentang data yang dihitung dan pengingat promo berulang.</p>
                    </div>
                    <div class="space-y-4 p-5">
                        <div>
                            <label for="evaluation_months" class="label">Periode evaluasi</label>
                            <div class="mt-1.5 flex items-center gap-2">
                                <input id="evaluation_months" name="evaluation_months" type="number" min="1" max="60" value="{{ old('evaluation_months', $pengaturan->evaluation_months) }}" class="field w-24 font-mono @error('evaluation_months') border-lost @enderror">
                                <span class="text-sm">bulan terakhir</span>
                            </div>
                            @error('evaluation_months') <p class="err">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="promo_repeat_days" class="label">Peringatan promo berulang</label>
                            <div class="mt-1.5 flex items-center gap-2">
                                <input id="promo_repeat_days" name="promo_repeat_days" type="number" min="1" max="365" value="{{ old('promo_repeat_days', $pengaturan->promo_repeat_days) }}" class="field w-24 font-mono @error('promo_repeat_days') border-lost @enderror">
                                <span class="text-sm">hari</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">Admin mendapat peringatan jika pelanggan sudah menerima promo yang sama dalam jumlah hari ini.</p>
                            @error('promo_repeat_days') <p class="err">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <aside class="space-y-4">
            <div class="card bg-warn-tint p-5 text-sm">
                <x-icon name="exclamation-triangle" class="size-6" />
                <p class="mt-2">Menyimpan akan <strong>menghitung ulang skor dan segmen seluruh pelanggan</strong>.</p>
                <button type="button" @click="dialog = 'simpan'" class="btn-dark mt-4 w-full">Simpan Pengaturan</button>
            </div>
            @if ($pengaturan->updatedBy)
                <p class="text-xs text-slate-500">Terakhir diubah {{ $pengaturan->updatedBy->name }}, {{ $pengaturan->updated_at->translatedFormat('d M Y, H:i') }}</p>
            @endif
        </aside>
    </form>

    <x-dialog name="simpan" title="Simpan pengaturan?" eyebrow="Pengaturan RFM" size="max-w-md">
        <div class="px-5 py-5 sm:px-6">
            <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
                <p>Skor dan segmen <strong>seluruh pelanggan</strong> akan dihitung ulang dengan pengaturan baru.</p>
            </div>
        </div>
        <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
            <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
            <button type="submit" form="form-rfm" class="btn-dark">Ya, simpan</button>
        </div>
    </x-dialog>
</div>
@endsection