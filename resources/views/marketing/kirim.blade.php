@extends('layouts.app')
@section('title', 'Kirim Promo')
@section('heading', 'Kirim Promo')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $panduan = \App\Models\CustomerRfmScore::PANDUAN[request('segmen')] ?? null;
    $terkirim = $antrean->where('sudah_dikirim', true)->count();
@endphp
<div x-data="{ dialog: null }">
    <p class="eyebrow">Marketing</p>
    <h1 class="page-title mt-1">Kirim <span class="mark">promo</span>.</h1>
    <p class="page-sub max-w-xl">Pilih segmen dan template, lalu tekan Kirim pada setiap pelanggan. WhatsApp terbuka di tab baru dengan pesan yang sudah terisi.</p>

    <form method="GET" action="{{ route('kirim-promo.index') }}" class="card mt-6 flex flex-wrap items-end gap-3 p-5">
        <div>
            <label for="segmen" class="label">Segmen sasaran</label>
            <select id="segmen" name="segmen" class="field mt-1.5">
                <option value="">Pilih segmen</option>
                @foreach ($segmen as $kode => $nama)
                    <option value="{{ $kode }}" @selected(request('segmen') == $kode)>{{ $simbol[$kode] }} {{ $nama }}</option>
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
        @if ($templates->isEmpty())
            <p class="text-sm text-slate-500">Belum ada template. <a href="{{ route('template-promo.create') }}" class="font-bold text-violet underline underline-offset-4">Buat template</a> dulu.</p>
        @endif
    </form>

    @if ($panduan)
        <div class="mt-4 flex items-start gap-3 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm">
            <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
            <p><strong>Saran promo untuk {{ $segmen[request('segmen')] }}:</strong> {{ $panduan['saran'] }}</p>
        </div>
    @endif

    @error('kirim')
        <div class="mt-4 flex items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">
            <x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0" /> <p>{{ $message }}</p>
        </div>
    @enderror

    @if ($template)
        <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_320px]">
            <section class="card">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line p-5">
                    <div>
                        <p class="eyebrow">{{ $segmen[request('segmen')] ?? '-' }}</p>
                        <h2 class="font-display text-xl font-extrabold">{{ $template->title }}</h2>
                    </div>
                    <p class="rounded-lg border-2 border-ink bg-lime px-3 py-1.5 text-sm font-bold">Terkirim {{ $terkirim }} dari {{ $antrean->count() }}</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="block w-full text-left text-sm md:table">
                        <thead class="table-head">
                            <tr>
                                <th class="px-5 py-3 font-medium">Pelanggan</th>
                                <th class="px-5 py-3 font-medium">Nomor HP</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="block md:table-row-group">
                            @forelse ($antrean as $baris)
                                @php $idForm = 'kirim-'.$baris->customer_id; @endphp
                                <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                                    <td class="block font-semibold md:table-cell md:px-5 md:py-3">{{ $baris->customer->name }}</td>
                                    <td class="block py-1 font-mono md:table-cell md:px-5 md:py-3">{{ $baris->customer->customerProfile?->phone ?? '-' }}</td>
                                    <td class="block py-1 md:table-cell md:px-5 md:py-3">
                                        <span class="tag {{ $baris->sudah_dikirim ? 'bg-lime' : '' }}">{{ $baris->sudah_dikirim ? 'Sudah Dikirim' : 'Belum Dikirim' }}</span>
                                        @if ($baris->terakhir_dikirim) <p class="mt-1 text-xs text-slate-500">Terakhir {{ $baris->terakhir_dikirim->translatedFormat('d M Y, H:i') }}</p> @endif
                                    </td>
                                    <td class="block py-1 md:table-cell md:px-5 md:py-3 md:text-right">
                                        @if ($baris->nomor_valid)
                                            {{-- WhatsApp dibuka di tab baru, halaman ini dimuat ulang supaya status berubah --}}
                                            <form id="{{ $idForm }}" method="POST" action="{{ route('kirim-promo.kirim') }}" target="_blank" onsubmit="setTimeout(() => location.reload(), 800)">
                                                @csrf
                                                <input type="hidden" name="template_id" value="{{ $template->id }}">
                                                <input type="hidden" name="customer_id" value="{{ $baris->customer_id }}">
                                                @if ($baris->promo_berulang)
                                                    <input type="hidden" name="konfirmasi" value="1">
                                                    <button type="button" @click="dialog = '{{ $idForm }}'" class="btn-outline py-1.5"><x-icon name="paper-airplane" class="size-4" /> Kirim Lagi</button>
                                                @else
                                                    <button class="btn-primary py-1.5"><x-icon name="paper-airplane" class="size-4" /> Kirim</button>
                                                @endif
                                            </form>
                                        @else
                                            <span class="text-xs font-bold text-lost">Nomor HP tidak valid</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr class="block border-t md:table-row"><td colspan="4" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada pelanggan di segmen ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card overflow-hidden lg:sticky lg:top-6">
                <p class="border-b border-line px-5 py-3 text-xs font-bold uppercase tracking-[0.12em]">Pratinjau pesan</p>
                <div class="space-y-3 bg-lime-tint p-5">
                    <img src="{{ route('promo.poster', $template) }}" alt="Poster {{ $template->title }}" class="w-full rounded-lg border-2 border-ink">
                    <p class="whitespace-pre-line break-words rounded-xl border-2 border-ink bg-white p-4 text-sm">{{ $template->pesanUntuk('[nama pelanggan]') }}</p>
                </div>
            </section>
        </div>

        @foreach ($antrean->where('promo_berulang', true) as $baris)
            <x-dialog name="kirim-{{ $baris->customer_id }}" title="Promo sudah pernah dikirim" eyebrow="Peringatan" size="max-w-md">
                <div class="px-5 py-5 sm:px-6">
                    <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                        <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
                        <p><strong>{{ $baris->customer->name }}</strong> sudah menerima promo ini pada {{ $baris->terakhir_dikirim->translatedFormat('d M Y, H:i') }}. Tetap kirim lagi?</p>
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                    <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                    <button type="submit" form="kirim-{{ $baris->customer_id }}" @click="dialog = null" class="btn-dark">Ya, kirim lagi</button>
                </div>
            </x-dialog>
        @endforeach
    @endif
</div>
@endsection
