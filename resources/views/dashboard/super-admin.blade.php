@php
    $warna = [
        'Owner' => 'bg-violet text-white', 'Super Admin' => 'bg-ink text-white', 'Admin' => 'bg-sun',
        'Kepala Staf Desainer' => 'bg-lime', 'Desainer' => 'bg-coral', 'Customer' => 'bg-white',
    ];
    $ikon = ['Owner' => 'store', 'Super Admin' => 'shield-check', 'Admin' => 'user-cog', 'Kepala Staf Desainer' => 'star', 'Desainer' => 'shapes', 'Customer' => 'customer'];
    $total = max(1, $d['perRole']->sum());
    $maks = max(1, $d['perRole']->max());
@endphp

<x-dash.header eyebrow="Dashboard Akun" peran="Super Admin">
    <a href="{{ route('users.index') }}" class="btn-primary"><x-icon name="user-cog" class="size-4" /> Kelola akun</a>
</x-dash.header>

<x-angka class="mt-6" :items="[
    ['label' => 'Total akun', 'nilai' => $d['total'], 'sub' => ($d['total'] - $d['perRole']['Customer']).' internal · '.$d['perRole']['Customer'].' pelanggan', 'warna' => 'ink', 'href' => route('users.index')],
    ['label' => 'Akun aktif', 'nilai' => $d['aktif'], 'sub' => round($d['aktif'] / max(1, $d['total']) * 100).'% dari semua akun'],
    ['label' => 'Akun nonaktif', 'nilai' => $d['nonaktif'], 'sub' => 'tidak bisa masuk', 'warna' => $d['nonaktif'] ? 'sun' : 'white'],
    ['label' => 'Akun baru bulan ini', 'nilai' => $d['baruBulanIni'], 'sub' => now()->translatedFormat('F Y'), 'warna' => 'lime'],
]" />

<div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="min-w-0 space-y-5">
        <x-dash.panel judul="Jumlah akun per role" :href="route('users.index')" link="Kelola akun" isi="">
            <div class="divide-y divide-line">
                @foreach ($d['perRole'] as $role => $n)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border-2 border-ink {{ $warna[$role] }}"><x-icon :name="$ikon[$role]" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex justify-between gap-2"><span class="truncate text-sm font-bold">{{ $role }}</span><span class="shrink-0 text-xs text-slate-500">{{ ($d['baruPerRole'][$role] ?? 0) ? '+'.$d['baruPerRole'][$role].' bulan ini' : 'tidak ada akun baru' }} · {{ round($n / $total * 100) }}%</span></div>
                            <div class="mt-1 h-3 overflow-hidden rounded-full border-2 border-ink bg-white"><div class="h-full border-r-2 border-ink {{ $warna[$role] === 'bg-white' ? 'bg-lime-tint' : $warna[$role] }}" style="width: {{ $n / $maks * 100 }}%"></div></div>
                        </div>
                        <span class="w-10 shrink-0 text-right font-display text-2xl font-extrabold">{{ $n }}</span>
                    </div>
                @endforeach
            </div>
        </x-dash.panel>

        <x-dash.panel judul="Akun terbaru" :href="route('users.index')" isi="">
            <ul class="divide-y divide-line">
                @forelse ($d['akunTerbaru'] as $u)
                    <li class="flex items-center gap-3 px-5 py-3">
                        <x-avatar :nama="$u->name" />
                        <div class="min-w-0 flex-1"><div class="truncate text-sm font-bold">{{ $u->name }}</div><div class="truncate text-xs text-slate-500">{{ $u->email }}</div></div>
                        <span class="badge {{ $u->is_active ? 'badge-tint' : 'badge-red' }}">{{ $u->getRoleNames()->first() }}{{ $u->is_active ? '' : ' · nonaktif' }}</span>
                        <span class="hidden w-28 text-right text-xs text-slate-500 md:block">{{ $u->created_at->diffForHumans() }}</span>
                    </li>
                @empty
                    <li><x-dash.kosong teks="Belum ada akun." /></li>
                @endforelse
            </ul>
        </x-dash.panel>
    </div>

    <div class="min-w-0 space-y-5">
        <x-dash.panel judul="Pertumbuhan akun" sub="Akun yang dibuat, 6 bulan terakhir">
            <x-dash.grafik :data="$d['pertumbuhan']->map(fn ($t) => ['label' => $t['bulan']->translatedFormat('M'), 'nilai' => $t['jumlah'], 'teks' => $t['jumlah']])" />
        </x-dash.panel>

        <x-dash.panel judul="Belum pernah masuk" sub="Akun internal yang belum dipakai" isi="">
            <ul class="divide-y divide-line">
                @forelse ($d['belumMasuk'] as $u)
                    <li class="flex items-center gap-3 px-5 py-3">
                        <x-avatar :nama="$u->name" warna="bg-sun" />
                        <div class="min-w-0 flex-1"><div class="truncate text-sm font-bold">{{ $u->name }}</div><div class="truncate text-xs text-slate-500">{{ $u->getRoleNames()->first() }} · <span class="font-mono">{{ $u->internalProfile?->nip }}</span></div></div>
                    </li>
                @empty
                    <li><x-dash.kosong teks="Semua akun internal sudah pernah masuk." /></li>
                @endforelse
            </ul>
        </x-dash.panel>

        <x-dash.panel judul="Akun nonaktif" :jumlah="$d['nonaktif']" isi="">
            <ul class="divide-y divide-line">
                @forelse ($d['akunNonaktif'] as $u)
                    <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm"><span class="truncate font-bold">{{ $u->name }}</span><span class="badge badge-red">{{ $u->getRoleNames()->first() }}</span></li>
                @empty
                    <li><x-dash.kosong teks="Tidak ada akun nonaktif." /></li>
                @endforelse
            </ul>
        </x-dash.panel>
    </div>
</div>