@extends('layouts.app')
@section('title', 'Ajukan Pesanan')
@section('heading', 'Ajukan Pesanan')

@section('content')
<a href="{{ route('website.layanan.show', $layanan->slug) }}" class="tautan-balik">
    <x-icon name="arrow-left" class="ikon ikon-kecil" /> Kembali ke layanan
</a>

<div class="kepala-halaman">
    <div>
        <p class="label-atas">Ajukan Pesanan</p>
        <h1 class="judul-halaman">Ajukan Pesanan {{ $layanan->name }}</h1>
        <p class="sub-judul">Harga akhir ditetapkan Owner setelah konsultasi lewat WhatsApp.</p>
    </div>
</div>

@if ($pesananAsal)
    <p class="kotak-pesan pesan-sukses kartu-sempit">
        <span>Disalin dari pesanan <span class="kode tebal">{{ $pesananAsal->order_code }}</span>. Periksa lagi kebutuhan dan tenggatnya sebelum diajukan.</span>
    </p>
@endif

<form method="POST" action="{{ route('pesanan.store', $layanan->slug) }}" enctype="multipart/form-data" class="kartu kartu-isi kartu-sempit">
    @csrf
    @if ($pesananAsal)
        <input type="hidden" name="reorder_from_id" value="{{ $pesananAsal->id }}">
    @endif

    <div class="kotak-abu grid-2" style="gap: 16px; margin-bottom: 20px; font-size: 14px;">
        <div>
            <div class="teks-kecil teks-redup">Nama</div>
            <div class="tebal">{{ $user->name }}</div>
        </div>
        <div>
            <div class="teks-kecil teks-redup">Nomor HP</div>
            <div class="tebal">{{ $user->customerProfile->phone }}</div>
        </div>
        <a href="{{ route('profil.edit') }}" class="tautan teks-kecil">Ubah data diri di profil</a>
    </div>

    <div class="kelompok-isian">
        <label for="title" class="label">Judul Proyek</label>
        <input id="title" name="title" type="text" value="{{ old('title', $pesananAsal?->title) }}"
               class="input @error('title') salah @enderror">
        @error('title') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <div class="kelompok-isian">
        <label for="description" class="label">Deskripsi Kebutuhan</label>
        <textarea id="description" name="description" rows="5" class="input @error('description') salah @enderror">{{ old('description', $pesananAsal?->description) }}</textarea>
        @error('description') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    {{-- kolom tambahan sesuai jenis layanan --}}
    @foreach ($layanan->extra_field_schema ?? [] as $kolom)
        <div class="kelompok-isian">
            <label for="extra_{{ $kolom['key'] }}" class="label">{{ $kolom['label'] }} <span class="teks-opsional">(opsional)</span></label>
            <input id="extra_{{ $kolom['key'] }}" name="extra[{{ $kolom['key'] }}]" type="text"
                   value="{{ old('extra.'.$kolom['key'], $pesananAsal?->extra_fields[$kolom['key']] ?? '') }}" class="input">
            @error('extra.'.$kolom['key']) <p class="pesan-salah">{{ $message }}</p> @enderror
        </div>
    @endforeach

    <div class="kelompok-isian">
        <label for="referensi_file" class="label">File Referensi <span class="teks-opsional">(opsional, JPG/PNG/PDF maks. 10 MB)</span></label>
        <input id="referensi_file" name="referensi_file" type="file" accept=".jpg,.jpeg,.png,.pdf" class="input @error('referensi_file') salah @enderror">
        @error('referensi_file') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    <div class="kelompok-isian">
        <label for="referensi_link" class="label">Tautan Referensi <span class="teks-opsional">(opsional)</span></label>
        <input id="referensi_link" name="referensi_link" type="url" value="{{ old('referensi_link') }}" placeholder="https://"
               class="input @error('referensi_link') salah @enderror">
        @error('referensi_link') <p class="pesan-salah">{{ $message }}</p> @enderror
    </div>

    @php
        // daftar minggu + status kapasitas, dipakai JS untuk memberi peringatan sesuai tenggat yang dipilih
        $daftarMinggu = collect($kapasitasMinggu)->map(fn ($minggu) => [
            'awal' => $minggu['awal_minggu']->toDateString(),
            'akhir' => $minggu['akhir_minggu']->toDateString(),
            'status' => $minggu['status'],
            'label' => $minggu['awal_minggu']->translatedFormat('d M').'–'.$minggu['akhir_minggu']->translatedFormat('d M'),
        ]);
    @endphp
    <script>
        const daftarMinggu = @json($daftarMinggu);
    </script>

    <div class="grid-2" style="gap: 16px; align-items: start;">
        <div class="kelompok-isian">
            <label for="expected_deadline" class="label">Tenggat yang Diharapkan</label>
            <input id="expected_deadline" name="expected_deadline" type="date" value="{{ old('expected_deadline') }}"
                   oninput="cekKapasitas(this, daftarMinggu)" class="input @error('expected_deadline') salah @enderror">
            @error('expected_deadline') <p class="pesan-salah">{{ $message }}</p> @enderror
            <p id="peringatan-kapasitas" class="kotak-pesan latar-kuning-muda teks-kecil sembunyi" style="margin: 8px 0 0; color: var(--tinta);">
                <span>Minggu <span id="minggu-label"></span> <b id="minggu-status"></b>. Pesanan tetap bisa diajukan, tapi bisa saja ditolak. Pertimbangkan tenggat yang lebih longgar.</span>
            </p>
        </div>
        <div class="kelompok-isian">
            <label for="budget_estimate" class="label">Perkiraan Anggaran <span class="teks-opsional">(opsional)</span></label>
            <input id="budget_estimate" name="budget_estimate" type="number" min="0" value="{{ old('budget_estimate', $pesananAsal?->budget_estimate) }}" class="input @error('budget_estimate') salah @enderror">
            @error('budget_estimate')
                <p class="pesan-salah">{{ $message }}</p>
            @else
                <p class="teks-kecil teks-redup" style="margin-top: 4px;">Bukan harga final.</p>
            @enderror
        </div>
    </div>

    <div class="aksi-form">
        <a href="{{ route('website.layanan.show', $layanan->slug) }}" class="tombol">Batal</a>
        <button type="submit" class="tombol tombol-utama">Ajukan Pesanan</button>
    </div>
</form>
@endsection
