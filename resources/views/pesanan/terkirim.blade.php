@extends('layouts.app')
@section('title', 'Pesanan Diajukan')
@section('heading', 'Ajukan Pesanan')

@section('content')
<div class="kartu kartu-isi kartu-sukses">
    <div class="kartu-sukses-hiasan" aria-hidden="true"></div>
    <div class="ikon-error latar-lime ikon-terkirim">
        <x-icon name="check" class="ikon ikon-besar" />
    </div>
    <h1 class="jarak-atas ukuran-24">Pesanan berhasil diajukan</h1>
    <p class="teks-kecil teks-redup atas-8">Simpan kode pesanan Anda. Status saat ini: {{ $order->status->customer_label }}.</p>
    <div class="kode-besar">{{ $order->order_code }}</div>
    <p class="teks-kecil teks-redup">{{ $order->service->name }} · {{ $order->title }}</p>
    <a href="{{ route('pesanan.show', $order) }}" class="tombol tombol-utama tombol-penuh jarak-atas-besar">Lihat Detail Pesanan</a>
</div>
@endsection
