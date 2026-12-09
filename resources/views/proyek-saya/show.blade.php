@extends('layouts.app')
@section('title', $project->order->title)
@section('heading', 'Proyek Saya')

@php
    $aktif = ! $project->status->is_final && $project->status->code != 'menunggu_penugasan';
    $daftarTahap = ['Konsep dan sketsa awal', 'Pengembangan visual', 'Penataan layout', 'Finalisasi desain', 'Hasil akhir'];
@endphp

@section('content')
<p class="teks-kecil">
    <a href="{{ route('proyek-saya.index') }}" class="tautan">Proyek Saya</a>
    / <span class="kode">{{ $project->order->order_code }}</span>
</p>

@error('status') <p class="kotak-pesan pesan-gagal jarak-atas">{{ $message }}</p> @enderror

<div class="kepala-halaman jarak-atas">
    <div>
        <div class="baris" style="gap: 8px; flex-wrap: wrap;">
            <span class="lencana lencana-biru">{{ $project->status->label }}</span>
            <span class="lencana lencana-abu">{{ $project->order->service->name }}</span>
        </div>
        <h1 class="judul-halaman" style="margin-top: 8px;">{{ $project->order->title }}</h1>
    </div>
    <div class="baris" style="gap: 8px; flex-wrap: wrap;">
        @can('progress.update')
            @if ($aktif)
                <button type="button" onclick="bukaPopup('popup-progres')" class="tombol tombol-utama">Perbarui Progres</button>
            @endif
            @if ($project->bolehPindahKe('revisi'))
                <button type="button" onclick="bukaPopup('popup-revisi')" class="tombol">Tandai Revisi</button>
            @endif
            @if ($project->bolehPindahKe('selesai'))
                <button type="button" onclick="bukaPopup('popup-selesai')" class="tombol tombol-gelap">Tandai Selesai</button>
            @endif
        @endcan
        @if ($project->chat)
            <a href="{{ route('chat.show', $project->chat) }}" class="tombol">Buka Chat</a>
        @endif
    </div>
</div>

@include('pemantauan.rincian')

<p class="kotak-pesan latar-lime-muda jarak-atas-besar" style="font-weight: 400;">Harga dan pembayaran tidak ditampilkan untuk desainer.</p>

@can('progress.update')
    {{-- popup perbarui progres (dibuka lagi otomatis kalau gagal disimpan) --}}
    <dialog id="popup-progres" class="popup" @if ($errors->hasAny(['stage', 'percentage', 'lampiran_file', 'lampiran_link'])) data-buka-otomatis @endif>
        <form method="POST" action="{{ route('proyek-saya.progres', $project) }}" enctype="multipart/form-data" class="popup-isi">
            @csrf
            <p class="label-atas">Perbarui progres</p>
            <h2 style="font-size: 20px;">{{ $project->order->order_code }} · {{ $project->order->title }}</h2>
            <p class="kotak-pesan latar-lime-muda teks-kecil jarak-atas" style="font-weight: 400;">Pembaruan ini langsung terlihat di tracking customer.</p>

            <div class="kelompok-isian">
                <label for="stage" class="label">Tahap pengerjaan</label>
                <input type="text" id="stage" name="stage" value="{{ old('stage') }}" class="input">
                {{-- klik salah satu tahap untuk mengisi kolom di atas --}}
                <div class="baris" style="gap: 8px; flex-wrap: wrap; margin-top: 8px;">
                    @foreach ($daftarTahap as $tahap)
                        <button type="button" onclick="pilihTahap(this)" class="pil-filter {{ old('stage') === $tahap ? 'aktif' : '' }}" style="font-size: 12px;">{{ $tahap }}</button>
                    @endforeach
                </div>
                @error('stage') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="kelompok-isian">
                <label for="percentage" class="label">Persentase progres</label>
                {{-- penggeser dan kotak angka saling mengikuti --}}
                <div class="baris">
                    <input type="range" id="geser-persen" min="0" max="100" value="{{ old('percentage', $project->progress_percentage) }}"
                           oninput="document.getElementById('percentage').value = this.value" style="flex: 1; accent-color: var(--ungu);">
                    <input type="number" id="percentage" name="percentage" min="0" max="100" value="{{ old('percentage', $project->progress_percentage) }}"
                           oninput="document.getElementById('geser-persen').value = this.value" class="input" style="width: 96px;">
                    <span>%</span>
                </div>
                @error('percentage') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="kelompok-isian">
                <label for="note_progres" class="label">Catatan <span class="teks-opsional">(opsional)</span></label>
                <textarea id="note_progres" name="note" rows="3" class="input">{{ old('note') }}</textarea>
            </div>

            <div class="kelompok-isian">
                <label for="lampiran_file" class="label">Lampiran <span class="teks-opsional">(opsional, JPG/PNG/PDF maks. 10 MB)</span></label>
                <input type="file" id="lampiran_file" name="lampiran_file" accept=".jpg,.jpeg,.png,.pdf" class="input">
                @error('lampiran_file') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="kelompok-isian">
                <label for="lampiran_link" class="label">Atau tempel tautan hasil</label>
                <input type="url" id="lampiran_link" name="lampiran_link" value="{{ old('lampiran_link') }}" placeholder="https://drive.google.com/..." class="input">
                <p class="teks-kecil teks-redup" style="margin-top: 4px;">Untuk file besar seperti video, unggah ke penyimpanan lain lalu tempel tautannya di sini.</p>
                @error('lampiran_link') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-progres')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-gelap">Simpan pembaruan</button>
            </div>
        </form>
    </dialog>

    {{-- popup tandai revisi --}}
    <dialog id="popup-revisi" class="popup">
        <form method="POST" action="{{ route('proyek-saya.revisi', $project) }}" class="popup-isi">
            @csrf
            <p class="label-atas">Tandai revisi</p>
            <h2 style="font-size: 20px;">{{ $project->order->title }}</h2>
            <p class="teks-kecil jarak-atas">Tandai kalau customer meminta perbaikan. Cek lagi ketentuan revisi yang disepakati.</p>

            <div class="kelompok-isian jarak-atas">
                <label for="note_revisi" class="label">Permintaan revisi <span class="teks-opsional">(opsional)</span></label>
                <textarea id="note_revisi" name="note" rows="3" class="input"></textarea>
            </div>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-revisi')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-gelap">Tandai Revisi</button>
            </div>
        </form>
    </dialog>

    {{-- popup tandai selesai --}}
    <dialog id="popup-selesai" class="popup">
        <form method="POST" action="{{ route('proyek-saya.selesai', $project) }}" class="popup-isi">
            @csrf
            <p class="label-atas">Tandai selesai</p>
            <h2 style="font-size: 20px;">{{ $project->order->title }}</h2>
            <p class="kotak-pesan latar-kuning-muda teks-kecil jarak-atas" style="color: var(--tinta);">
                Lampiran pada pembaruan progres terakhir akan jadi hasil akhir untuk customer. Setelah selesai, progres tidak bisa diperbarui lagi.
            </p>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-selesai')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-gelap">Tandai Selesai</button>
            </div>
        </form>
    </dialog>
@endcan
@endsection
