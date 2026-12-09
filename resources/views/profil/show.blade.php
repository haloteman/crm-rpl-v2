@extends('layouts.app')
@section('title', 'Profil')
@section('heading', 'Profil')

@section('content')
<div class="kepala-halaman">
    <div>
        <h1 class="judul-halaman">Profil Saya</h1>
        <p class="sub-judul">Pastikan data Anda selalu benar agar kami mudah menghubungi Anda.</p>
    </div>
    <a href="{{ route('profil.edit') }}" class="tombol">
        <x-icon name="pencil" class="ikon ikon-kecil" /> Ubah Profil
    </a>
</div>

<section class="kartu kartu-isi kartu-sempit">
    <h2 style="font-size: 18px;">{{ $user->name }}</h2>
    <dl class="daftar-detail">
        <dt>Email</dt><dd>{{ $user->email }}</dd>
        <dt>Nomor HP</dt><dd>{{ $user->customerProfile->phone }}</dd>
        <dt>Instansi</dt><dd>{{ $user->customerProfile->institution ?? '—' }}</dd>
    </dl>
</section>
@endsection
