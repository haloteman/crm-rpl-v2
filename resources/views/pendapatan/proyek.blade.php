@extends('layouts.app')
@section('title', 'Pendapatan '.$project->order->order_code)
@section('heading', 'Riwayat Pendapatan')

@section('content')
@php
    $order = $project->order;
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
@endphp
<div>
    <a href="{{ route('pendapatan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink">
        <x-icon name="arrow-left" class="size-3.5" /> Kembali ke riwayat pendapatan
    </a>

    <p class="eyebrow mt-3">Pendapatan Proyek</p>
    <h1 class="page-title mt-1">{{ $order->title }}</h1>
    <p class="page-sub">
        <span class="font-mono">{{ $order->order_code }}</span> · {{ $order->service->name }} · {{ $order->contact_name }} ·
        <x-status :code="$project->status->code" :label="$project->status->label" />
        @if ($project->members->isNotEmpty()) · Tim {{ $project->namaTim() }} @endif
    </p>

    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <div class="card bg-ink p-5 text-white"><div class="text-xs font-bold uppercase tracking-wider text-lime">Pendapatan kotor</div><div class="mt-2 font-display text-3xl font-extrabold text-lime">{{ $rp($pendapatanKotor) }}</div></div>
        <div class="card p-5"><div class="text-xs font-bold uppercase tracking-wider text-slate-600">Bagian Desainer, Kepala Staf, Admin</div><div class="mt-2 font-display text-3xl font-extrabold">{{ $potongan === null ? '—' : $rp($potongan) }}</div></div>
        <div class="card bg-lime p-5"><div class="text-xs font-bold uppercase tracking-wider">Pendapatan bersih</div><div class="mt-2 font-display text-3xl font-extrabold">{{ $pendapatanBersih === null ? '—' : $rp($pendapatanBersih) }}</div></div>
    </div>
    @if ($potongan === null)
        <p class="mt-2 text-xs text-slate-500">Bagian Desainer dan pendapatan bersih muncul setelah Owner mengisi bagi hasil proyek yang selesai dan lunas.</p>
    @endif

    @if ($errors->any())
        <div class="mt-5 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">{{ $errors->first() }}</div>
    @endif

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_360px]">
        <div class="space-y-5">
            {{-- bagi hasil --}}
            <section class="card">
                <div class="border-b border-line p-5">
                    <h2 class="font-display text-xl font-extrabold">Pembagian hasil</h2>
                    <p class="text-sm text-slate-600">Diisi Owner setelah proyek selesai dan lunas, memakai skema yang aktif saat diisi.</p>
                </div>
                @if ($project->settlement)
                    <table class="block w-full text-left text-sm md:table">
                        <thead class="table-head"><tr><th class="px-5 py-3 font-medium">Pihak</th><th class="px-5 py-3 font-medium">Penerima</th><th class="px-5 py-3 text-right font-medium">Persen</th><th class="px-5 py-3 text-right font-medium">Nominal</th></tr></thead>
                        <tbody class="block md:table-row-group">
                            @foreach ($project->settlement->shares as $bagian)
                                <tr class="block border-t px-4 py-3 md:table-row md:p-0">
                                    <td class="block font-semibold md:table-cell md:px-5 md:py-3">{{ $bagian->party->label }}</td>
                                    <td class="block py-1 md:table-cell md:px-5 md:py-3">{{ $bagian->recipient?->name ?? ($bagian->party->code === 'company_owner' ? \App\Models\User::role(\App\Models\Role::OWNER)->value('name') : '—') }}</td>
                                    <td class="block py-1 md:table-cell md:px-5 md:py-3 md:text-right">{{ rtrim(rtrim(number_format($bagian->percent, 2, ',', '.'), '0'), ',') }}%</td>
                                    <td class="block py-1 font-bold md:table-cell md:px-5 md:py-3 md:text-right">{{ $rp($bagian->amount) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="p-8 text-center text-sm text-slate-500">Pembagian hasil belum dihitung untuk proyek ini.</p>
                    @if (\App\Services\PembagianHasil::bisaDibagi($project) && auth()->user()->can('revenue.manage'))
                        <div class="pb-5 text-center"><a href="{{ route('bagi-hasil.form', $project) }}" class="btn-primary">Isi bagi hasil</a></div>
                    @endif
                @endif
            </section>

            {{-- tetap bisa dibuka sebagai bukti setelah bagi hasil dikunci --}}
            <x-laporan-kontribusi :kontributor="$kontributor" />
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
</div>
@endsection