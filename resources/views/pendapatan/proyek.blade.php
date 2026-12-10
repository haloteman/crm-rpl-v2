@extends('layouts.app')
@section('title', 'Pendapatan '.$project->order->order_code)
@section('heading', 'Riwayat Pendapatan')

@section('content')
@php
    $order = $project->order;
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $boleh = auth()->user()->can('revenue.manage');
    $dialogAwal = $errors->hasAny(['cost_type_id', 'amount', 'incurred_at', 'note']) ? (old('_dialog') ?: 'tambah') : null;
@endphp
<div x-data="{ dialog: @js($dialogAwal) }">
    <a href="{{ route('pendapatan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink">
        <x-icon name="arrow-left" class="size-3.5" /> Kembali ke riwayat pendapatan
    </a>

    <p class="eyebrow mt-3">Pendapatan Proyek</p>
    <h1 class="page-title mt-1">{{ $order->title }}</h1>
    <p class="page-sub">
        <span class="font-mono">{{ $order->order_code }}</span> · {{ $order->service->name }} · {{ $order->contact_name }} ·
        <x-status :code="$project->status->code" :label="$project->status->label" />
        @if ($project->designer) · Desainer {{ $project->designer->name }} @endif
    </p>

    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <div class="card bg-ink p-5 text-white"><div class="text-xs font-bold uppercase tracking-wider text-lime">Pendapatan kotor</div><div class="mt-2 font-display text-3xl font-extrabold text-lime">{{ $rp($pendapatanKotor) }}</div></div>
        <div class="card p-5"><div class="text-xs font-bold uppercase tracking-wider text-slate-600">Total biaya langsung</div><div class="mt-2 font-display text-3xl font-extrabold">{{ $rp($totalBiaya) }}</div></div>
        <div class="card bg-lime p-5"><div class="text-xs font-bold uppercase tracking-wider">Pendapatan bersih</div><div class="mt-2 font-display text-3xl font-extrabold">{{ $rp($pendapatanBersih) }}</div></div>
    </div>

    @if ($errors->any() && ! $dialogAwal)
        <div class="mt-5 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">{{ $errors->first() }}</div>
    @endif

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            {{-- biaya langsung --}}
            <section class="card">
                <div class="flex items-center justify-between gap-3 border-b border-line p-5">
                    <h2 class="font-display text-xl font-extrabold">Biaya langsung</h2>
                    @if ($boleh) <button type="button" @click="dialog = 'tambah'" class="btn-primary py-2"><x-icon name="plus" class="size-4" /> Tambah biaya</button> @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="block w-full min-w-[560px] text-left text-sm md:table">
                        <thead class="table-head"><tr>
                            <th class="px-5 py-3 font-medium">Tanggal</th><th class="px-5 py-3 font-medium">Jenis</th><th class="px-5 py-3 font-medium">Catatan</th><th class="px-5 py-3 text-right font-medium">Nominal</th>@if ($boleh) <th class="px-5 py-3 font-medium">Aksi</th> @endif
                        </tr></thead>
                        <tbody class="block md:table-row-group">
                            @forelse ($project->costs as $biaya)
                                <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                                    <td class="block md:table-cell md:px-5 md:py-3">{{ $biaya->incurred_at->translatedFormat('d M Y') }}</td>
                                    <td class="block py-1 font-semibold md:table-cell md:px-5 md:py-3">{{ $biaya->costType->label }}</td>
                                    <td class="block py-1 text-slate-600 md:table-cell md:px-5 md:py-3">{{ $biaya->note ?: '—' }}</td>
                                    <td class="block py-1 font-bold md:table-cell md:px-5 md:py-3 md:text-right">{{ $rp($biaya->amount) }}</td>
                                    @if ($boleh)
                                    <td class="block py-1 md:table-cell md:px-5 md:py-3">
                                        <div class="flex gap-2">
                                            <button type="button" @click="dialog = 'ubah-{{ $biaya->id }}'" class="btn-outline px-3 py-1.5 text-xs">Ubah</button>
                                            <button type="button" @click="dialog = 'hapus-{{ $biaya->id }}'" class="btn-outline px-3 py-1.5 text-xs text-lost">Hapus</button>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                            @empty
                                <tr class="block border-t md:table-row"><td colspan="5" class="block px-5 py-8 text-center text-slate-500 md:table-cell">Belum ada biaya langsung untuk proyek ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- bagi hasil --}}
            <section class="card">
                <div class="border-b border-line p-5">
                    <h2 class="font-display text-xl font-extrabold">Pembagian hasil</h2>
                    <p class="text-sm text-slate-600">Dihitung otomatis saat pesanan lunas atau proyek selesai, memakai skema yang aktif saat itu.</p>
                </div>
                @if ($project->settlement)
                    <table class="block w-full text-left text-sm md:table">
                        <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Pihak</th><th class="px-5 py-3 font-medium">Penerima</th><th class="px-5 py-3 text-right font-medium">Persen</th><th class="px-5 py-3 text-right font-medium">Nominal</th></tr></thead>
                        <tbody class="block md:table-row-group">
                            @foreach ($project->settlement->shares as $bagian)
                                <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                                    <td class="block font-semibold md:table-cell md:px-5 md:py-3">{{ $bagian->party->label }}</td>
                                    <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $bagian->recipient?->name ?? '—' }}</td>
                                    <td class="block py-1 md:table-cell md:px-5 md:py-3 md:text-right">{{ rtrim(rtrim(number_format($bagian->percent, 2, ',', '.'), '0'), ',') }}%</td>
                                    <td class="block py-1 font-bold md:table-cell md:px-5 md:py-3 md:text-right">{{ $rp($bagian->amount) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="p-8 text-center text-sm text-slate-500">Pembagian hasil belum dihitung untuk proyek ini.</p>
                @endif
            </section>
        </div>

        <div class="space-y-5">
            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Harga dan DP</h2>
                @if ($order->pricing)
                    <dl class="mt-3 grid grid-cols-[1fr_auto] gap-y-2 text-sm">
                        <dt class="text-slate-500">Harga akhir</dt><dd class="text-right font-bold">{{ $rp($order->pricing->final_price) }}</dd>
                        <dt class="text-slate-500">DP</dt><dd class="text-right font-bold">{{ $rp($order->pricing->dp_amount) }}</dd>
                        <dt class="text-slate-500">Sisa pelunasan</dt><dd class="text-right font-bold">{{ $rp($order->pricing->sisaPelunasan()) }}</dd>
                    </dl>
                @else
                    <p class="mt-2 text-sm text-slate-600">Harga belum ditetapkan.</p>
                @endif
                <div class="mt-3"><x-status-bayar :status="$order->payment_status" /></div>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Pembayaran</h2>
                <ul class="mt-3 space-y-3 text-sm">
                    @forelse ($order->payments->sortBy('paid_at') as $bayar)
                        <li class="rounded-xl border-2 border-ink p-3 {{ $bayar->status === \App\Models\PaymentTransaction::VALID ? '' : 'bg-paper opacity-70' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="badge {{ $bayar->payment_type === 'dp' ? 'badge-tint' : 'badge-green' }}">{{ $bayar->payment_type === 'dp' ? 'DP' : 'Pelunasan' }}</span>
                                <span class="font-bold {{ $bayar->status === \App\Models\PaymentTransaction::VALID ? '' : 'line-through' }}">{{ $rp($bayar->amount) }}</span>
                            </div>
                            <div class="mt-1 text-xs text-slate-500">{{ $bayar->paid_at->translatedFormat('d M Y') }} · {{ $bayar->method === 'qris' ? 'QRIS' : 'Transfer bank' }} @if ($bayar->status !== \App\Models\PaymentTransaction::VALID) · <span class="font-bold text-lost">Dibatalkan</span> @endif</div>
                        </li>
                    @empty
                        <li class="text-slate-600">Belum ada pembayaran.</li>
                    @endforelse
                </ul>
                <a href="{{ route('pesanan-masuk.show', $order) }}" class="btn-outline mt-4 w-full">Buka detail pesanan</a>
            </section>
        </div>
    </div>

    @if ($boleh)
        {{-- tambah biaya --}}
        <x-dialog name="tambah" title="Tambah biaya langsung" :eyebrow="$order->order_code" size="max-w-md">
            <form method="POST" action="{{ route('biaya.simpan', $project) }}">
                @csrf
                <input type="hidden" name="_dialog" value="tambah">
                <div class="space-y-4 px-5 py-5 sm:px-6">
                    @include('pendapatan._form-biaya', ['biaya' => null, 'jenisBiaya' => $jenisBiaya, 'tampilError' => old('_dialog') === 'tambah' || ! old('_dialog')])
                </div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                    <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                    <button type="submit" class="btn-dark">Simpan biaya</button>
                </div>
            </form>
        </x-dialog>

        @foreach ($project->costs as $biaya)
            <x-dialog name="ubah-{{ $biaya->id }}" title="Ubah biaya langsung" :eyebrow="$order->order_code" size="max-w-md">
                <form method="POST" action="{{ route('biaya.ubah', $biaya) }}">
                    @csrf
                    <input type="hidden" name="_dialog" value="ubah-{{ $biaya->id }}">
                    <div class="space-y-4 px-5 py-5 sm:px-6">
                        @include('pendapatan._form-biaya', ['biaya' => $biaya, 'jenisBiaya' => $jenisBiaya, 'tampilError' => old('_dialog') === 'ubah-'.$biaya->id])
                    </div>
                    <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                        <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                        <button type="submit" class="btn-dark">Simpan perubahan</button>
                    </div>
                </form>
            </x-dialog>

            <x-dialog name="hapus-{{ $biaya->id }}" title="Hapus biaya ini?" :eyebrow="$order->order_code" size="max-w-md">
                <form method="POST" action="{{ route('biaya.hapus', $biaya) }}">
                    @csrf
                    <div class="space-y-3 px-5 py-5 sm:px-6">
                        <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                            <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
                            <p>Biaya <strong>{{ $biaya->costType->label }}</strong> sebesar <strong>{{ $rp($biaya->amount) }}</strong> akan dihapus dan pendapatan bersih dihitung ulang.</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                        <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                        <button type="submit" class="btn-danger">Ya, hapus</button>
                    </div>
                </form>
            </x-dialog>
        @endforeach
    @endif
</div>
@endsection