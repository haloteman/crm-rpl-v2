@extends('layouts.app')
@section('title', 'Tracking '.$order->order_code)
@section('heading', 'Tracking Proyek')

@section('content')
@php
    $project = $order->project;
    $kodeUrut = $labelStatus->keys()->reject(fn ($k) => in_array($k, ['dibatalkan', 'ditolak']))->values();
    $posisi = $kodeUrut->search($order->status->code);
    $ikon = [
        'dp_received' => ['pembayaran', 'bg-lime'],
        'assigned' => ['customer', 'bg-violet text-white'],
        'progress' => ['arrow-up-tray', 'bg-white'],
        'revision' => ['arrow-path', 'bg-pink-200'],
        'completed' => ['check-circle', 'bg-lime'],
        'deadline' => ['calendar', 'bg-sun'],
    ];
@endphp
<a href="{{ route('pesanan.show', $order) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink">
    <x-icon name="arrow-left" class="size-3.5" /> Kembali ke detail pesanan
</a>

<p class="eyebrow mt-3">Tracking Proyek</p>
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="page-title mt-1">{{ $order->title }}</h1>
        <p class="page-sub">
            <span class="font-mono">{{ $order->order_code }}</span> · {{ $order->service->name }} ·
            <x-status :code="$order->status->code" :label="$labelStatus[$order->status->code] ?? $order->status->label" />
        </p>
    </div>
    @if ($project?->chat)
        <a href="{{ route('chat.show', $project->chat) }}" class="btn-primary self-start sm:self-auto"><x-icon name="chat" class="size-4" /> Buka Chat</a>
    @endif
</div>

{{-- tahapan status --}}
<ol class="card mt-5 grid grid-cols-3 gap-3 p-4 text-xs sm:grid-cols-6">
    @foreach ($kodeUrut as $i => $kode)
        <li>
            <div class="h-2.5 rounded-full border-2 border-ink {{ $posisi !== false && $i < $posisi ? 'bg-lime' : ($posisi === $i ? 'bg-sun' : 'bg-white') }}"></div>
            <div class="mt-2 {{ $posisi === $i ? 'font-bold' : 'text-slate-600' }}">{{ $labelStatus[$kode] }}</div>
        </li>
    @endforeach
</ol>

@if (! $project)
    <div class="card mt-5 p-8 text-center">
        <x-icon name="clock" class="mx-auto size-10" />
        <p class="mt-3 font-display text-xl font-extrabold">Proyek belum dimulai.</p>
        <p class="mt-1 text-sm text-slate-600">Pengerjaan dimulai setelah DP diterima. Progres dan hasil akhir akan muncul di halaman ini.</p>
        <a href="{{ route('pesanan.show', $order) }}" class="btn-outline mt-5">Lihat detail pesanan</a>
    </div>
@else
    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_340px]">
        <div class="space-y-5">
            <section class="card p-5">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="font-display text-xl font-extrabold">Progres pengerjaan</h2>
                    <x-status :code="$project->status->code" :label="$labelStatus[$order->status->code] ?? $project->status->label" />
                </div>
                <x-progress :value="$project->progress_percentage" class="mt-4" />
                <p class="mt-2 text-xs text-slate-500">Tenggat {{ $project->deadline->translatedFormat('d M Y') }}</p>
                <x-tahapan :project="$project" bare />
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Linimasa</h2>
                <ol class="mt-4 space-y-5 border-l-2 border-ink pl-6">
                    @foreach ($timeline as $k)
                        @php [$nama, $warna] = $ikon[$k['jenis']] ?? ['clock', 'bg-white']; @endphp
                        <li class="relative">
                            <span class="absolute -left-[37px] top-0 flex size-7 items-center justify-center rounded-full border-2 border-ink {{ $warna }}"><x-icon :name="$nama" class="size-3.5" /></span>
                            <div class="font-bold">{{ $k['judul'] }}</div>
                            <div class="text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($k['waktu'])->translatedFormat('d M Y') }}</div>
                            @if ($k['detail']) <p class="mt-1 whitespace-pre-line text-sm">{{ $k['detail'] }}</p> @endif
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Bukti progres</h2>
                <div class="mt-3 space-y-3">
                    @forelse ($project->progressUpdates->filter(fn ($u) => $u->attachments->isNotEmpty()) as $u)
                        <div class="rounded-xl border-2 border-ink p-3.5">
                            <div class="text-sm font-bold">{{ $u->stage }} · {{ $u->percentage }}% <span class="font-normal text-slate-500">· {{ $u->created_at->translatedFormat('d M') }}</span></div>
                            <div class="mt-1.5"><x-pengisi :update="$u" /></div>
                            <div class="mt-2 flex flex-wrap gap-2">@foreach ($u->attachments as $lampiran) <x-lampiran :lampiran="$lampiran" /> @endforeach</div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600">Belum ada lampiran dari desainer.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="space-y-5">
            <section class="card {{ $hasilAkhir->isNotEmpty() ? 'bg-lime' : '' }} p-5">
                <h2 class="flex items-center gap-2 font-display text-xl font-extrabold"><x-icon name="gift" class="size-5" /> Hasil akhir</h2>
                @if ($hasilAkhir->isNotEmpty())
                    <p class="mt-2 text-sm">Proyek selesai. Unduh hasil akhir Anda di bawah ini.</p>
                    <div class="mt-3 flex flex-wrap gap-2">@foreach ($hasilAkhir as $lampiran) <x-lampiran :lampiran="$lampiran" /> @endforeach</div>
                    @if (! $project->rating)
                        <a href="{{ route('pesanan.show', $order) }}#rating" class="btn-dark mt-4 w-full">Beri rating</a>
                    @endif
                @else
                    <p class="mt-2 text-sm text-slate-600">Hasil akhir akan terbuka setelah proyek berstatus Selesai.</p>
                @endif
            </section>

            @if ($order->consultation?->revision_terms ?? false)
            <section class="card bg-warn-tint p-5">
                <h2 class="font-display text-lg font-extrabold">Ketentuan revisi</h2>
                <p class="mt-2 whitespace-pre-line text-sm">{{ $order->consultation->revision_terms }}</p>
            </section>
            @endif
        </div>
    </div>
@endif
@endsection
