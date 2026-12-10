@extends('layouts.app')
@section('title', $pelanggan->name)
@section('heading', 'Data Pelanggan')

@section('content')
@php
    $profil = $pelanggan->customerProfile;
    $riwayat = \App\Models\Order::with('status', 'service')->where('customer_id', $pelanggan->id)->latest()->get();
    $dpDiterima = $riwayat->whereIn('payment_status', ['dp_received', 'paid'])->count();
@endphp
<nav class="text-sm"><a href="{{ route('pelanggan.index') }}" class="font-bold text-violet underline underline-offset-4">Data Pelanggan</a> <span class="text-slate-500">/ Profil pelanggan</span></nav>
<p class="eyebrow mt-3">Profil Pelanggan</p>
<h1 class="page-title mt-1">{{ $pelanggan->name }}</h1>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_360px]">
    <section class="card">
        <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Riwayat pesanan</h2></div>
        <table class="block w-full text-left text-sm md:table">
            <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Kode</th><th class="px-5 py-3 font-medium">Layanan dan judul</th><th class="px-5 py-3 font-medium">Diajukan</th><th class="px-5 py-3 font-medium">Status</th><th class="px-5 py-3 font-medium">Aksi</th></tr></thead>
            <tbody class="block md:table-row-group">
                @forelse ($riwayat as $order)
                    <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                        <td class="block font-mono font-semibold md:table-cell md:px-5 md:py-3">{{ $order->order_code }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><div class="font-semibold">{{ $order->title }}</div><div class="text-xs text-slate-500">{{ $order->service->name }}</div></td>
                        <td class="block py-1 text-slate-500 md:table-cell md:px-5 md:py-3">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><x-status :code="$order->status->code" :label="$order->status->label" /></td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">@can('order.view') <a href="{{ route('pesanan-masuk.show', $order) }}" class="btn-outline px-3 py-1.5 text-xs">Detail</a> @endcan</td>
                    </tr>
                @empty
                    <tr class="block border-t md:table-row"><td colspan="5" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="space-y-5">
        <section class="card p-5">
            <div class="flex items-center gap-4">
                <span class="flex size-14 items-center justify-center rounded-full border-2 border-ink bg-lime font-display text-xl font-extrabold">{{ collect(explode(' ', $pelanggan->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</span>
                <div><div class="font-bold">{{ $pelanggan->name }}</div><div class="text-sm text-slate-500">{{ $profil->institution ?? 'Perorangan' }}</div></div>
            </div>
            <x-status-pelanggan :status="$profil->status" class="mt-3" />
            @if ($profil->status === 'returning_customer') <p class="mt-2 text-sm text-slate-600">Pernah membayar DP lebih dari satu pesanan.</p> @endif
            <dl class="mt-4 grid grid-cols-[110px_1fr] gap-y-2 text-sm">
                <dt class="text-slate-500">Nomor HP</dt><dd class="font-mono font-semibold">{{ $profil->phone }}</dd>
                <dt class="text-slate-500">Email</dt><dd class="font-semibold">{{ $pelanggan->email }}</dd>
                <dt class="text-slate-500">Total pesanan</dt><dd class="font-semibold">{{ $riwayat->count() }} pesanan</dd>
                <dt class="text-slate-500">DP diterima</dt><dd class="font-semibold">{{ $dpDiterima }} pesanan</dd>
            </dl>
            @can('customer.manage') <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="btn-outline mt-4 w-full">Ubah kontak</a> @endcan
        </section>
        <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm"><x-icon name="info" class="mt-0.5 size-5 shrink-0" /> Status pelanggan berubah otomatis saat DP diterima.</div>
    </div>
</div>
@endsection