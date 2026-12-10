@extends('layouts.app')
@section('title', 'Chat '.$chat->project->order->order_code)
@section('heading', 'Chat Proyek')

@php
    $proyekChat = $chat->project;
    $sayaCustomer = auth()->user()->hasRole('Customer');
@endphp

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Chat Proyek</p>
        <h1 class="judul-halaman">Ngobrol dengan <span class="sorot">{{ $sayaCustomer ? 'desainer.' : 'customer.' }}</span></h1>
    </div>
</div>

<div class="kartu kotak-chat">
    @include('chat.daftar')

    <div class="ruang-chat">
        {{-- kepala chat --}}
        <div class="kepala-chat">
            <div class="isi-sisa boleh-sempit">
                <div class="tebal huruf-judul ukuran-18">{{ $proyekChat->order->title }}</div>
                <div class="kode teks-redup">{{ $proyekChat->order->order_code }} · Desainer: {{ $proyekChat->designer?->name }}</div>
            </div>
            <span class="lencana lencana-biru">{{ $proyekChat->status->label }}</span>
            @if ($sayaCustomer)
                <a href="{{ route('pesanan.tracking', $proyekChat->order) }}" class="tombol tombol-kecil">Tracking</a>
            @elseif ($proyekChat->designer_id == auth()->id())
                <a href="{{ route('proyek-saya.show', $proyekChat) }}" class="tombol tombol-kecil">Detail proyek</a>
            @endif
        </div>

        {{-- isi pesan --}}
        <div class="isi-chat">
            @if ($proyekChat->order->consultation?->revision_terms)
                <p class="kotak-pesan latar-kuning-muda teks-kecil warna-tinta">
                    <span><b>Ketentuan revisi.</b> {{ $proyekChat->order->consultation->revision_terms }}</span>
                </p>
            @endif

            @forelse ($chat->messages->sortBy('created_at') as $pesan)
                @php $dariSaya = $pesan->sender_id == auth()->id(); @endphp
                {{-- pesan dari saya di kanan (hijau), dari lawan bicara di kiri (putih), permintaan revisi merah muda --}}
                <div class="baris-pesan {{ $dariSaya ? 'dari-saya' : '' }}">
                    <div class="gelembung {{ $pesan->message_type == 'revision_request' ? 'revisi' : '' }}">
                        <div class="baris teks-kecil tebal celah-8 boleh-turun">
                            {{ $dariSaya ? 'Anda' : $pesan->sender->name }}
                            @if ($pesan->message_type == 'revision_request')
                                <span class="lencana lencana-abu">Permintaan revisi</span>
                            @endif
                        </div>
                        <p class="atas-4 jaga-baris">{{ $pesan->body }}</p>
                        @foreach ($pesan->attachments as $lampiran)
                            <a href="{{ route('chat.unduh', $lampiran) }}" class="lampiran-chat">{{ $lampiran->original_name }}</a>
                        @endforeach
                        <div class="teks-redup atas-4 ukuran-11">{{ $pesan->created_at->translatedFormat('d M, H.i') }}</div>
                    </div>
                </div>
            @empty
                <p class="tabel-kosong teks-kecil">Belum ada pesan. Mulai obrolan di bawah.</p>
            @endforelse
        </div>

        {{-- form kirim pesan --}}
        @if ($hanyaBaca)
            <p class="teks-kecil teks-redup garis-atas-tebal catatan-chat-selesai">Proyek sudah selesai. Chat ini hanya bisa dibaca.</p>
        @else
            <form method="POST" action="{{ route('chat.kirim', $chat) }}" enctype="multipart/form-data" class="form-chat">
                @csrf
                <div class="baris celah-8">
                    <input type="text" name="body" value="{{ old('body') }}" placeholder="Tulis pesan untuk {{ $sayaCustomer ? 'desainer' : 'customer' }}" class="input">
                    <button type="submit" class="tombol tombol-utama">Kirim</button>
                </div>
                @error('body') <p class="pesan-salah">{{ $message }}</p> @enderror
                <div class="baris-antara teks-kecil boleh-turun atas-8">
                    @if ($sayaCustomer)
                        <label class="centang ukuran-14">
                            <input type="checkbox" name="permintaan_revisi" value="1"> Tandai sebagai permintaan revisi
                        </label>
                    @endif
                    <label class="baris celah-8">
                        Lampiran <input type="file" name="lampiran" accept=".jpg,.jpeg,.png" class="teks-kecil">
                    </label>
                    <span class="teks-redup">Lampiran gambar JPG atau PNG, maksimal 2 MB.</span>
                </div>
                @error('lampiran') <p class="pesan-salah">{{ $message }}</p> @enderror
            </form>
        @endif
    </div>
</div>
@endsection
