@extends('layouts.base')
@section('title', 'Ubah Password')

@section('body')
@php $wajibGanti = (bool) auth()->user()->internalProfile?->must_change_password; @endphp

{{-- bar atas --}}
<header class="navbar">
    <div class="wadah navbar-isi">
        <x-logo />
        <span class="lencana lencana-gelap">CRM Internal</span>
        <div class="navbar-kanan tetap-tampil">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="tombol tombol-kecil">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="wadah halaman-password">
    {{-- teks kiri --}}
    <div>
        <p class="label-atas">{{ $wajibGanti ? 'Login pertama' : 'Keamanan akun' }}</p>
        <h1 class="judul-halaman jarak-atas">
            @if ($wajibGanti)
                Buat password <span class="sorot">milik Anda</span> sendiri.
            @else
                Ubah <span class="sorot">password</span> Anda.
            @endif
        </h1>

        @if ($wajibGanti)
            <p class="jarak-atas-besar teks-redup">Password awal dibuat otomatis oleh sistem dan diketahui Super Admin. Ganti sekarang agar hanya Anda yang tahu.</p>
            <ol class="langkah jarak-atas-besar">
                <li>
                    <span class="bulatan bulatan-lime">1</span>
                    <div><div class="tebal">Masuk dengan NIP</div><p class="teks-kecil teks-redup">Sudah berhasil.</p></div>
                </li>
                <li>
                    <span class="bulatan bulatan-kuning">2</span>
                    <div><div class="tebal">Ganti password awal</div><p class="teks-kecil teks-redup">Wajib sebelum membuka fitur lain.</p></div>
                </li>
                <li>
                    <span class="bulatan">3</span>
                    <div><div class="tebal">Mulai bekerja</div><p class="teks-kecil teks-redup">Anda diarahkan ke dashboard sesuai role.</p></div>
                </li>
            </ol>
        @else
            <p class="jarak-atas-besar teks-redup">Masukkan password lama, lalu buat password baru yang hanya Anda yang tahu.</p>
        @endif
    </div>

    {{-- kartu form --}}
    <div class="kartu kartu-isi">
        <h2>{{ $wajibGanti ? 'Ganti password awal' : 'Ubah Password' }}</h2>

        @if ($wajibGanti)
            <div class="kotak-pesan pesan-peringatan jarak-atas">
                <x-icon name="info" />
                <p>Kamu masih pakai password sementara. Ganti dulu sebelum lanjut.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" novalidate class="jarak-atas">
            @csrf

            <div class="kelompok-isian">
                <label for="password_lama" class="label">Password Lama</label>
                <input id="password_lama" name="password_lama" type="password" autocomplete="current-password"
                       placeholder="Masukkan password lama"
                       class="input input-password @error('password_lama') salah @enderror">
                @error('password_lama') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="kelompok-isian">
                <label for="password_baru" class="label">Password Baru</label>
                <input id="password_baru" name="password_baru" type="password" autocomplete="new-password"
                       placeholder="Masukkan password baru"
                       class="input input-password @error('password_baru') salah @enderror">
                @error('password_baru') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="kelompok-isian">
                <label for="password_baru_confirmation" class="label">Konfirmasi Password Baru</label>
                <input id="password_baru_confirmation" name="password_baru_confirmation" type="password" autocomplete="new-password"
                       placeholder="Ulangi password baru" class="input input-password">
            </div>

            <label class="centang teks-redup">
                <input type="checkbox" onclick="lihatPassword(this)">
                Tampilkan password
            </label>

            <button type="submit" class="tombol tombol-utama tombol-besar tombol-penuh jarak-atas-besar">{{ $wajibGanti ? 'Simpan dan masuk ke dashboard' : 'Simpan' }}</button>
        </form>

        @unless ($wajibGanti)
            <a href="{{ route('beranda') }}" class="tautan-kembali">Kembali</a>
        @endunless
    </div>
</main>
@endsection
