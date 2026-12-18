@php
    $warna = [
        'Owner' => 'bg-violet text-white',
        'Super Admin' => 'bg-ink text-white',
        'Admin' => 'bg-sun',
        'Kepala Staf Desainer' => 'bg-lime',
        'Desainer' => 'bg-coral',
        'Customer' => 'bg-white',
    ];
    $ikon = ['Owner' => 'store', 'Super Admin' => 'shield-check', 'Admin' => 'user-cog', 'Kepala Staf Desainer' => 'star', 'Desainer' => 'shapes', 'Customer' => 'customer'];
    $total = max(1, $d['perRole']->sum());
@endphp

<x-dash.header eyebrow="Dashboard Akun" peran="Super Admin" />

<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <x-dash.stat label="Total akun" :value="$d['total']" :sub="$d['aktif'].' aktif · '.$d['nonaktif'].' nonaktif'" warna="ink" ikon="user-cog" :href="route('users.index')" />
    <x-dash.stat label="Akun baru bulan ini" :value="$d['baruBulanIni']" :sub="now()->translatedFormat('F Y')" warna="lime" ikon="user-plus" />
    <x-dash.stat label="Akun internal" :value="$d['total'] - $d['perRole']['Customer']" sub="staf dan pemilik" warna="sun" ikon="shield-check" />
    <x-dash.stat label="Akun pelanggan" :value="$d['perRole']['Customer']" sub="terdaftar di sistem" warna="white" ikon="customer" />
</div>

<x-dash.panel judul="Jumlah akun per role" ikon="chart-pie" :href="route('users.index')" link="Kelola akun" class="mt-5">
    <div class="flex h-9 overflow-hidden rounded-xl border-2 border-ink">
        @foreach ($d['perRole'] as $role => $n)
            @if ($n > 0) <div class="{{ $warna[$role] }} flex items-center justify-center border-r-2 border-ink text-xs font-bold last:border-r-0" style="width: {{ $n / $total * 100 }}%" title="{{ $role }}: {{ $n }}">{{ $n }}</div> @endif
        @endforeach
    </div>
    <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($d['perRole'] as $role => $n)
            <div class="flex items-center gap-3 rounded-xl border-2 border-ink px-4 py-3 shadow-hard-sm {{ $warna[$role] }}">
                <span class="flex size-10 shrink-0 -rotate-3 items-center justify-center rounded-lg border-2 border-ink bg-white text-ink"><x-icon :name="$ikon[$role]" class="size-5" /></span>
                <div class="min-w-0 flex-1"><div class="truncate text-sm font-bold">{{ $role }}</div><div class="text-xs opacity-80">{{ ($d['baruPerRole'][$role] ?? 0) ? '+'.$d['baruPerRole'][$role].' bulan ini' : 'tidak ada akun baru' }}</div></div>
                <span class="font-display text-4xl font-extrabold">{{ $n }}</span>
            </div>
        @endforeach
    </div>
</x-dash.panel>

<x-dash.panel judul="Akun terbaru" ikon="user-plus" :href="route('users.index')" class="mt-5">
    <ul class="divide-y-2 divide-dashed divide-ink/25">
        @forelse ($d['akunTerbaru'] as $u)
            <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime font-bold">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1"><div class="truncate text-sm font-bold">{{ $u->name }}</div><div class="truncate text-xs text-slate-500">{{ $u->email }}</div></div>
                <span class="badge {{ $u->is_active ? 'badge-tint' : 'badge-red' }}">{{ $u->getRoleNames()->first() }}{{ $u->is_active ? '' : ' · nonaktif' }}</span>
                <span class="hidden w-24 text-right text-xs text-slate-500 sm:block">{{ $u->created_at->diffForHumans() }}</span>
            </li>
        @empty
            <li><x-dash.kosong teks="Belum ada akun." /></li>
        @endforelse
    </ul>
</x-dash.panel>
