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
<p class="eyebrow">Marketing</p>
<h1 class="page-title mt-1">Pengaturan RFM.</h1>
<p class="page-sub max-w-xl">Atur ambang batas skor dan periode evaluasi. Nilai yang tidak memenuhi skor 2 otomatis mendapat skor 1.</p>

<div class="mt-5 max-w-3xl rounded-xl border-2 border-ink bg-amber-100 px-4 py-3 text-sm font-semibold">
    Perubahan pengaturan akan menghitung ulang skor dan segmen seluruh pelanggan.
</div>

<form method="POST" action="{{ route('pengaturan-rfm.simpan') }}" class="card mt-5 max-w-3xl space-y-5 p-5 sm:p-6"
      onsubmit="return confirm('Simpan pengaturan dan hitung ulang segmen seluruh pelanggan?')">
    @csrf
    <div>
        <label for="evaluation_months" class="label">Periode evaluasi (bulan terakhir)</label>
        <input id="evaluation_months" name="evaluation_months" type="number" min="1" max="60" value="{{ old('evaluation_months', $pengaturan->evaluation_months) }}" class="field mt-1.5 w-32 @error('evaluation_months') border-lost @enderror">
        @error('evaluation_months') <p class="err">{{ $message }}</p> @enderror
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-3 py-2 text-left">Ambang batas</th>
                    @foreach ([5, 4, 3, 2] as $skor)
                        <th class="px-3 py-2 text-left">Skor {{ $skor }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($baris as $kolom => [$nama, $keterangan])
                    <tr class="border-t border-line">
                        <td class="px-3 py-2"><p class="font-semibold">{{ $nama }}</p><p class="text-xs text-slate-500">{{ $keterangan }}</p></td>
                        @foreach ($pengaturan->$kolom as $i => $nilai)
                            <td class="px-3 py-2">
                                <input name="{{ $kolom }}[]" type="number" min="0" value="{{ old($kolom.'.'.$i, $nilai) }}" aria-label="{{ $nama }} skor {{ 5 - $i }}" class="field w-32 @error($kolom) border-lost @enderror">
                            </td>
                        @endforeach
                    </tr>
                    @if ($errors->has($kolom) || $errors->has($kolom.'.*'))
                        <tr><td colspan="5" class="px-3 pb-2"><p class="err">{{ $errors->first($kolom) ?: $errors->first($kolom.'.*') }}</p></td></tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        <label for="promo_repeat_days" class="label">Peringatan promo berulang (hari)</label>
        <input id="promo_repeat_days" name="promo_repeat_days" type="number" min="1" max="365" value="{{ old('promo_repeat_days', $pengaturan->promo_repeat_days) }}" class="field mt-1.5 w-32 @error('promo_repeat_days') border-lost @enderror">
        <p class="mt-1 text-xs text-slate-500">Admin mendapat peringatan jika pelanggan sudah menerima promo yang sama dalam jumlah hari ini.</p>
        @error('promo_repeat_days') <p class="err">{{ $message }}</p> @enderror
    </div>

    @if ($pengaturan->updatedBy)
        <p class="text-xs text-slate-500">Terakhir diubah {{ $pengaturan->updatedBy->name }}, {{ $pengaturan->updated_at->translatedFormat('d M Y H:i') }}</p>
    @endif
    <button class="btn-primary">Simpan Pengaturan</button>
</form>
@endsection
