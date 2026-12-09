@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('heading', 'Pesanan Saya')

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Portal Customer</p>
        <h1 class="judul-halaman">Pesanan saya.</h1>
        <p class="sub-judul">Daftar pesanan yang pernah Anda ajukan beserta statusnya.</p>
    </div>
</div>

<section class="kartu">
    <div class="gulir-samping">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Layanan dan Judul</th>
                    <th>Diajukan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="kode">{{ $order->order_code }}</td>
                        <td>
                            <div class="tebal">{{ $order->title }}</div>
                            <div class="teks-kecil teks-redup">{{ $order->service->name }}</div>
                        </td>
                        <td class="teks-redup">{{ $order->created_at->translatedFormat('d M Y') }}</td>
                        <td><span class="lencana lencana-biru">{{ $order->status->customer_label }}</span></td>
                        <td><a href="{{ route('pesanan.show', $order) }}" class="tombol tombol-kecil">Detail</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="tabel-kosong">
                            Belum ada pesanan. <a href="{{ route('website.layanan') }}" class="tautan">Lihat layanan</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <div class="halaman-nomor">{{ $orders->links() }}</div>
    @endif
</section>
@endsection
