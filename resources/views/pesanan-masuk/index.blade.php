@extends('layouts.app')
@section('title', 'Pesanan')
@section('heading', 'Pesanan')

@section('content')
@php
    $owner = auth()->user()->can('price.set');
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $menungguHarga = $semuaStatus->firstWhere('code', 'menunggu_konsultasi')?->orders_count ?? 0;
    $statusKapasitas = ['available' => ['Tersedia', 'badge-green'], 'almost_full' => ['Hampir penuh', 'badge-sun'], 'full' => ['Penuh', 'badge-coral']][$kapasitas['status']];
@endphp
<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Layanan dan Pesanan</p>
        <h1 class="page-title mt-1">{{ $owner ? 'Pesanan.' : 'Pesanan masuk.' }}</h1>
        <p class="page-sub max-w-xl">
            @if ($owner) Seluruh pesanan beserta status pembayaran dan nominal. Buka pesanan untuk konsultasi, penetapan harga, dan pencatatan DP.
            @else Pantau pesanan yang masuk dan tindak lanjuti. Admin hanya melihat status pembayaran, tanpa nominal. @endif
        </p>
    </div>
    @can('order.create-for')
        <a href="{{ route('pesanan-masuk.create') }}" class="btn-primary self-start"><x-icon name="plus" class="size-5" /> Buat Pesanan atas Nama</a>
    @endcan
</div>

@if ($owner && $menungguHarga > 0)
    <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
        <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
        <p><strong>{{ $menungguHarga }} pesanan menunggu penetapan harga.</strong> Hubungi customer lewat WhatsApp, catat hasil konsultasi, lalu tetapkan harga dan DP.</p>
    </div>
@endif

{{-- kapasitas minggu ini --}}
<div class="card mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 px-5 py-3 text-sm">
    <span class="flex items-center gap-2 font-bold"><x-icon name="calendar" class="size-5" /> Kapasitas minggu ini ({{ $kapasitas['awal_minggu']->translatedFormat('d M') }}–{{ $kapasitas['akhir_minggu']->translatedFormat('d M') }})</span>
    <span>Terisi <strong>{{ $kapasitas['terisi'] }}</strong> dari <strong>{{ $kapasitas['kapasitas'] }}</strong> · sisa <strong>{{ $kapasitas['sisa'] }}</strong></span>
    <span class="badge {{ $statusKapasitas[1] }}">{{ $statusKapasitas[0] }}</span>
</div>

<form method="GET" action="{{ route('pesanan-masuk.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row">
    @if (request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
    <div class="relative flex-1 sm:max-w-sm">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
        <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari kode, customer, atau judul" class="field pl-10">
    </div>
    <button type="submit" class="btn-outline">Cari</button>
</form>

<div class="mt-4 flex flex-wrap gap-2">
    <a href="{{ route('pesanan-masuk.index', ['cari' => request('cari')]) }}" class="chip {{ request('status') ? '' : 'chip-active' }}">Semua <span class="rounded-full bg-canvas px-1.5 text-[11px] text-ink">{{ $totalPesanan }}</span></a>
    @foreach ($semuaStatus as $status)
        <a href="{{ route('pesanan-masuk.index', ['status' => $status->code, 'cari' => request('cari')]) }}" class="chip {{ request('status') === $status->code ? 'chip-active' : '' }}">{{ $status->label }} <span class="rounded-full bg-canvas px-1.5 text-[11px] text-ink">{{ $status->orders_count }}</span></a>
    @endforeach
</div>

<section class="card mt-4">
    <div class="overflow-x-auto">
    <table class="block w-full min-w-[900px] text-left text-sm md:table">
        <thead class="table-head"><tr>
            <th class="px-5 py-3 font-medium">Kode</th><th class="px-5 py-3 font-medium">Customer</th><th class="px-5 py-3 font-medium">Layanan dan Judul</th><th class="px-5 py-3 font-medium">Tenggat</th><th class="px-5 py-3 font-medium">Status</th><th class="px-5 py-3 font-medium">Pembayaran</th><th class="px-5 py-3 font-medium">Aksi</th>
        </tr></thead>
        <tbody class="block md:table-row-group">
            @forelse ($orders as $order)
                @php $profil = $order->customer->customerProfile; @endphp
                <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                    <td class="block md:table-cell md:px-5 md:py-3">
                        <div class="font-mono font-semibold">{{ $order->order_code }}</div>
                        @if ($order->created_via === 'admin') <span class="tag mt-1">Dibuat Admin</span> @endif
                    </td>
                    <td class="block py-1 md:table-cell md:px-5 md:py-3">
                        <div class="font-semibold">{{ $order->contact_name }}</div>
                        <div class="mt-0.5 flex flex-wrap items-center gap-1.5 text-xs text-slate-500">{{ $profil->institution ?? 'Perorangan' }} · <x-status-pelanggan :status="$profil->status" /></div>
                    </td>
                    <td class="block py-1 md:table-cell md:px-5 md:py-3">
                        <div class="flex items-center gap-3">
                            <x-ikon-layanan :layanan="$order->service" class="size-9! [&>svg]:size-4.5!" />
                            <div><div class="font-semibold">{{ $order->title }}</div><div class="text-xs text-slate-500">{{ $order->service->name }}</div></div>
                        </div>
                    </td>
                    <td class="block py-1 font-semibold md:table-cell md:px-5 md:py-3">{{ $order->expected_deadline->translatedFormat('d M') }}</td>
                    <td class="block py-1 md:table-cell md:px-5 md:py-3"><x-status :code="$order->status->code" :label="$order->status->label" /></td>
                    <td class="block py-1 md:table-cell md:px-5 md:py-3">
                        @if (in_array($order->status->code, ['dibatalkan', 'ditolak']))
                            <span class="badge badge-gray">Tidak ada tagihan</span>
                        @else
                            <x-status-bayar :status="$order->payment_status" />
                        @endif
                        @if ($owner)
                            <div class="mt-1 text-xs text-slate-600">
                                @if ($order->pricing)
                                    {{ $rp($order->pricing->final_price) }}
                                    @if ($order->payment_status === 'dp_received') · sisa {{ $rp($order->sisaTagihan()) }} @endif
                                @else Belum ditetapkan @endif
                            </div>
                        @endif
                    </td>
                    <td class="block py-1 md:table-cell md:px-5 md:py-3"><a href="{{ route('pesanan-masuk.show', $order) }}" class="btn-outline py-1.5">Detail</a></td>
                </tr>
            @empty
                <tr class="block border-t md:table-row"><td colspan="7" class="block px-5 py-12 text-center md:table-cell">
                    <x-icon name="search" class="mx-auto size-8" />
                    <p class="mt-2 font-display text-xl font-extrabold">Tidak ada pesanan yang cocok.</p>
                    <p class="text-sm text-slate-500">Coba kata kunci lain atau ubah filter status.</p>
                    <a href="{{ route('pesanan-masuk.index') }}" class="btn-outline mt-4">Hapus pencarian dan filter</a>
                </td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="flex flex-col gap-3 border-t px-5 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
        <span>Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} pesanan</span>
        <div>{{ $orders->links() }}</div>
    </div>
</section>
@endsection