@extends('layouts.app')
@section('title', 'Katalog Layanan')
@section('heading', 'Katalog Layanan')

@section('content')
<div class="kepala-halaman">
    <div>
        <h1 class="judul-halaman">Katalog layanan.</h1>
        <p class="sub-judul">Layanan yang tampil di website. Urutan di sini sama dengan urutan di website.</p>
    </div>
    <a href="{{ route('katalog.create') }}" class="tombol tombol-utama">
        <x-icon name="plus" class="ikon ikon-sedang" /> Tambah Layanan
    </a>
</div>

<section class="kartu gulir-samping">
    <table class="tabel">
        <thead>
            <tr>
                <th>Nama Layanan</th>
                <th>Deskripsi Singkat</th>
                <th>Tampil di Website</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanans as $layanan)
                <tr>
                    <td>
                        <div class="baris">
                            <x-ikon-layanan :layanan="$layanan" class="kotak-ikon-kecil" />
                            <div>
                                <div class="tebal">{{ $layanan->name }}</div>
                                <div class="teks-kecil teks-redup">Urutan {{ $layanan->sort_order }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="teks-redup">{{ $layanan->short_description }}</td>
                    <td>
                        <span class="lencana {{ $layanan->is_active ? 'lencana-hijau' : 'lencana-abu' }}">{{ $layanan->is_active ? 'Tampil' : 'Disembunyikan' }}</span>
                    </td>
                    <td>
                        <a href="{{ route('katalog.edit', $layanan) }}" class="tombol tombol-kecil">Ubah</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="tabel-kosong">Belum ada layanan</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
