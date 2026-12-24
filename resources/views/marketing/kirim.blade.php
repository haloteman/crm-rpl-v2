@extends('layouts.app')
@section('title', 'Kirim Promo')
@section('heading', 'Kirim Promo')

@section('content')
@php
    $segmen = \App\Models\CustomerRfmScore::SEGMEN;
    $simbol = \App\Models\CustomerRfmScore::SIMBOL;
    $pilih = isset($segmen[request('segmen')]) ? request('segmen') : null;
    $panduan = $pilih ? \App\Models\CustomerRfmScore::PANDUAN[$pilih] : null;
    $terkirim = $antrean->where('sudah_dikirim', true)->count();
    $langkah = 'flex size-8 shrink-0 items-center justify-center rounded-full border-2 border-ink font-display text-base font-extrabold';
@endphp
<div x-data="{ dialog: null }">
    <x-tab-marketing />
    <p class="eyebrow mt-5">Marketing</p>
    <h1 class="page-title mt-1">Kirim <span class="mark">promo</span>.</h1>
    <p class="page-sub max-w-2xl">Untuk kirim manual satu per satu. Kirim massal berjalan otomatis sesuai jadwal di Template Promo. WhatsApp terbuka di tab baru dengan pesan yang sudah terisi.</p>

    @error('kirim')
        <div class="mt-4 flex items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">
            <x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0" /> <p>{{ $message }}</p>
        </div>
    @enderror

    {{-- langkah 1 --}}
    <section class="card mt-5 p-5">
        <h2 class="flex items-center gap-3 font-display text-lg font-extrabold"><span class="{{ $langkah }} bg-lime">1</span> Pilih segmen</h2>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($segmen as $kode => $nama)
                <a href="{{ route('kirim-promo.index', ['segmen' => $kode]) }}" @if ($pilih === $kode) aria-current="true" @endif
                   class="chip {{ $pilih === $kode ? 'chip-active' : '' }}">{{ $simbol[$kode] }} {{ $nama }} <span class="rounded-full bg-canvas px-1.5 text-[11px] text-ink">{{ $jumlahPerSegmen[$kode] ?? 0 }}</span></a>
            @endforeach
        </div>
        @if ($panduan)
            <p class="mt-3 rounded-xl bg-lime-tint px-4 py-2.5 text-sm"><strong>Saran promo:</strong> {{ $panduan['saran'] }}</p>
        @endif
    </section>

    {{-- langkah 2 --}}
    <section class="card mt-4 p-5 {{ $pilih ? '' : 'opacity-60' }}">
        <h2 class="flex items-center gap-3 font-display text-lg font-extrabold"><span class="{{ $langkah }} {{ $pilih ? 'bg-lime' : 'bg-white' }}">2</span> Pilih template</h2>
        @if (! $pilih)
            <p class="mt-2 text-sm text-slate-500">Pilih segmen dulu.</p>
        @elseif ($templates->isEmpty())
            <p class="mt-2 text-sm text-slate-500">Belum ada template untuk segmen {{ $segmen[$pilih] }}. <a href="{{ route('template-promo.create') }}" class="font-bold text-violet underline underline-offset-4">Buat template</a> dulu.</p>
        @else
            <div class="mt-3 flex gap-3 overflow-x-auto pb-2">
                @foreach ($templates as $pilihan)
                    <a href="{{ route('kirim-promo.index', ['segmen' => $pilih, 'template' => $pilihan->id]) }}" @if ($template->id == $pilihan->id) aria-current="true" @endif
                       class="flex w-64 shrink-0 items-center gap-3 rounded-xl border-2 border-ink p-2.5 {{ $template->id == $pilihan->id ? 'bg-lime shadow-hard-sm' : 'bg-white hover:bg-lime-tint' }}">
                        <img src="{{ route('promo.poster', $pilihan) }}" alt="" class="h-12 w-16 shrink-0 rounded-lg border-2 border-ink object-cover">
                        <span class="line-clamp-2 text-sm font-bold">{{ $pilihan->title }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- langkah 3 --}}
    @if ($template && $pilih)
        <div class="mt-4 grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_300px]">
            <section class="card overflow-hidden">
                <div class="border-b border-line p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="flex items-center gap-3 font-display text-lg font-extrabold"><span class="{{ $langkah }} bg-lime">3</span> Kirim ke pelanggan</h2>
                        <p class="text-sm font-bold">Terkirim {{ $terkirim }} dari {{ $antrean->count() }}</p>
                    </div>
                    <div class="mt-3 h-3 overflow-hidden rounded-full border-2 border-ink bg-white"><div class="h-full bg-violet" style="width: {{ $antrean->count() ? $terkirim / $antrean->count() * 100 : 0 }}%"></div></div>
                </div>
                <div class="max-h-[520px] divide-y divide-line overflow-y-auto">
                    @forelse ($antrean as $baris)
                        @php $idForm = 'kirim-'.$baris->customer_id; @endphp
                        <div class="flex flex-wrap items-center gap-3 px-5 py-3">
                            <x-avatar :nama="$baris->customer->name" :warna="$baris->sudah_dikirim ? 'bg-lime' : 'bg-white'" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold">{{ $baris->customer->name }}</p>
                                <p class="text-xs text-slate-500"><span class="font-mono">{{ $baris->customer->customerProfile?->phone ?? '-' }}</span> · {{ $baris->sudah_dikirim ? 'Sudah Dikirim' : 'Belum Dikirim' }}@if ($baris->terakhir_dikirim) · {{ $baris->terakhir_dikirim->translatedFormat('d M, H:i') }} @endif</p>
                            </div>
                            @if ($baris->nomor_valid)
                                {{-- WhatsApp dibuka di tab baru, halaman ini dimuat ulang supaya status berubah --}}
                                <form id="{{ $idForm }}" method="POST" action="{{ route('kirim-promo.kirim') }}" target="_blank" onsubmit="setTimeout(() => location.reload(), 800)">
                                    @csrf
                                    <input type="hidden" name="template_id" value="{{ $template->id }}">
                                    <input type="hidden" name="customer_id" value="{{ $baris->customer_id }}">
                                    @if ($baris->promo_berulang)
                                        <input type="hidden" name="konfirmasi" value="1">
                                        <button type="button" @click="dialog = '{{ $idForm }}'" class="btn-outline py-1.5 text-xs"><x-icon name="paper-airplane" class="size-4" /> Kirim Lagi</button>
                                    @else
                                        <button class="btn-primary py-1.5 text-xs"><x-icon name="paper-airplane" class="size-4" /> Kirim</button>
                                    @endif
                                </form>
                            @else
                                <span class="text-xs font-bold text-lost">Nomor HP tidak valid</span>
                            @endif
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada pelanggan di segmen ini.</p>
                    @endforelse
                </div>
            </section>

            {{-- pratinjau seperti layar ponsel --}}
            <section class="overflow-hidden rounded-[28px] border-2 border-ink bg-ink p-2 shadow-hard lg:sticky lg:top-6">
                <div class="overflow-hidden rounded-[20px] bg-lime-tint">
                    <p class="border-b-2 border-ink bg-white px-4 py-2.5 text-xs font-bold">Pratinjau pesan</p>
                    <div class="max-h-[460px] overflow-y-auto p-3">
                        <div class="rounded-2xl rounded-tl-none border-2 border-ink bg-white p-2">
                            <img src="{{ route('promo.poster', $template) }}" alt="Poster {{ $template->title }}" class="w-full rounded-xl">
                            <p class="whitespace-pre-line break-words px-1.5 py-2 text-sm">{{ $template->pesanUntuk('[nama pelanggan]') }}</p>
                        </div>
                    </div>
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