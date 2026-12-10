@extends('layouts.app')
@section('title', 'Chat Proyek')
@section('heading', 'Chat Proyek')

@section('content')
@php $customer = auth()->user()->hasRole('Customer'); @endphp
<p class="eyebrow">{{ $customer ? 'Portal Customer' : 'Chat Proyek' }}</p>
<h1 class="page-title mt-1">Chat proyek.</h1>
<p class="page-sub max-w-xl">{{ $customer ? 'Tanya dan minta revisi langsung ke desainer yang mengerjakan proyek Anda.' : 'Percakapan dengan customer untuk proyek yang Anda kerjakan.' }}</p>

<div class="mt-5 grid gap-4 md:grid-cols-2">
    @forelse ($daftarChat as $peserta)
        @php $proyek = $peserta->chat->project; $order = $proyek->order; $belum = $peserta->jumlahBelumDibaca(); @endphp
        <a href="{{ route('chat.show', $peserta->chat) }}" class="card block p-5 transition hover:-translate-x-px hover:-translate-y-px">
            <div class="flex items-start gap-4">
                <x-ikon-layanan :layanan="$order->service" class="size-12!" />
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-semibold">{{ $order->order_code }}</span>
                        <x-status :code="$proyek->status->code" :label="$proyek->status->label" />
                        @if ($belum > 0) <span class="badge badge-coral ml-auto">{{ $belum }} baru</span> @endif
                    </div>
                    <h2 class="mt-1 truncate font-display text-lg font-extrabold">{{ $order->title }}</h2>
                    <p class="text-sm text-slate-500">{{ $order->service->name }}</p>
                </div>
            </div>
        </a>
    @empty
        <div class="card p-10 text-center md:col-span-2">
            <x-icon name="chat" class="mx-auto size-10" />
            <p class="mt-3 font-display text-xl font-extrabold">Belum ada chat.</p>
            <p class="mt-1 text-sm text-slate-600">Chat dibuka setelah proyek ditugaskan ke desainer.</p>
        </div>
    @endforelse
</div>
@endsection