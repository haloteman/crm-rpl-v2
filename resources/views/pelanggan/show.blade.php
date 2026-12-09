@extends('layouts.app')
@section('title', 'Profil Pelanggan')
@section('heading', 'Data Pelanggan')

@section('content')
<a href="{{ route('pelanggan.index') }}" class="tautan-balik">
    <x-icon name="arrow-left" class="ikon ikon-kecil" /> Kembali ke pelanggan
</a>

<div class="kepala-halaman">
    <div>
        <p class="label-atas">Pelanggan</p>
        <h1 class="judul-halaman">Profil Pelanggan</h1>
        <p class="sub-judul">Mendaftar pada {{ $pelanggan->customerProfile->registered_at->format('d/m/Y') }}</p>
    </div>
    @can('customer.manage')
        <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="tombol">
            <x-icon name="pencil" class="ikon ikon-kecil" /> Ubah Kontak
        </a>
    @endcan
</div>

<section class="kartu kartu-isi kartu-sempit">
    <h2 style="font-size: 18px;">{{ $pelanggan->name }}</h2>
    <dl class="daftar-detail">
        <dt>Email</dt><dd>{{ $pelanggan->email }}</dd>
        <dt>Nomor HP</dt><dd>{{ $pelanggan->customerProfile->phone }}</dd>
        <dt>Instansi</dt><dd>{{ $pelanggan->customerProfile->institution ?? '—' }}</dd>
        <dt>Status</dt><dd>{{ ['lead' => 'Lead', 'new_customer' => 'New Customer', 'returning_customer' => 'Pelanggan Lama'][$pelanggan->customerProfile->status] }}</dd>
        <dt>Sumber</dt><dd>{{ ucfirst($pelanggan->customerProfile->lead_source) }}</dd>
    </dl>
</section>
@endsection
