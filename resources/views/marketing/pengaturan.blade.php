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
    <p class="eyebrow">Marketing</p>
    <h1 class="page-title mt-1">Pengaturan RFM.</h1>
    <p class="page-sub max-w-xl">Atur ambang batas skor dan periode evaluasi sesuai karakter usaha.</p>

    <x-tab-marketing class="mt-5" />

    @if ($errors->any())
        <div class="mt-4 flex max-w-5xl items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">
            <x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0" />
            <ul>@foreach (collect($errors->all())->unique() as $pesan) <li>{{ $pesan }}</li> @endforeach</ul>
        </div>
    @endif

    <form id="form-rfm" method="POST" action="{{ route('pengaturan-rfm.simpan') }}" class="mt-5 max-w-5xl space-y-5">
        @csrf
        {{-- tiga kriteria sejajar, baris skornya sama tinggi --}}
        <div class="grid gap-5 lg:grid-cols-3">
            @foreach ($baris as $kolom => [$nama, $keterangan, $awalan, $satuan])
                <section class="card overflow-hidden">
                    <header class="border-b-2 border-ink bg-paper px-5 py-4 lg:min-h-28">
                        <h2 class="font-display text-lg font-extrabold">{{ $nama }}</h2>
                        <p class="text-xs text-slate-500">{{ $keterangan }}</p>
                    </header>
                    <div class="space-y-3 p-5">
                        <p class="text-xs font-bold">{{ ['recency_limits' => 'Paling lama (hari)', 'frequency_limits' => 'Minimal (pesanan)', 'monetary_limits' => 'Lebih dari (Rp)'][$kolom] }}</p>
                        @foreach ($pengaturan->$kolom as $i => $nilai)
                            <label class="flex items-center gap-3">
                                <span class="w-16 shrink-0 rounded-lg border-2 border-ink bg-lime py-1 text-center text-xs font-bold">Skor {{ 5 - $i }}</span>
                                <input name="{{ $kolom }}[]" type="number" min="0" value="{{ old($kolom.'.'.$i, $nilai) }}" aria-label="{{ $nama }} skor {{ 5 - $i }}"
                                       class="field min-w-0 flex-1 py-1.5 text-right font-mono @if ($errors->has($kolom) || $errors->has($kolom.'.*')) border-lost @endif">
                            </label>
                        @endforeach
                        <div class="flex items-center gap-3 text-xs text-slate-500">
                            <span class="w-16 shrink-0 rounded-lg border-2 border-dashed border-ink/50 py-1 text-center font-bold">Skor 1</span>
                            <span>Otomatis, di luar batas skor 2</span>
                        </div>
                    </div>
                </section>
            @endforeach
        </div>

        <section class="card p-5">
            <h2 class="font-display text-lg font-extrabold">Periode &amp; promo</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                @foreach ([['evaluation_months', 'Periode evaluasi', 'bulan terakhir', 60, 'Rentang data yang dihitung.'], ['promo_repeat_days', 'Peringatan promo berulang', 'hari', 365, 'Admin diperingatkan bila promo yang sama sudah diterima dalam rentang ini.']] as [$f, $label, $unit, $max, $info])
                    <div>
                        <label for="{{ $f }}" class="label">{{ $label }}</label>
                        <div class="mt-1.5 flex items-center gap-2">
                            <input id="{{ $f }}" name="{{ $f }}" type="number" min="1" max="{{ $max }}" value="{{ old($f, $pengaturan->$f) }}" class="field w-28 text-right font-mono @error($f) border-lost @enderror">
                            <span class="text-sm">{{ $unit }}</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $info }}</p>
                        @error($f) <p class="err">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </section>

        <div class="card flex flex-col gap-4 bg-warn-tint p-5 text-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p>Menyimpan akan <strong>menghitung ulang skor dan segmen seluruh pelanggan</strong>.</p>
                @if ($pengaturan->updatedBy)
                    <p class="mt-1 text-xs text-slate-500">Terakhir diubah {{ $pengaturan->updatedBy->name }}, {{ $pengaturan->updated_at->translatedFormat('d M Y, H:i') }}</p>
                @endif
            </div>
            <button type="button" @click="dialog = 'simpan'" class="btn-dark shrink-0">Simpan Pengaturan</button>
        </div>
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