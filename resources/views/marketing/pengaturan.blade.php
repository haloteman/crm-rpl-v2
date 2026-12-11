@extends('layouts.app')
@section('title', 'Pengaturan RFM')
@section('heading', 'Pengaturan RFM')

@section('content')
@php
    $baris = [
        'recency_limits' => ['Recency', 'Maks. hari sejak pesanan terakhir'],
        'frequency_limits' => ['Frequency', 'Min. jumlah pesanan'],
        'monetary_limits' => ['Monetary', 'Nilai belanja lebih dari (Rp)'],
    ];
@endphp
<div x-data="{ dialog: null }">
    <p class="eyebrow">Marketing</p>
    <h1 class="page-title mt-1">Pengaturan <span class="mark">RFM</span>.</h1>
    <p class="page-sub max-w-xl">Atur ambang batas skor dan periode evaluasi sesuai karakter usaha. Nilai yang tidak memenuhi skor 2 otomatis mendapat skor 1.</p>

    <div class="mt-5 flex max-w-6xl items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
        <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
        <p>Perubahan pengaturan akan <strong>menghitung ulang skor dan segmen seluruh pelanggan</strong>.</p>
    </div>

    <form id="form-rfm" method="POST" action="{{ route('pengaturan-rfm.simpan') }}" class="mt-5 grid max-w-6xl items-start gap-5 xl:grid-cols-[1fr_280px]">
        @csrf
        <section class="card">
            <div class="border-b border-line p-5">
                <h2 class="font-display text-xl font-extrabold">Ambang batas skor</h2>
                <p class="text-sm text-slate-600">Recency makin kecil makin bagus. Frequency dan Monetary makin besar makin bagus.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-sm">
                    <thead class="table-head">
                        <tr>
                            <th class="px-5 py-3 font-medium">Komponen</th>
                            @foreach ([5, 4, 3, 2] as $skor)
                                <th class="px-3 py-3 font-medium">Skor {{ $skor }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($baris as $kolom => [$nama, $keterangan])
                            <tr class="border-t">
                                <td class="w-48 px-5 py-3"><p class="font-bold">{{ $nama }}</p><p class="text-xs text-slate-500">{{ $keterangan }}</p></td>
                                @foreach ($pengaturan->$kolom as $i => $nilai)
                                    <td class="px-3 py-3">
                                        <input name="{{ $kolom }}[]" type="number" min="0" value="{{ old($kolom.'.'.$i, $nilai) }}" aria-label="{{ $nama }} skor {{ 5 - $i }}" class="field w-full min-w-[110px] font-mono @if ($errors->has($kolom) || $errors->has($kolom.'.*')) border-lost @endif">
                                    </td>
                                @endforeach
                            </tr>
                            @if ($errors->has($kolom) || $errors->has($kolom.'.*'))
                                <tr><td colspan="5" class="px-5 pb-3"><p class="err">{{ $errors->first($kolom) ?: $errors->first($kolom.'.*') }}</p></td></tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="space-y-5">
            <section class="card space-y-4 p-5">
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
            </section>
            <button type="button" @click="dialog = 'simpan'" class="btn-dark xl:w-full">Simpan Pengaturan</button>
            @if ($pengaturan->updatedBy)
                <p class="text-xs text-slate-500">Terakhir diubah {{ $pengaturan->updatedBy->name }}, {{ $pengaturan->updated_at->translatedFormat('d M Y, H:i') }}</p>
            @endif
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
