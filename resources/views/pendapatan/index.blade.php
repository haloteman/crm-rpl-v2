@extends('layouts.app')
@section('title', 'Riwayat Pendapatan')
@section('heading', 'Riwayat Pendapatan')

@php
    $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
@endphp

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Transaksi dan Pendapatan</p>
        <h1 class="judul-halaman">Riwayat pendapatan.</h1>
        <p class="sub-judul" style="max-width: 672px;">Kotor = pembayaran yang masuk. Bersih = kotor dikurangi biaya langsung proyek. Pesanan dibatalkan atau ditolak tidak dihitung.</p>
    </div>
</div>

{{-- ringkasan periode --}}
<form method="GET" action="{{ route('pendapatan.index') }}" class="baris" style="align-items: flex-end; flex-wrap: wrap;">
    <div>
        <label for="tahun" class="label">Tahun</label>
        <input type="number" id="tahun" name="tahun" value="{{ $tahun }}" class="input" style="width: 112px;">
    </div>
    <div>
        <label for="bulan" class="label">Bulan</label>
        <select id="bulan" name="bulan" class="input">
            <option value="">Setahun penuh</option>
            @foreach ($namaBulan as $angka => $nama)
                <option value="{{ $angka }}" @selected($bulan == $angka)>{{ $nama }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="tombol">Tampilkan</button>
</form>

<div class="grid-3 jarak-atas">
    @foreach (['kotor' => 'Pendapatan kotor', 'biaya' => 'Biaya langsung', 'bersih' => 'Pendapatan bersih'] as $kunci => $judul)
        <div class="kartu kartu-angka {{ $kunci == 'bersih' ? 'kartu-lime' : '' }}">
            <div class="tebal teks-kecil">{{ $judul }}</div>
            <div class="teks-redup" style="font-size: 12px;">{{ $bulan ? $namaBulan[$bulan].' ' : '' }}{{ $tahun }}</div>
            <div class="angka-ringkasan" style="font-size: 24px;">Rp{{ number_format($ringkasan[$kunci], 0, ',', '.') }}</div>
        </div>
    @endforeach
</div>

<section class="kartu jarak-atas-besar">
    <h2 class="judul-kartu-kecil">Kotor dan bersih per bulan, {{ $tahun }}</h2>
    <div class="gulir-samping">
        <table class="tabel tabel-rapat">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th class="kanan">Kotor</th>
                    <th class="kanan">Biaya</th>
                    <th class="kanan">Bersih</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($perBulan as $angka => $data)
                    <tr>
                        <td>{{ $namaBulan[$angka] }}</td>
                        <td class="kanan">Rp{{ number_format($data['kotor'], 0, ',', '.') }}</td>
                        <td class="kanan">Rp{{ number_format($data['biaya'], 0, ',', '.') }}</td>
                        <td class="kanan tebal">Rp{{ number_format($data['bersih'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- daftar transaksi --}}
<h2 style="margin-top: 32px; font-size: 20px;">Transaksi pembayaran</h2>
<form method="GET" action="{{ route('pendapatan.index') }}" class="grid-filter">
    <input type="hidden" name="tahun" value="{{ $tahun }}">
    <input type="hidden" name="bulan" value="{{ $bulan }}">
    <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Kode atau customer" class="input">
    <input type="date" name="dari" value="{{ request('dari') }}" class="input" aria-label="Dari tanggal">
    <input type="date" name="sampai" value="{{ request('sampai') }}" class="input" aria-label="Sampai tanggal">
    <select name="layanan" class="input" aria-label="Layanan">
        <option value="">Semua layanan</option>
        @foreach ($semuaLayanan as $layanan)
            <option value="{{ $layanan->id }}" @selected(request('layanan') == $layanan->id)>{{ $layanan->name }}</option>
        @endforeach
    </select>
    <select name="status_pembayaran" class="input" aria-label="Status pembayaran">
        <option value="">Semua status</option>
        <option value="dp_received" @selected(request('status_pembayaran') == 'dp_received')>DP diterima</option>
        <option value="paid" @selected(request('status_pembayaran') == 'paid')>Lunas</option>
    </select>
    <select name="jenis" class="input" aria-label="Jenis pembayaran">
        <option value="">DP dan pelunasan</option>
        <option value="dp" @selected(request('jenis') == 'dp')>DP</option>
        <option value="settlement" @selected(request('jenis') == 'settlement')>Pelunasan</option>
    </select>
    <div><button type="submit" class="tombol">Terapkan filter</button></div>
</form>

<section class="kartu jarak-atas">
    <div class="gulir-samping">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pesanan</th>
                    <th>Customer</th>
                    <th>Jenis</th>
                    <th class="kanan">Nominal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $item)
                    <tr>
                        <td>{{ $item->paid_at->translatedFormat('d M Y') }}</td>
                        <td>
                            <div class="kode">{{ $item->order->order_code }}</div>
                            <div class="tebal">{{ $item->order->title }}</div>
                            <div class="teks-kecil teks-redup">{{ $item->order->service->name }}</div>
                        </td>
                        <td>{{ $item->order->contact_name }}</td>
                        <td><span class="lencana lencana-abu">{{ $item->payment_type == 'dp' ? 'DP' : 'Pelunasan' }}</span> {{ $item->method == 'qris' ? 'QRIS' : 'Transfer' }}</td>
                        <td class="kanan tebal">Rp{{ number_format($item->amount, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->order->project)
                                <a href="{{ route('pendapatan.proyek', $item->order->project) }}" class="tombol tombol-kecil">Detail proyek</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tabel-kosong">Tidak ada transaksi yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="halaman-nomor">
        <span>Total sesuai filter: <b style="color: var(--tinta);">Rp{{ number_format($totalFilter, 0, ',', '.') }}</b></span>
        {{ $transaksi->links() }}
    </div>
</section>
@endsection
