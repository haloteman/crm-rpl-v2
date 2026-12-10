@extends('layouts.app')
@section('title', $order->order_code)
@section('heading', 'Pesanan Saya')

@section('content')
@php
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $kode = $order->status->code;
    $tutup = in_array($kode, ['dibatalkan', 'ditolak']);
    $project = $order->project;
    $urutan = $labelStatus->keys()->reject(fn ($k) => in_array($k, ['dibatalkan', 'ditolak']))->values();
    $posisi = $urutan->search($kode);
    $dibayar = $order->totalDibayar();
    $pembayaranValid = $order->payments->where('status', \App\Models\PaymentTransaction::VALID)->sortBy('paid_at');
    $metode = ['transfer' => 'Transfer bank', 'qris' => 'QRIS'];
@endphp
<a href="{{ route('pesanan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink">
    <x-icon name="arrow-left" class="size-3.5" /> Kembali ke pesanan saya
</a>

<p class="eyebrow mt-3">Detail Pesanan</p>
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="page-title mt-1">{{ $order->title }}</h1>
        <p class="page-sub flex flex-wrap items-center gap-2">
            <span class="tag font-mono">{{ $order->order_code }}</span>
            <x-status :code="$kode" :label="$labelStatus[$kode] ?? $order->status->label" />
            <span>Diajukan {{ $order->created_at->translatedFormat('d M Y') }}</span>
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        @unless ($tutup) <a href="{{ route('pesanan.tracking', $order) }}" class="btn-primary"><x-icon name="monitor" class="size-4" /> Tracking</a> @endunless
        @if ($project?->chat) <a href="{{ route('chat.show', $project->chat) }}" class="btn-outline"><x-icon name="chat" class="size-4" /> Chat</a> @endif
        @if ($order->status->is_final && $order->service->is_active) <a href="{{ route('pesanan.ulang', $order) }}" class="btn-dark"><x-icon name="arrow-path" class="size-4" /> Pesan Lagi</a> @endif
    </div>
</div>

@if ($order->closure)
    <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm">
        <x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0 text-lost" />
        <p><strong>Pesanan {{ $kode === 'ditolak' ? 'tidak dapat kami terima' : 'dibatalkan' }}.</strong> Alasan: {{ $order->closure->reason?->label }}@if ($order->closure->reason_note) — {{ $order->closure->reason_note }}@endif</p>
    </div>
@endif

@unless ($tutup)
<ol class="card mt-5 grid grid-cols-3 gap-3 p-4 text-xs sm:grid-cols-6">
    @foreach ($urutan as $i => $k)
        <li>
            <div class="h-2.5 rounded-full border-2 border-ink {{ $posisi !== false && $i < $posisi ? 'bg-lime' : ($posisi === $i ? 'bg-sun' : 'bg-white') }}"></div>
            <div class="mt-2 {{ $posisi === $i ? 'font-bold' : 'text-slate-600' }}">{{ $labelStatus[$k] }}</div>
        </li>
    @endforeach
</ol>
@endunless

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_360px]">
    <div class="space-y-5">
        <section class="card p-5">
            <h2 class="font-display text-xl font-extrabold">Kebutuhan</h2>
            <div class="mt-3 flex items-center gap-3">
                <x-ikon-layanan :layanan="$order->service" class="size-11!" />
                <div><div class="font-bold">{{ $order->service->name }}</div><div class="text-xs text-slate-500">Tenggat diharapkan {{ $order->expected_deadline->translatedFormat('d M Y') }}</div></div>
            </div>
            <p class="mt-3 whitespace-pre-line text-sm">{{ $order->description }}</p>
            <dl class="mt-3 grid grid-cols-[130px_1fr] gap-y-2 text-sm">
                <dt class="text-slate-500">Perkiraan anggaran</dt>
                <dd class="font-semibold">{{ $order->budget_estimate ? $rp($order->budget_estimate).' (perkiraan, bukan harga final)' : '—' }}</dd>
                @foreach ($order->extra_fields ?? [] as $kunci => $nilai)
                    @php $kolom = collect($order->service->extra_field_schema ?? [])->firstWhere('key', $kunci); @endphp
                    <dt class="text-slate-500">{{ $kolom['label'] ?? ucfirst($kunci) }}</dt><dd class="font-semibold">{{ $nilai }}</dd>
                @endforeach
            </dl>
            <h3 class="mt-4 text-xs font-bold">Referensi dari customer</h3>
            <div class="mt-2"><x-referensi :order="$order" /></div>
        </section>

        {{-- tagihan --}}
        @if ($order->pricing)
            <section class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-display text-xl font-extrabold">Tagihan</h2>
                    @unless ($tutup) <x-status-bayar :status="$order->payment_status" /> @endunless
                </div>
                <dl class="mt-3 divide-y divide-line rounded-xl border-2 border-ink text-sm">
                    <div class="flex justify-between px-4 py-2.5"><dt class="text-slate-500">Harga akhir</dt><dd class="font-bold">{{ $rp($order->pricing->final_price) }}</dd></div>
                    <div class="flex justify-between px-4 py-2.5"><dt class="text-slate-500">DP</dt><dd class="font-bold">{{ $rp($order->pricing->dp_amount) }}</dd></div>
                    <div class="flex justify-between px-4 py-2.5"><dt class="text-slate-500">Sudah dibayar</dt><dd class="font-bold">{{ $rp($dibayar) }}</dd></div>
                    <div class="flex justify-between bg-lime-tint px-4 py-2.5"><dt class="font-semibold">Sisa tagihan</dt><dd class="font-display text-lg font-extrabold">{{ $rp(max($order->pricing->final_price - $dibayar, 0)) }}</dd></div>
                </dl>
                @if ($kode === 'menunggu_dp')
                    <p class="mt-3 flex items-start gap-2 text-sm"><x-icon name="info" class="mt-0.5 size-4 shrink-0" /> Proyek dikerjakan setelah DP diterima. Hubungi Owner lewat WhatsApp untuk informasi pembayaran.</p>
                @endif

                @if ($pembayaranValid->isNotEmpty())
                    <h3 class="mt-5 text-sm font-bold">Riwayat pembayaran</h3>
                    <ul class="mt-2 space-y-2">
                        @foreach ($pembayaranValid as $bayar)
                            <li class="flex items-center justify-between gap-3 rounded-xl border-2 border-line px-3 py-2 text-sm">
                                <span><span class="badge {{ $bayar->payment_type === 'dp' ? 'badge-tint' : 'badge-green' }}">{{ $bayar->payment_type === 'dp' ? 'DP' : 'Pelunasan' }}</span> <span class="ml-1 text-xs text-slate-500">{{ $bayar->paid_at->translatedFormat('d M Y') }} · {{ $metode[$bayar->method] ?? $bayar->method }}</span></span>
                                <span class="font-bold">{{ $rp($bayar->amount) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif

        {{-- rating --}}
        @if ($project && $kode === 'selesai')
            <section id="rating" class="card p-5 {{ $project->rating ? '' : 'bg-lime-tint' }}">
                <h2 class="font-display text-xl font-extrabold">Rating dan ulasan</h2>
                @if ($project->rating)
                    <div class="mt-3 flex gap-1">@for ($i = 1; $i <= 5; $i++) <x-icon name="star" class="size-6 {{ $i <= $project->rating->rating ? 'fill-sun text-ink' : 'text-slate-300' }}" /> @endfor</div>
                    @if ($project->rating->review) <p class="mt-3 whitespace-pre-line rounded-xl border-2 border-ink bg-white px-4 py-3 text-sm">{{ $project->rating->review }}</p> @endif
                    <p class="mt-3 text-xs text-slate-600">Terima kasih, penilaian Anda sudah tersimpan.</p>
                @else
                    <p class="mt-1 text-sm">Proyek Anda sudah selesai. Bagaimana pelayanan kami?</p>
                    <form method="POST" action="{{ route('pesanan.rating', $order) }}" class="mt-4">
                        @csrf
                        <fieldset>
                            <legend class="label">Rating bintang</legend>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="chip cursor-pointer bg-white has-[input:checked]:bg-sun">
                                        <input type="radio" name="rating" value="{{ $i }}" class="sr-only" @checked((string) old('rating') === (string) $i)> {{ $i }} <x-icon name="star" class="size-4 fill-sun" />
                                    </label>
                                @endfor
                            </div>
                            @error('rating') <p class="err">{{ $message }}</p> @enderror
                        </fieldset>
                        <label for="review" class="label mt-4">Ulasan <span class="tag ml-1">Opsional</span></label>
                        <textarea id="review" name="review" rows="3" maxlength="1000" class="field mt-1.5 @error('review') border-lost @enderror">{{ old('review') }}</textarea>
                        @error('review') <p class="err">{{ $message }}</p> @enderror
                        <button type="submit" class="btn-dark mt-4">Kirim penilaian</button>
                    </form>
                @endif
            </section>
        @endif
    </div>

    <div class="space-y-5">
        @unless ($order->status->is_final)
            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Konsultasi</h2>
                <p class="mt-1 text-sm text-slate-600">Bahas kebutuhan dan harga dengan Owner lewat WhatsApp.</p>
                <a href="{{ \App\Services\WaLinkBuilder::buildOwnerConsultation($order) }}" target="_blank" rel="noopener" class="btn-primary mt-4 w-full">Lanjut Konsultasi via WhatsApp</a>
            </section>
        @endunless

        @if ($order->consultation?->revision_terms)
            <section class="card bg-warn-tint p-5">
                <h2 class="flex items-center gap-2 font-display text-lg font-extrabold"><x-icon name="lock" class="size-5" /> Ketentuan revisi</h2>
                <p class="mt-2 whitespace-pre-line text-sm">{{ $order->consultation->revision_terms }}</p>
            </section>
        @endif

        @include('pesanan.riwayat')
    </div>
</div>
@endsection