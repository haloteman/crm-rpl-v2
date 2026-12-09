@extends('layouts.app')
@section('title', 'Manajemen Akun')
@section('heading', 'Manajemen Akun')

@section('content')
{{-- judul + tombol tambah --}}
<div class="kepala-halaman">
    <div>
        <h1 class="judul-halaman">Manajemen akun.</h1>
        <p class="sub-judul">Kelola akun dan akses pengguna internal PT Media Creative.</p>
    </div>
    <button type="button" onclick="bukaPopup('popup-tambah')" class="tombol tombol-utama">
        <x-icon name="user-plus" class="ikon ikon-sedang" /> Tambah Akun
    </button>
</div>

{{-- total akun + info --}}
<div class="baris" style="align-items: stretch; flex-wrap: wrap; gap: 16px;">
    <div class="kartu baris" style="padding: 16px 20px; gap: 16px; min-width: 240px;">
        <div class="ikon-popup latar-lime-muda"><x-icon name="users" /></div>
        <div>
            <div class="teks-kecil teks-redup">Total Akun</div>
            <div class="angka-ringkasan" style="margin-top: 0;">{{ $totalAkun }} <span class="teks-kecil teks-redup" style="font-family: var(--font-biasa); font-weight: 400;">akun</span></div>
        </div>
    </div>
    <div class="kotak-pesan latar-lime-muda" style="flex: 1; margin-bottom: 0;">
        <x-icon name="shield-check" />
        <div>
            <div class="tebal">Hanya untuk Owner dan Super Admin</div>
            <p class="teks-redup" style="font-weight: 400;">Gunakan NIP untuk mengenali akun. Jaga kerahasiaan kredensial pengguna.</p>
        </div>
    </div>
</div>

{{-- daftar pengguna --}}
<section class="kartu jarak-atas-besar">
    <div class="baris-antara" style="padding: 20px 20px 0;">
        <h2 style="font-size: 18px;">Daftar Pengguna</h2>
        <span class="teks-kecil teks-redup">{{ $users->count() }} pengguna ditampilkan</span>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="bar-cari">
        <div class="isian-cari">
            <x-icon name="search" class="ikon ikon-sedang" />
            <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau NIP" class="input">
        </div>
        <select name="role" class="input" style="width: 200px;">
            <option value="">Semua Role</option>
            @foreach ($semuaRole as $role)
                <option value="{{ $role->id }}" @selected(request('role') == $role->id)>{{ $role->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="tombol">Cari</button>
    </form>

    <div class="gulir-samping">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>NIP</th>
                    <th>Role</th>
                    <th>Login Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="tebal">{{ $user->name }}</td>
                        <td>
                            <span class="kode">{{ $user->internalProfile->nip }}</span>
                            <button type="button" onclick="salinTeks(@js($user->internalProfile->nip), this)" class="tombol-salin">
                                <x-icon name="copy" class="ikon ikon-kecil" />
                                <span class="tulisan-salin">Copy NIP</span>
                            </button>
                        </td>
                        <td>
                            <span class="lencana {{ in_array($user->getRoleNames()->first(), ['Owner', 'Super Admin']) ? 'lencana-biru' : 'lencana-abu' }}">{{ $user->getRoleNames()->first() }}</span>
                            @if ($user->designerSkills->isNotEmpty())
                                <div class="teks-kecil teks-redup" style="margin-top: 4px;">{{ $user->designerSkills->pluck('service.name')->implode(', ') }}</div>
                            @endif
                        </td>
                        <td class="teks-redup">{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Belum pernah login' }}</td>
                        <td>
                            <div class="baris teks-kecil" style="gap: 16px;">
                                @if (auth()->user()->canResetPassword($user))
                                    <button type="button" onclick="bukaPopup('popup-reset-{{ $user->id }}')" class="tautan">Reset Password</button>
                                @endif
                                @if (auth()->user()->canDelete($user))
                                    <button type="button" onclick="bukaPopup('popup-hapus-{{ $user->id }}')" class="tautan teks-merah">Hapus Akun</button>
                                @endif
                                @if (! auth()->user()->canResetPassword($user) && ! auth()->user()->canDelete($user))
                                    <span class="teks-redup">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="tabel-kosong">Akun tidak ditemukan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="halaman-nomor">
        <span>Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} akun</span>
        {{ $users->links() }}
    </div>
</section>

<p class="teks-kecil teks-redup jarak-atas">Akun yang sudah dihapus tidak ditampilkan. Password tidak ditampilkan dalam daftar pengguna.</p>

@foreach ($users as $user)
    {{-- popup konfirmasi reset password --}}
    <dialog id="popup-reset-{{ $user->id }}" class="popup">
        <div class="popup-isi">
            <div class="popup-kepala">
                <div class="ikon-popup latar-lime-muda"><x-icon name="key" /></div>
                <button type="button" onclick="tutupPopup('popup-reset-{{ $user->id }}')" aria-label="Tutup" class="tombol-tutup"><x-icon name="x-mark" class="ikon ikon-sedang" /></button>
            </div>

            <h2 style="font-size: 20px;">Reset password akun ini?</h2>
            <p class="teks-kecil teks-redup">Pastikan akun yang dipilih sudah benar sebelum melanjutkan.</p>

                <div class="kotak-abu baris-antara jarak-atas">
                    <div>
                        <div class="tebal">{{ $user->name }}</div>
                        <div class="kode teks-redup">{{ $user->internalProfile->nip }}</div>
                    </div>
                    <span class="teks-kecil teks-redup">{{ $user->getRoleNames()->first() }}</span>
                </div>

            <div class="kotak-pesan latar-lime-muda jarak-atas">
                Password baru dibuat otomatis dan wajib diganti saat login berikutnya.
            </div>

            <form method="POST" action="{{ route('users.reset', $user) }}" class="aksi-form">
                @csrf
                <button type="button" onclick="tutupPopup('popup-reset-{{ $user->id }}')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-utama">Reset Password</button>
            </form>
        </div>
    </dialog>

    {{-- popup konfirmasi hapus akun --}}
    <dialog id="popup-hapus-{{ $user->id }}" class="popup">
        <div class="popup-isi">
            <div class="popup-kepala">
                <div class="ikon-popup latar-merah-muda"><x-icon name="trash" /></div>
                <button type="button" onclick="tutupPopup('popup-hapus-{{ $user->id }}')" aria-label="Tutup" class="tombol-tutup"><x-icon name="x-mark" class="ikon ikon-sedang" /></button>
            </div>

            <h2 style="font-size: 20px;">Hapus akun pengguna?</h2>
            <p class="teks-kecil teks-redup">Pastikan akun yang dipilih sudah benar sebelum melanjutkan.</p>

                <div class="kotak-abu baris-antara jarak-atas">
                    <div>
                        <div class="tebal">{{ $user->name }}</div>
                        <div class="kode teks-redup">{{ $user->internalProfile->nip }}</div>
                    </div>
                    <span class="teks-kecil teks-redup">{{ $user->getRoleNames()->first() }}</span>
                </div>

            <div class="kotak-pesan pesan-gagal jarak-atas">
                <x-icon name="exclamation-circle" />
                <div>
                    <div class="tebal">Pengguna akan kehilangan akses</div>
                    <p>Setelah dihapus, pengguna tidak dapat login dan akun tidak lagi muncul di Daftar Pengguna.</p>
                </div>
            </div>
            <p class="teks-kecil teks-redup">Pilih Batal jika Anda masih ragu atau ingin memeriksa akun kembali.</p>

            <form method="POST" action="{{ route('users.destroy', $user) }}" class="aksi-form">
                @csrf
                <button type="button" onclick="tutupPopup('popup-hapus-{{ $user->id }}')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-bahaya">
                    <x-icon name="trash" class="ikon ikon-kecil" /> Hapus Akun
                </button>
            </form>
        </div>
    </dialog>
@endforeach

{{-- popup tambah akun (dibuka lagi otomatis kalau form gagal disimpan) --}}
<dialog id="popup-tambah" class="popup" @if ($errors->any()) data-buka-otomatis @endif>
    <div class="popup-isi">
        <div class="popup-kepala">
            <div>
                <h2>Tambah Akun</h2>
                <p class="teks-kecil teks-redup">Isi nama dan pilih role (beserta keahlian jika Desainer). NIP serta password sementara akan dibuat otomatis.</p>
            </div>
            <button type="button" onclick="tutupPopup('popup-tambah')" aria-label="Tutup" class="tombol-tutup"><x-icon name="x-mark" class="ikon ikon-sedang" /></button>
        </div>

        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="kelompok-isian">
                <label for="name" class="label">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Dinda Maharani"
                       class="input @error('name') salah @enderror">
                @error('name')
                    <p class="pesan-salah">{{ $message }}</p>
                @else
                    <p class="teks-kecil teks-redup" style="margin-top: 4px;">Gunakan nama lengkap agar akun mudah dikenali.</p>
                @enderror
            </div>

            <div class="kelompok-isian">
                <label for="role_id" class="label">Role</label>
                {{-- kalau role Desainer dipilih, pilihan keahlian ditampilkan --}}
                <select id="role_id" name="role_id" class="input @error('role_id') salah @enderror"
                        onchange="tampilKalauDipilih(this, '{{ $idDesainer }}', 'pilihan-keahlian')">
                    <option value="">Pilih role</option>
                    @foreach ($pilihanRole as $role)
                        <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role_id') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div id="pilihan-keahlian" class="kelompok-isian {{ old('role_id') == $idDesainer ? '' : 'sembunyi' }}">
                <div class="label">Keahlian <span class="teks-opsional">(opsional)</span></div>
                <div class="grid-2" style="gap: 8px;">
                    @foreach ($semuaKeahlian as $kategori)
                        <label class="centang" style="font-size: 14px;">
                            <input type="checkbox" name="keahlian[]" value="{{ $kategori->id }}" @checked(in_array($kategori->id, old('keahlian', [])))>
                            {{ $kategori->name }}
                        </label>
                    @endforeach
                </div>
                @error('keahlian') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="kotak-pesan latar-lime-muda">
                <x-icon name="shield-check" />
                <div>
                    <div class="tebal">NIP dan password dibuat oleh sistem</div>
                    <p class="teks-redup" style="font-weight: 400;">NIP dan password sementara akan muncul setelah akun berhasil dibuat. Anda tidak perlu mengisinya.</p>
                </div>
            </div>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-tambah')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-utama">
                    <x-icon name="user-plus" class="ikon ikon-sedang" /> Tambah Akun
                </button>
            </div>
        </form>
    </div>
</dialog>

{{-- popup NIP + password sementara (tampil sekali, tidak bisa ditutup dengan tombol Esc) --}}
@if (session('kredensial'))
    <dialog id="popup-kredensial" class="popup" data-buka-otomatis oncancel="event.preventDefault()">
        <div class="popup-isi">
            <div class="baris" style="gap: 16px;">
                <div class="ikon-popup latar-hijau-muda"><x-icon name="check" /></div>
                <div>
                    <h2 style="font-size: 20px;">{{ session('kredensial')['judul'] }}</h2>
                    <p class="teks-kecil teks-redup">Serahkan kredensial dengan aman.</p>
                </div>
            </div>

            <div class="kotak-pesan latar-kuning-muda jarak-atas-besar">
                <x-icon name="exclamation-triangle" />
                <div>
                    <div class="tebal">Password sementara hanya tampil satu kali</div>
                    <p style="font-weight: 400;">Salin sekarang. Setelah halaman ini ditinggalkan atau dimuat ulang, password sementara tidak dapat ditampilkan lagi.</p>
                </div>
            </div>

            <div class="teks-kecil teks-redup">NIP</div>
            <div class="kotak-abu baris-antara" style="margin: 4px 0 16px;">
                <span class="kode" style="font-size: 18px;">{{ session('kredensial')['nip'] }}</span>
                <button type="button" onclick="salinTeks(@js(session('kredensial')['nip']), this)" class="tombol-salin">
                                <x-icon name="copy" class="ikon ikon-kecil" />
                                <span class="tulisan-salin">Copy NIP</span>
                            </button>
            </div>

            <div class="teks-kecil teks-redup">Password Sementara</div>
            <div class="kotak-abu baris-antara" style="margin-top: 4px;">
                <span class="kode" style="font-size: 18px;">{{ session('kredensial')['password'] }}</span>
                <button type="button" onclick="salinTeks(@js(session('kredensial')['password']), this)" class="tombol-salin">
                                <x-icon name="copy" class="ikon ikon-kecil" />
                                <span class="tulisan-salin">Copy Password</span>
                            </button>
            </div>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-kredensial')" class="tombol tombol-utama">
                    <x-icon name="check" class="ikon ikon-sedang" /> Selesai
                </button>
            </div>
        </div>
    </dialog>
@endif
@endsection
