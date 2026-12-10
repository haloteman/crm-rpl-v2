@extends('layouts.app')
@section('title', 'Notifikasi')
@section('heading', 'Notifikasi')

@section('content')
@php $belumDibaca = auth()->user()->unreadNotifications->count(); @endphp
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="eyebrow">Portal Customer</p>
        <h1 class="page-title mt-1">Notifikasi.</h1>
        <p class="page-sub">Pemberitahuan setiap kali status pesanan Anda berubah.</p>
    </div>
    @if ($belumDibaca > 0)
        <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
            @csrf
            <button type="submit" class="btn-outline"><x-icon name="check" class="size-4" /> Tandai semua dibaca ({{ $belumDibaca }})</button>
        </form>
    @endif
</div>

<div class="mt-5 space-y-3">
    @forelse ($notifikasi as $n)
        <form method="POST" action="{{ route('notifikasi.baca', $n->id) }}">
            @csrf
            <button type="submit" class="card flex w-full items-start gap-4 p-4 text-left transition hover:-translate-x-px hover:-translate-y-px {{ $n->read_at ? 'bg-white' : 'bg-lime-tint' }}">
                <span class="mt-1.5 size-3 shrink-0 rounded-full border-2 border-ink {{ $n->read_at ? 'bg-white' : 'bg-coral' }}" title="{{ $n->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}"></span>
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-semibold">{{ $n->data['order_code'] ?? '' }}</span>
                        <span class="badge badge-blue">{{ $n->data['status'] ?? '' }}</span>
                    </span>
                    <span class="mt-1 block font-bold {{ $n->read_at ? '' : 'text-ink' }}">{{ $n->data['judul'] ?? '' }}</span>
                    <span class="mt-0.5 block text-xs text-slate-500">{{ $n->created_at->diffForHumans() }}</span>
                </span>
                <x-icon name="chevron-right" class="mt-1 size-5 shrink-0" />
            </button>
        </form>
    @empty
        <div class="card p-10 text-center">
            <x-icon name="bell" class="mx-auto size-10" />
            <p class="mt-3 font-display text-xl font-extrabold">Belum ada notifikasi.</p>
            <p class="mt-1 text-sm text-slate-600">Kami akan memberi tahu Anda saat status pesanan berubah.</p>
        </div>
    @endforelse
</div>

@if ($notifikasi->hasPages()) <div class="mt-5">{{ $notifikasi->links() }}</div> @endif
@endsection