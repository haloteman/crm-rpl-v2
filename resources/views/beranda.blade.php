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
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="eyebrow">{{ $peran === 'Owner' ? 'Dashboard Bisnis' : 'Dashboard Operasional' }}</p>
            <h1 class="page-title mt-1">Halo, {{ strtok($me->name, ' ') }}.</h1>
        </div>
        <span class="badge badge-sun px-3 py-1 text-xs">{{ $peran }}</span>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-[1.6fr_1fr]">
        <div class="card relative overflow-hidden p-6 sm:p-8">
            <div class="absolute -right-10 -top-10 size-36 rounded-full border-2 border-ink bg-lime"></div>
            <span class="badge bg-ink text-white">Modul 5 · Dashboard</span>
            <h2 class="relative mt-4 font-display text-3xl font-extrabold">Dashboard sedang disiapkan.</h2>
            <p class="relative mt-2 max-w-md text-slate-600">Ringkasan sesuai role Anda akan tampil di sini setelah Modul 5 dikerjakan. Sementara itu, buka menu di samping untuk bekerja.</p>
        </div>
        <div class="card p-6">
            <h2 class="flex items-center gap-2 font-display text-xl font-extrabold"><x-icon name="shield-check" class="size-6" /> Akses Anda</h2>
            <p class="mt-2 text-sm text-slate-600">Role {{ $peran }} memiliki {{ $izin->count() }} permission aktif.</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($izin->take(6) as $nama) <span class="rounded-md border-[1.5px] border-ink bg-white px-1.5 py-0.5 font-mono text-xs">{{ $nama }}</span> @endforeach
                @if ($izin->count() > 6) <span class="rounded-md border-[1.5px] border-ink bg-canvas px-1.5 py-0.5 text-xs font-bold">+{{ $izin->count() - 6 }} lainnya</span> @endif
            </div>
        </div>
    </div>

    @php
        $kartu = match ($peran) {
            'Owner' => ['Pendapatan kotor dan bersih', 'Top customer', 'Proyek selesai dan belum selesai'],
            'Admin' => ['Lead dan pesanan baru', 'Status pembayaran', 'Pelanggan perlu tindak lanjut'],
            default => ['Proyek aktif', 'Mendekati tenggat', 'Selesai bulan ini'],
        };
    @endphp
    <div class="mt-5 grid gap-5 md:grid-cols-3">
        @foreach ($kartu as $judul)
            <div class="rounded-2xl border-2 border-dashed border-ink p-5"><h3 class="font-display text-lg font-extrabold">{{ $judul }}</h3><span class="tag mt-6">Menunggu Modul 5</span></div>
        @endforeach
    </div>
@endif
@endsection