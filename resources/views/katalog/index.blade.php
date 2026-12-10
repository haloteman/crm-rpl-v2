@extends('layouts.app')
@section('title', 'Katalog Layanan')
@section('heading', 'Katalog Layanan')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <p class="eyebrow">Layanan dan Pesanan</p>
        <h1 class="page-title mt-1">Katalog layanan.</h1>
        <p class="page-sub max-w-xl">Layanan yang tampil di website. Urutan di sini sama dengan urutan di website.</p>
    </div>
    <a href="{{ route('katalog.create') }}" class="btn-primary self-start"><x-icon name="plus" class="size-5" /> Tambah Layanan</a>
</div>
<div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
    <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
    <p><strong>Harga tidak ditampilkan di katalog.</strong> Harga akhir ditetapkan Owner per pesanan setelah konsultasi lewat WhatsApp. Layanan yang disembunyikan tetap menyimpan pesanan lamanya.</p>
</div>

<section class="card mt-5">
    <div class="overflow-x-auto">
        <table class="block w-full min-w-[720px] text-left text-sm md:table">
            <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Layanan</th><th class="px-5 py-3 font-medium">Deskripsi singkat</th><th class="px-5 py-3 font-medium">Tampil di website</th><th class="px-5 py-3 font-medium">Aksi</th></tr></thead>
            <tbody class="block md:table-row-group">
                @foreach ($layanans as $layanan)
                    <tr class="block border-t px-4 py-3 hover:bg-thead md:table-row md:p-0">
                        <td class="block md:table-cell md:px-5 md:py-3"><div class="flex items-center gap-3"><x-ikon-layanan :layanan="$layanan" class="size-10! [&>svg]:size-5!" /><div><div class="font-bold">{{ $layanan->name }}</div><div class="text-xs text-slate-500">Urutan {{ $layanan->sort_order }}</div></div></div></td>
                        <td class="block py-1 text-slate-600 md:table-cell md:px-5 md:py-3">{{ $layanan->short_description }}</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3">@if ($layanan->is_active) <span class="badge badge-green">Tampil</span> @else <span class="badge badge-gray">Disembunyikan</span> @endif</td>
                        <td class="block py-1 md:table-cell md:px-5 md:py-3"><a href="{{ route('katalog.edit', $layanan) }}" class="btn-outline px-3 py-1.5 text-xs">Ubah</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="flex justify-between border-t px-5 py-4 text-xs text-slate-500"><span>{{ $layanans->count() }} layanan, {{ $layanans->where('is_active', true)->count() }} tampil di website</span><span>Hanya layanan yang ditampilkan muncul di website.</span></div>
</section>
@endsection