@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@php
    $me = auth()->user();
    $customer = $me->hasRole('Customer');
    $izin = $me->getAllPermissions()->pluck('name');
    $peran = $me->getRoleNames()->first();
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
@endphp

@if ($customer)
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="eyebrow">Panel Pelanggan</p>
            <h1 class="page-title mt-1">Halo, <span class="mark">{{ strtok($me->name, ' ') }}</span>.</h1>
            <p class="page-sub max-w-xl">Ringkasan pesanan dan progres proyek Anda.</p>
        </div>
        <x-status-pelanggan :status="$me->customerProfile->status" class="px-3 py-1.5 text-xs" />
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="card bg-ink p-5 text-white"><div class="text-xs font-bold">Total nilai pesanan</div><div class="mt-2 font-display text-4xl font-extrabold text-lime">{{ $rp($totalNilai) }}</div><div class="mt-1 text-xs text-white/70">pembayaran yang sudah diterima</div></div>
        <div class="card p-5"><div class="text-xs font-bold">Jumlah pesanan</div><div class="mt-2 font-display text-4xl font-extrabold">{{ $jumlahPesanan }}</div><div class="mt-1 text-xs text-slate-500">pesanan tercatat</div></div>
        <div class="card bg-sun p-5"><div class="text-xs font-bold">Pesanan aktif</div><div class="mt-2 font-display text-4xl font-extrabold">{{ $pesananAktif }}</div><div class="mt-1 text-xs">{{ $pesananSelesai }} sudah selesai</div></div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[1fr_1fr]">
        <section class="card p-5">
            <h2 class="font-display text-xl font-extrabold">Layanan yang sering dipesan</h2>
            @if ($layananTersering)
                <div class="mt-4 flex items-center gap-4"><x-ikon-layanan :layanan="$layananTersering" /><div><div class="font-display text-2xl font-extrabold">{{ $layananTersering->name }}</div><div class="text-sm text-slate-500">Paling sering Anda pesan</div></div></div>
                <a href="{{ route('pesanan.create', $layananTersering->slug) }}" class="btn-primary mt-5">Pesan lagi</a>
            @else
                <p class="mt-3 text-sm text-slate-600">Belum ada pesanan. Mulai dari layanan yang Anda butuhkan.</p>
                <a href="{{ route('website.layanan') }}" class="btn-primary mt-4">Lihat layanan →</a>
            @endif
        </section>
        <section class="card bg-lime p-5">
            <p class="eyebrow text-ink">Pesanan aktif</p>
            <h2 class="mt-1 font-display text-3xl font-extrabold">{{ $pesananAktif }} proyek berjalan</h2>
            <p class="mt-2 text-sm">Pantau tahap pengerjaan dari daftar pesanan Anda.</p>
            <a href="{{ route('pesanan.index') }}" class="btn-dark mt-4">Lihat pesanan →</a>
        </section>
    </div>

    <section class="card mt-5">
        <div class="border-b border-line p-5"><h2 class="font-display text-xl font-extrabold">Transaksi terakhir</h2></div>
        <table class="block w-full text-left text-sm md:table">
            <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Kode</th><th class="px-5 py-3 font-medium">Layanan</th><th class="px-5 py-3 font-medium">Tanggal</th><th class="px-5 py-3 font-medium">Nilai</th><th class="px-5 py-3 font-medium">Pembayaran</th></tr></thead>
            <tbody class="block md:table-row-group">
                @forelse ($transaksiTerakhir as $order)
                    <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                        <td class="block font-mono font-semibold md:table-cell md:px-5 md:py-3"><a href="{{ route('pesanan.show', $order) }}" class="underline-offset-4 hover:underline">{{ $order->order_code }}</a></td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $order->service->name }}</td>
                        <td class="block py-1 text-slate-500 md:table-cell md:px-5 md:py-3">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                        <td class="block py-1 font-semibold md:table-cell md:px-5 md:py-3">{{ $rp($order->pricing->final_price) }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><x-status-bayar :status="$order->payment_status" /></td>
                    </tr>
                @empty
                    <tr class="block border-t md:table-row"><td colspan="5" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@else
    @include('dashboard.'.$jenis)
@endif
@endsection
