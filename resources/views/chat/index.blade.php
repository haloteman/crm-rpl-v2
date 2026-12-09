@extends('layouts.app')
@section('title', 'Chat Proyek')
@section('heading', 'Chat Proyek')

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Chat Proyek</p>
        <h1 class="judul-halaman">Ngobrol soal <span class="sorot">proyek.</span></h1>
        <p class="sub-judul">Chat dibuka otomatis setelah proyek ditugaskan ke desainer. Untuk harga dan pesanan, tetap hubungi Owner lewat WhatsApp.</p>
    </div>
</div>

<div class="kartu kotak-chat">
    @include('chat.daftar')
    <div class="chat-kosong">Pilih chat proyek di sebelah kiri.</div>
</div>
@endsection
