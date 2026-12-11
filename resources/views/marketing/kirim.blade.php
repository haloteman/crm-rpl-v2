@extends('layouts.app')
@section('title', 'Kirim Promo')
@section('heading', 'Kirim Promo')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $terkirim = $antrean->where('sudah_dikirim', true)->count();
@endphp
<p class="eyebrow">Marketing</p>
<h1 class="page-title mt-1">Kirim promo.</h1>
<p class="page-sub max-w-xl">Pilih segmen dan template, lalu tekan Kirim pada setiap pelanggan. WhatsApp terbuka dengan pesan yang sudah terisi.</p>

<form method="GET" action="{{ route('kirim-promo.index') }}" class="card mt-6 flex flex-wrap items-end gap-3 p-5">
    <div>
        <label for="segmen" class="label">Segmen sasaran</label>
        <select id="segmen" name="segmen" class="field mt-1.5">
            <option value="">Pilih segmen</option>
            @foreach ($segmen as $kode => $nama)
                <option value="{{ $kode }}" @selected(request('segmen') == $kode)>{{ $nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="template" class="label">Template promo</label>
        <select id="template" name="template" class="field mt-1.5">
            <option value="">Pilih template</option>
            @foreach ($templates as $pilihan)
                <option value="{{ $pilihan->id }}" @selected(request('template') == $pilihan->id)>{{ $pilihan->title }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn-dark">Tampilkan Sasaran</button>
</form>

@if (isset(\App\Models\CustomerRfmScore::PANDUAN[request('segmen')]))
    <div class="mt-4 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm">
        <span class="font-bold">Saran promo untuk {{ $segmen[request('segmen')] }}:</span> {{ \App\Models\CustomerRfmScore::PANDUAN[request('segmen')]['saran'] }}
    </div>
@endif

@error('kirim') <p class="err mt-4">{{ $message }}</p> @enderror

@if ($template)
    <div class="card mt-5 grid gap-4 p-5 sm:grid-cols-[160px_1fr]">
        <img src="{{ route('promo.poster', $template) }}" alt="Poster {{ $template->title }}" class="w-full rounded-lg border-2 border-ink">
        <div>
            <p class="label">Pratinjau pesan</p>
            <p class="mt-1.5 whitespace-pre-line rounded-xl border-2 border-ink bg-lime-tint p-4 text-sm">{{ $template->pesanUntuk('[nama pelanggan]') }}</p>
        </div>
    </div>

    <div class="card mt-5 overflow-x-auto">
        <div class="flex flex-wrap items-center justify-between gap-2 px-5 pt-5">
            <p class="font-bold">{{ $template->title }} untuk {{ $segmen[request('segmen')] ?? '-' }}</p>
            <p class="text-sm">Terkirim <span class="font-bold">{{ $terkirim }}</span> dari {{ $antrean->count() }} pelanggan</p>
        </div>
        <table class="mt-4 w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="px-5 py-3 text-left">Pelanggan</th>
                    <th class="px-5 py-3 text-left">Nomor HP</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($antrean as $baris)
                    <tr class="border-t border-line">
                        <td class="px-5 py-3 font-semibold">{{ $baris->customer->name }}</td>
                        <td class="px-5 py-3">{{ $baris->customer->customerProfile?->phone ?? '-' }}</td>
                        <td class="px-5 py-3">
                            <span class="tag {{ $baris->sudah_dikirim ? 'bg-lime' : '' }}">{{ $baris->sudah_dikirim ? 'Sudah Dikirim' : 'Belum Dikirim' }}</span>
                            @if ($baris->terakhir_dikirim) <p class="mt-1 text-xs text-slate-500">Terakhir {{ $baris->terakhir_dikirim->translatedFormat('d M Y H:i') }}</p> @endif
                        </td>
                        <td class="px-5 py-3 text-right">
                            @if ($baris->nomor_valid)
                                {{-- WhatsApp dibuka di tab baru, halaman ini dimuat ulang supaya status berubah --}}
                                <form method="POST" action="{{ route('kirim-promo.kirim') }}" target="_blank"
                                      onsubmit="@if ($baris->promo_berulang) if (! confirm(@js($baris->customer->name.' sudah menerima promo ini pada '.$baris->terakhir_dikirim->translatedFormat('d M Y').'. Tetap kirim lagi?'))) return false; @endif setTimeout(() => location.reload(), 800)">
                                    @csrf
                                    @if ($baris->promo_berulang) <input type="hidden" name="konfirmasi" value="1"> @endif
                                    <input type="hidden" name="template_id" value="{{ $template->id }}">
                                    <input type="hidden" name="customer_id" value="{{ $baris->customer_id }}">
                                    <button class="btn-primary py-1.5">Kirim</button>
                                </form>
                            @else
                                <span class="text-xs font-semibold text-lost">Nomor HP tidak valid</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada pelanggan di segmen ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
