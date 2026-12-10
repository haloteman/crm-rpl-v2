@extends('layouts.app')
@section('title', 'User Management')
@section('heading', 'User Management')

@section('content')
@php
    $saya = auth()->user();
    $kredensial = session('kredensial');
    $dialogAwal = $kredensial ? 'kredensial' : ($errors->any() ? 'tambah' : null);

    // matriks hak akses (hanya-baca), dikelompokkan per modul
    $peranMatriks = \App\Models\Role::with('permissions')->orderBy('id')->get();
    $semuaIzin = \Spatie\Permission\Models\Permission::orderBy('id')->get();
    $deskripsi = [
        'user.view' => 'Lihat daftar akun internal', 'user.create' => 'Buat akun, NIP, dan password otomatis', 'user.reset-password' => 'Reset password pengguna internal',
        'user.delete' => 'Hapus akun (soft delete)', 'user.skills' => 'Kelola keahlian Desainer', 'role.manage' => 'Atur role dan hak akses',
        'customer.view' => 'Lihat data pelanggan dan lead', 'customer.manage' => 'Kelola data pelanggan', 'password.change' => 'Ubah password sendiri',
        'service.manage' => 'Kelola katalog layanan', 'order.view' => 'Lihat seluruh pesanan', 'order.cancel' => 'Batalkan pesanan sebelum DP diterima',
        'order.create-for' => 'Buat pesanan atas nama pelanggan', 'consult.note' => 'Catat hasil konsultasi dan ketentuan revisi', 'order.assigned' => 'Lihat proyek yang ditugaskan kepada saya',
        'order.own' => 'Pesanan dan tracking milik sendiri', 'project.assign' => 'Penugasan proyek ke Desainer', 'progress.update' => 'Update progres dan file bukti',
        'price.set' => 'Tetapkan harga akhir pesanan', 'payment.status' => 'Lihat harga akhir dan status bayar', 'revenue.manage' => 'Catat DP, pelunasan, pembagian', 'revenue.view' => 'Riwayat pendapatan lengkap',
        'marketing.view' => 'Lihat segmentasi RFM', 'marketing.send' => 'Siapkan dan kirim promo (wa.me)', 'dashboard.view' => 'Dashboard sesuai role',
    ];
    $modul = [
        'Modul 1 · Pengguna dan akses' => ['user.', 'role.', 'customer.', 'password.'],
        'Modul 2 · Layanan dan proyek' => ['service.', 'order.', 'consult.', 'project.', 'progress.'],
        'Modul 3 · Transaksi' => ['price.', 'payment.', 'revenue.'],
        'Modul 4 · Marketing' => ['marketing.'],
        'Modul 5 · Dashboard' => ['dashboard.'],
    ];
    $kelompok = $semuaIzin->groupBy(function ($izin) use ($modul) {
        foreach ($modul as $nama => $awalan) { foreach ($awalan as $a) { if (str_starts_with($izin->name, $a)) return $nama; } }
        return 'Lainnya';
    });
    $warnaRole = ['Owner' => 'badge-sun', 'Super Admin' => 'badge-blue', 'Admin' => 'badge-tint', 'Kepala Staf Desainer' => 'badge-pink', 'Desainer' => 'badge-sky', 'Customer' => 'badge-gray'];
@endphp
<div x-data="{ dialog: @js($dialogAwal), tab: 'akun' }">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <p class="eyebrow">User Management</p>
            <h1 class="page-title mt-1">Akun dan hak akses.</h1>
            <p class="page-sub max-w-xl">Kelola akun pengguna internal dan lihat apa saja yang boleh dilakukan setiap role.</p>
        </div>
        @can('user.create') <button type="button" @click="dialog = 'tambah'" class="btn-primary self-start"><x-icon name="user-plus" class="size-5" /> Tambah akun</button> @endcan
    </div>

    <div class="mt-5 flex flex-wrap gap-2">
        <button type="button" @click="tab = 'akun'" class="btn-outline py-2" :class="tab === 'akun' && 'bg-ink! text-white shadow-[3px_3px_0_0_var(--color-violet)]!'"><x-icon name="customer" class="size-4" /> Akun Pengguna</button>
        <button type="button" @click="tab = 'role'" class="btn-outline py-2" :class="tab === 'role' && 'bg-ink! text-white shadow-[3px_3px_0_0_var(--color-violet)]!'"><x-icon name="shield-check" class="size-4" /> Role dan Hak Akses</button>
    </div>

    {{-- ===== tab akun ===== --}}
    <div x-show="tab === 'akun'">
        <form method="GET" action="{{ route('users.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row">
            @if (request('role')) <input type="hidden" name="role" value="{{ request('role') }}"> @endif
            <div class="relative flex-1 sm:max-w-sm">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
                <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau NIP" class="field pl-10">
            </div>
            <button type="submit" class="btn-outline">Cari</button>
        </form>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('users.index', ['cari' => request('cari')]) }}" class="chip {{ request('role') ? '' : 'chip-active' }}">Semua <span class="rounded-full bg-canvas px-1.5 text-[11px] text-ink">{{ $totalAkun }}</span></a>
            @foreach ($semuaRole as $role)
                <a href="{{ route('users.index', ['role' => $role->id, 'cari' => request('cari')]) }}" class="chip {{ (string) request('role') === (string) $role->id ? 'chip-active' : '' }}">{{ $role->name }} <span class="rounded-full bg-canvas px-1.5 text-[11px] text-ink">{{ \App\Models\User::role($role->name)->count() }}</span></a>
            @endforeach
        </div>

        <section class="card mt-4">
            <div class="overflow-x-auto">
                <table class="block w-full min-w-[900px] text-left text-sm md:table">
                    <thead class="table-head"><tr>
                        <th class="px-5 py-3 font-medium">Pengguna</th><th class="px-5 py-3 font-medium">NIP</th><th class="px-5 py-3 font-medium">Role</th><th class="px-5 py-3 font-medium">Status</th><th class="px-5 py-3 font-medium">Keahlian</th><th class="px-5 py-3 font-medium">Aksi</th>
                    </tr></thead>
                    <tbody class="block md:table-row-group">
                        @forelse ($users as $user)
                            @php
                                $namaRole = $user->getRoleNames()->first();
                                $inisial = collect(explode(' ', $user->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
                                $belumGanti = (bool) $user->internalProfile?->must_change_password;
                                $bolehReset = $saya->canResetPassword($user);
                                $bolehHapus = $saya->canDelete($user);
                            @endphp
                            <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                                <td class="block md:table-cell md:px-5 md:py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs font-bold">{{ $inisial }}</span>
                                        <div>
                                            <div class="font-bold">{{ $user->name }} @if ($user->id === $saya->id) <span class="tag ml-1">Anda</span> @endif</div>
                                            <div class="text-xs text-slate-500">Login terakhir: {{ $user->last_login_at ? $user->last_login_at->translatedFormat('d M, H:i') : 'Belum pernah' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="block py-1 md:table-cell md:px-5 md:py-3">
                                    <span class="inline-flex items-center gap-2" x-data="{ ok: false }">
                                        <span class="font-mono text-[13px] font-semibold">{{ $user->internalProfile->nip }}</span>
                                        <button type="button" @click="copyText('{{ $user->internalProfile->nip }}'); ok = true; setTimeout(() => ok = false, 1500)" class="copy-chip"><x-icon name="copy" class="size-4" /><span x-text="ok ? 'Tersalin' : 'Salin'">Salin</span></button>
                                    </span>
                                </td>
                                <td class="block py-1 md:table-cell md:px-5 md:py-3"><span class="badge {{ $warnaRole[$namaRole] ?? 'badge-gray' }}">{{ $namaRole }}</span></td>
                                <td class="block py-1 md:table-cell md:px-5 md:py-3">
                                    @if ($belumGanti) <span class="badge badge-amber"><span class="size-1.5 rounded-full bg-ink"></span>Belum ganti password</span>
                                    @else <span class="badge badge-tint"><span class="size-1.5 rounded-full bg-ink"></span>Aktif</span> @endif
                                </td>
                                <td class="block py-1 md:table-cell md:px-5 md:py-3">
                                    <div class="flex flex-wrap gap-1.5">@forelse ($user->designerSkills as $skill) <span class="tag">{{ $skill->service?->name }}</span> @empty <span class="text-slate-400">—</span> @endforelse</div>
                                </td>
                                <td class="block py-1 md:table-cell md:px-5 md:py-3">
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="dialog = 'detail-{{ $user->id }}'" title="Detail" aria-label="Detail" class="flex size-9 items-center justify-center rounded-lg border-2 border-ink bg-white hover:bg-lime"><x-icon name="eye" class="size-4" /></button>
                                        @if ($bolehReset) <button type="button" @click="dialog = 'reset-{{ $user->id }}'" title="Reset password" aria-label="Reset password" class="flex size-9 items-center justify-center rounded-lg border-2 border-ink bg-white hover:bg-lime"><x-icon name="key" class="size-4" /></button> @endif
                                        @if ($bolehHapus) <button type="button" @click="dialog = 'hapus-{{ $user->id }}'" title="Hapus akun" aria-label="Hapus akun" class="flex size-9 items-center justify-center rounded-lg border-2 border-ink bg-white text-lost hover:bg-lost-tint"><x-icon name="trash" class="size-4" /></button> @endif
                                        @if (! $bolehReset && ! $bolehHapus && $namaRole === 'Owner') <span class="tag border-dashed"><x-icon name="lock" class="mr-1 size-3" /> Dilindungi</span> @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="block border-t md:table-row"><td colspan="6" class="block px-5 py-10 text-center text-slate-500 md:table-cell">Akun tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex flex-col gap-3 border-t px-5 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <span>Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} akun · Akun yang dihapus disembunyikan (soft delete) dan riwayatnya tetap tersimpan.</span>
                <div>{{ $users->links() }}</div>
            </div>
        </section>
    </div>

    {{-- ===== tab role dan hak akses ===== --}}
    <div x-show="tab === 'role'" x-cloak>
        <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
            <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
            <p>Dikelola dengan <strong>Spatie Laravel Permission</strong>. {{ $peranMatriks->count() }} role, {{ $semuaIzin->count() }} permission, guard web. Centang berarti role memiliki permission tersebut.</p>
        </div>
        <section class="card mt-4">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-sm">
                    <thead class="bg-thead">
                        <tr>
                            <th class="px-5 py-4 text-[11px] font-bold uppercase tracking-[0.1em]">Permission</th>
                            @foreach ($peranMatriks as $role)
                                <th class="px-3 py-4 text-center"><span class="badge {{ $warnaRole[$role->name] ?? 'badge-gray' }}">{{ $role->name }}</span><div class="mt-1 text-[11px] font-normal text-slate-500">{{ $role->permissions->count() }} permission</div></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kelompok as $namaModul => $daftarIzin)
                            <tr class="bg-[#e4e0f8]"><td colspan="{{ $peranMatriks->count() + 1 }}" class="px-5 py-2 text-[11px] font-bold uppercase tracking-[0.1em]">{{ $namaModul }}</td></tr>
                            @foreach ($daftarIzin as $izin)
                                <tr class="border-t border-line">
                                    <td class="px-5 py-3"><div class="font-mono text-[13px] font-semibold">{{ $izin->name }}</div><div class="text-xs text-slate-500">{{ $deskripsi[$izin->name] ?? '' }}</div></td>
                                    @foreach ($peranMatriks as $role)
                                        <td class="px-3 py-3 text-center">
                                            @if ($role->permissions->contains('id', $izin->id))
                                                <span class="inline-flex size-7 items-center justify-center rounded-lg border-2 border-ink bg-lime"><x-icon name="check" class="size-4" /></span>
                                            @else
                                                <span class="inline-flex size-7 items-center justify-center rounded-lg border-2 border-line bg-white text-slate-400">–</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- ===== dialog ===== --}}
    @can('user.create')
    <x-dialog name="tambah" title="Tambah akun internal" eyebrow="User Management" size="max-w-xl">
        <form method="POST" action="{{ route('users.store') }}" x-data="{ role: '{{ old('role_id') }}' }">
            @csrf
            <div class="space-y-4 px-5 py-5 sm:px-6">
                <div>
                    <label for="name" class="label">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Bima Prakoso" class="field mt-1.5 @error('name') border-lost @enderror">
                    @error('name') <p class="err">{{ $message }}</p> @enderror
                </div>
                <fieldset>
                    <legend class="label">Role</legend>
                    <div class="mt-1.5 grid gap-2 sm:grid-cols-3">
                        @foreach ($pilihanRole as $role)
                            <label class="cursor-pointer rounded-xl border-2 border-ink bg-white p-3 has-[input:checked]:bg-lime has-[input:checked]:shadow-hard-sm">
                                <input type="radio" name="role_id" value="{{ $role->id }}" x-model="role" class="sr-only" @checked((string) old('role_id') === (string) $role->id)>
                                <span class="block text-sm font-bold leading-tight">{{ $role->name }}</span>
                                <span class="mt-0.5 block text-xs text-slate-600">{{ ['Admin' => 'Pelanggan, katalog, marketing', 'Kepala Staf Desainer' => 'Membagi proyek', 'Desainer' => 'Mengerjakan proyek'][$role->name] ?? '' }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('role_id') <p class="err">{{ $message }}</p> @enderror
                </fieldset>
                <div x-show="role == '{{ $idDesainer }}'" x-cloak>
                    <div class="label">Keahlian Desainer <span class="tag ml-1">Opsional</span></div>
                    <div class="mt-1.5 flex flex-wrap gap-2">
                        @foreach ($semuaKeahlian as $layanan)
                            <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white"><input type="checkbox" name="keahlian[]" value="{{ $layanan->id }}" class="sr-only" @checked(in_array($layanan->id, old('keahlian', [])))> {{ $layanan->name }}</label>
                        @endforeach
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Dipakai Kepala Staf Desainer untuk membagi proyek sesuai keahlian.</p>
                    @error('keahlian') <p class="err">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm"><x-icon name="check-circle" class="mt-0.5 size-5 shrink-0" /> NIP dan password awal dibuat otomatis oleh sistem, lalu ditampilkan satu kali.</div>
            </div>
            <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Batal</button><button type="submit" class="btn-primary">Buat akun</button></div>
        </form>
    </x-dialog>
    @endcan

    @if ($kredensial)
    <x-dialog name="kredensial" :title="'NIP dan password awal'" :eyebrow="$kredensial['judul']" size="max-w-md" :persistent="true">
        <div class="space-y-4 px-5 py-5 sm:px-6">
            <p class="text-sm">Serahkan kredensial ini kepada pengguna yang bersangkutan.</p>
            <dl class="divide-y divide-line rounded-xl border-2 border-ink bg-canvas text-sm">
                @foreach ([['NIP', $kredensial['nip']], ['Password', $kredensial['password']]] as [$label, $nilai])
                    <div class="flex items-center justify-between gap-3 px-4 py-3" x-data="{ ok: false }">
                        <dt class="w-20 text-xs text-slate-500">{{ $label }}</dt>
                        <dd class="flex-1 font-mono text-lg font-bold">{{ $nilai }}</dd>
                        <button type="button" @click="copyText(@js($nilai)); ok = true; setTimeout(() => ok = false, 1500)" class="btn-outline px-3 py-1.5 text-xs"><x-icon name="copy" class="size-4" /><span x-text="ok ? 'Tersalin' : 'Salin'">Salin</span></button>
                    </div>
                @endforeach
            </dl>
            <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm"><x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" /><p><strong>Password hanya tampil satu kali.</strong> Setelah jendela ini ditutup, password tidak dapat dilihat lagi. Pengguna wajib menggantinya saat login pertama.</p></div>
        </div>
        <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6" x-data="{ ok: false }">
            <button type="button" @click="copyText(@js('NIP: '.$kredensial['nip'].' | Password: '.$kredensial['password'])); ok = true; setTimeout(() => ok = false, 1500)" class="btn-outline"><span x-text="ok ? 'Tersalin' : 'Salin semua'">Salin semua</span></button>
            <button type="button" @click="dialog = null" class="btn-primary">Sudah diserahkan, tutup</button>
        </div>
    </x-dialog>
    @endif

    @foreach ($users as $user)
        @php $namaRole = $user->getRoleNames()->first(); @endphp
        <x-dialog name="detail-{{ $user->id }}" :title="$user->name" :eyebrow="$namaRole" size="max-w-md">
            <div class="space-y-4 px-5 py-5 sm:px-6">
                <dl class="grid grid-cols-[110px_1fr] gap-y-2 text-sm">
                    <dt class="text-slate-500">NIP</dt><dd class="font-mono font-bold">{{ $user->internalProfile->nip }}</dd>
                    <dt class="text-slate-500">Status</dt><dd class="font-semibold">{{ $user->internalProfile->must_change_password ? 'Belum ganti password' : 'Aktif' }}</dd>
                    <dt class="text-slate-500">Dibuat pada</dt><dd class="font-semibold">{{ $user->created_at->translatedFormat('d M Y') }}</dd>
                    <dt class="text-slate-500">Login terakhir</dt><dd class="font-semibold">{{ $user->last_login_at ? $user->last_login_at->translatedFormat('d M Y, H:i') : 'Belum pernah' }}</dd>
                </dl>
                @if ($namaRole === 'Desainer')
                    <div><div class="label">Keahlian Desainer</div><div class="mt-1.5 flex flex-wrap gap-1.5">@forelse ($user->designerSkills as $skill) <span class="tag">{{ $skill->service?->name }}</span> @empty <span class="text-sm text-slate-500">Belum ada keahlian tercatat.</span> @endforelse</div><p class="mt-2 text-xs text-slate-500">Keahlian dipakai pada penugasan proyek di Modul 2.</p></div>
                @endif
            </div>
            <div class="flex justify-end border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-primary">Selesai</button></div>
        </x-dialog>

        @if ($saya->canResetPassword($user))
        <x-dialog name="reset-{{ $user->id }}" title="Reset password?" :eyebrow="$user->name" size="max-w-md">
            <form method="POST" action="{{ route('users.reset', $user) }}">
                @csrf
                <div class="px-5 py-5 sm:px-6"><p class="text-sm">Sistem membuat password sementara baru untuk <strong>{{ $user->name }}</strong>. Password lama tidak berlaku lagi dan pengguna wajib menggantinya saat login berikutnya.</p></div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Batal</button><button type="submit" class="btn-dark">Reset password</button></div>
            </form>
        </x-dialog>
        @endif

        @if ($saya->canDelete($user))
        <x-dialog name="hapus-{{ $user->id }}" title="Hapus akun?" :eyebrow="$user->name" size="max-w-md">
            <form method="POST" action="{{ route('users.destroy', $user) }}">
                @csrf
                <div class="px-5 py-5 sm:px-6"><div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm"><x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" /><p>Akun <strong>{{ $user->name }}</strong> akan disembunyikan dan tidak bisa login lagi. Riwayatnya tetap tersimpan (soft delete).</p></div></div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Batal</button><button type="submit" class="btn-danger">Ya, hapus akun</button></div>
            </form>
        </x-dialog>
        @endif
    @endforeach
</div>
@endsection