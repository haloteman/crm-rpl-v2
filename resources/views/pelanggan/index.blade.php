@extends('layouts.app')
@section('title', 'Data Pelanggan')
@section('heading', 'Data Pelanggan')

@section('content')
@php $pilihan = ['lead' => 'Lead', 'new_customer' => 'New Customer', 'returning_customer' => 'Pelanggan Lama']; @endphp
<p class="eyebrow">Pelanggan</p>
<h1 class="page-title mt-1">Data pelanggan.</h1>
<p class="page-sub max-w-xl">Status berubah otomatis: Lead sebelum DP, New Customer setelah DP pertama, Pelanggan Lama bila pernah membayar DP lebih dari satu pesanan.</p>

<form method="GET" action="{{ route('pelanggan.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row">
    @if (request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
    <div class="relative flex-1 sm:max-w-sm">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
        <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama, email, HP, atau instansi" class="field pl-10">
    </div>
    <button type="submit" class="btn-outline">Cari</button>
</form>
<div class="mt-4 flex flex-wrap gap-2">
    <a href="{{ route('pelanggan.index', ['cari' => request('cari')]) }}" class="chip {{ request('status') ? '' : 'chip-active' }}">Semua</a>
    @foreach ($pilihan as $kode => $nama)
        <a href="{{ route('pelanggan.index', ['status' => $kode, 'cari' => request('cari')]) }}" class="chip {{ request('status') === $kode ? 'chip-active' : '' }}">{{ $nama }}</a>
    @endforeach
</div>

<section class="card mt-4">
    <div class="overflow-x-auto">
        <table class="block w-full min-w-[760px] text-left text-sm md:table">
            <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Pelanggan</th><th class="px-5 py-3 font-medium">Kontak</th><th class="px-5 py-3 font-medium">Status</th><th class="px-5 py-3 font-medium">Terdaftar</th><th class="px-5 py-3 font-medium">Aksi</th></tr></thead>
            <tbody class="block md:table-row-group">
                @forelse ($pelanggans as $p)
                    <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                        <td class="block md:table-cell md:px-5 md:py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex size-10 shrink-0 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs font-bold">{{ collect(explode(' ', $p->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</span>
                                <div><div class="font-bold">{{ $p->name }}</div><div class="text-xs text-slate-500">{{ $p->customerProfile->institution ?? 'Perorangan' }}</div></div>
                            </div>
                        </td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><div class="font-mono text-[13px]">{{ $p->customerProfile->phone }}</div><div class="text-xs text-slate-500">{{ $p->email }}</div></td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><x-status-pelanggan :status="$p->customerProfile->status" /></td>
                        <td class="block py-1 text-slate-500 md:table-cell md:px-5 md:py-3">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><a href="{{ route('pelanggan.show', $p) }}" class="btn-outline px-3 py-1.5 text-xs">Detail</a></td>
                    </tr>
                @empty
                    <tr class="block border-t md:table-row"><td colspan="5" class="block px-5 py-10 text-center text-slate-500 md:table-cell">Pelanggan tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="flex flex-col gap-3 border-t px-5 py-4 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
        <span>Menampilkan {{ $pelanggans->firstItem() ?? 0 }}–{{ $pelanggans->lastItem() ?? 0 }} dari {{ $pelanggans->total() }} pelanggan</span>
        <div>{{ $pelanggans->links() }}</div>
    </div>
</section>
@endsection