@extends('layouts.app')
@section('title', 'Pesanan Diajukan')
@section('heading', 'Ajukan Pesanan')

@section('content')
<div class="kartu kartu-isi kartu-sukses">
    <div class="kartu-sukses-hiasan" aria-hidden="true"></div>
    <div class="ikon-error latar-lime" style="width: 56px; height: 56px; border: 2px solid var(--tinta);">
        <x-icon name="check" class="ikon ikon-besar" />
    </div>
    <h1 class="jarak-atas" style="font-size: 24px;">Pesanan berhasil diajukan</h1>
    <p class="teks-kecil teks-redup" style="margin-top: 8px;">Simpan kode pesanan Anda. Status saat ini: {{ $order->status->customer_label }}.</p>
    <div class="kode-besar">{{ $order->order_code }}</div>
    <p class="teks-kecil teks-redup">{{ $order->service->name }} · {{ $order->title }}</p>
    <a href="{{ route('pesanan.show', $order) }}" class="tombol tombol-utama tombol-penuh jarak-atas-besar">Lihat Detail Pesanan</a>
</div>
@endsection
