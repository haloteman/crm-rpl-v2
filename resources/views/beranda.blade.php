@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@php
    $me = auth()->user();
    $izin = $me->getAllPermissions()->pluck('name');
@endphp

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Dashboard</p>
        <h1 class="judul-halaman">Halo, {{ strtok($me->name, ' ') }}.</h1>
    </div>
    <span class="lencana lencana-hijau">{{ $me->getRoleNames()->first() }}</span>
</div>

@if ($me->hasRole('Customer'))
    {{-- ringkasan panel pelanggan --}}
    <div class="grid-4">
        <div class="kartu kartu-angka kartu-gelap">
            <div class="tebal teks-kecil">Total nilai pesanan</div>
            <div class="angka-ringkasan warna-lime ukuran-24">Rp{{ number_format($totalNilai, 0, ',', '.') }}</div>
            <div class="teks-kecil pudar">dari pembayaran yang sudah diterima</div>
        </div>
        <div class="kartu kartu-angka">
            <div class="tebal teks-kecil">Jumlah pesanan</div>
            <div class="angka-ringkasan">{{ $jumlahPesanan }}</div>
        </div>
        <div class="kartu kartu-angka kartu-kuning">
            <div class="tebal teks-kecil">Pesanan aktif</div>
            <div class="angka-ringkasan">{{ $pesananAktif }}</div>
            <div class="teks-kecil">belum selesai atau dibatalkan</div>
        </div>
        <div class="kartu kartu-angka">
            <div class="tebal teks-kecil">Pesanan selesai</div>
            <div class="angka-ringkasan">{{ $pesananSelesai }}</div>
            @if ($layananTersering)
                <div class="teks-kecil teks-redup">Paling sering: {{ $layananTersering->name }}</div>
            @endif
        </div>
    </div>

    <section class="kartu jarak-atas-besar">
        <h2 class="judul-kartu-kecil">Transaksi terakhir</h2>
        <div class="gulir-samping">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Layanan</th>
                        <th>Nilai</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiTerakhir as $order)
                        <tr>
                            <td class="kode"><a href="{{ route('pesanan.show', $order) }}" class="tautan">{{ $order->order_code }}</a></td>
                            <td>{{ $order->service->name }}</td>
                            <td>Rp{{ number_format($order->pricing->final_price, 0, ',', '.') }}</td>
                            <td><span class="lencana lencana-hijau">{{ ['unpaid' => 'Belum dibayar', 'dp_received' => 'DP diterima', 'paid' => 'Lunas'][$order->payment_status] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="tabel-kosong">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@else
    <div class="grid-dashboard">
        <div class="kartu kartu-isi kartu-sambutan">
            <div class="kartu-sambutan-hiasan" aria-hidden="true"></div>
            <span class="lencana lencana-gelap">Dashboard</span>
            <h2 class="jarak-atas ukuran-30">Dashboard sedang disiapkan.</h2>
            <p class="teks-redup atas-8">Ringkasan sesuai role Anda akan tampil di sini.</p>
        </div>

        <div class="kartu kartu-isi">
            <h2 class="baris celah-8 ukuran-20"><x-icon name="shield-check" /> Akses Anda</h2>
            <p class="teks-kecil teks-redup atas-8">Role {{ $me->getRoleNames()->first() }} memiliki {{ $izin->count() }} permission aktif.</p>
            <div class="daftar-izin">
                @foreach ($izin as $nama)
                    <span class="kode">{{ $nama }}</span>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection
