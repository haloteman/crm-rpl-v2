@extends('layouts.app')
@section('title', 'Data Pelanggan')
@section('heading', 'Data Pelanggan')

@section('content')
<div class="kepala-halaman">
    <div>
        <h1 class="judul-halaman">Data pelanggan.</h1>
        <p class="sub-judul">Pelanggan dan lead yang mendaftar lewat website.</p>
    </div>
</div>

<section class="kartu">
    <form method="GET" action="{{ route('pelanggan.index') }}" class="bar-cari">
        <div class="isian-cari">
            <x-icon name="search" class="ikon ikon-sedang" />
            <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, email, nomor HP, atau instansi" class="input">
        </div>
        <select name="status" class="input" style="width: 200px;">
            <option value="">Semua Status</option>
            <option value="lead" @selected(request('status') === 'lead')>Lead</option>
            <option value="new_customer" @selected(request('status') === 'new_customer')>New Customer</option>
            <option value="returning_customer" @selected(request('status') === 'returning_customer')>Pelanggan Lama</option>
        </select>
        <button type="submit" class="tombol">Cari</button>
    </form>

    <div class="gulir-samping">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Instansi</th>
                    <th>Status</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggans as $pelanggan)
                    <tr>
                        <td><a href="{{ route('pelanggan.show', $pelanggan) }}" class="tautan">{{ $pelanggan->name }}</a></td>
                        <td>
                            <div>{{ $pelanggan->email }}</div>
                            <div class="teks-kecil teks-redup">{{ $pelanggan->customerProfile->phone }}</div>
                        </td>
                        <td class="teks-redup">{{ $pelanggan->customerProfile->institution ?? '—' }}</td>
                        <td>
                            <span class="lencana {{ $pelanggan->customerProfile->status === 'lead' ? 'lencana-kuning' : 'lencana-hijau' }}">{{ ['lead' => 'Lead', 'new_customer' => 'New Customer', 'returning_customer' => 'Pelanggan Lama'][$pelanggan->customerProfile->status] }}</span>
                        </td>
                        <td class="teks-redup">{{ $pelanggan->customerProfile->registered_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="tabel-kosong">Data pelanggan tidak ditemukan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="halaman-nomor">
        <span>Menampilkan {{ $pelanggans->firstItem() ?? 0 }}–{{ $pelanggans->lastItem() ?? 0 }} dari {{ $pelanggans->total() }} data</span>
        {{ $pelanggans->links() }}
    </div>
</section>
@endsection
