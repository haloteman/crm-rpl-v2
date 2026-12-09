@extends('layouts.app')
@section('title', 'Notifikasi')
@section('heading', 'Notifikasi')

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Portal Customer</p>
        <h1 class="judul-halaman">Notifikasi.</h1>
        <p class="sub-judul">Pemberitahuan setiap status pesanan Anda berubah.</p>
    </div>
    @if (auth()->user()->unreadNotifications->isNotEmpty())
        <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
            @csrf
            <button type="submit" class="tombol">Tandai semua sudah dibaca</button>
        </form>
    @endif
</div>

<div class="kartu">
    @forelse ($notifikasi as $item)
        {{-- klik notifikasi = tandai sudah dibaca lalu buka pesanannya --}}
        <form method="POST" action="{{ route('notifikasi.baca', $item->id) }}" class="baris-notifikasi">
            @csrf
            <button type="submit" class="{{ $item->read_at ? '' : 'belum-dibaca' }}">
                <span class="titik-notifikasi"></span>
                <span>
                    <span class="kode">{{ $item->data['order_code'] }}</span>
                    <span class="tebal" style="display: block;">{{ $item->data['judul'] }}: {{ $item->data['status'] }}</span>
                    <span class="teks-kecil teks-redup">{{ $item->created_at->diffForHumans() }}</span>
                </span>
            </button>
        </form>
    @empty
        <p class="tabel-kosong teks-kecil">Belum ada notifikasi.</p>
    @endforelse
</div>
@if ($notifikasi->hasPages())
    <div class="jarak-atas">{{ $notifikasi->links() }}</div>
@endif
@endsection
