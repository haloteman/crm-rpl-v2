@extends('layouts.app')
@section('title', 'Buat Pesanan atas Nama')
@section('heading', 'Pesanan Masuk')

@section('content')
@php
    $minggu = collect($kapasitasMinggu)->map(fn ($m) => [
        'awal' => $m['awal_minggu']->toDateString(), 'akhir' => $m['akhir_minggu']->toDateString(),
        'status' => $m['status'], 'sisa' => $m['sisa'], 'kapasitas' => $m['kapasitas'], 'terisi' => $m['terisi'],
    ])->values();
@endphp
<nav class="text-sm"><a href="{{ route('pesanan-masuk.index') }}" class="font-bold text-violet underline underline-offset-4">Pesanan Masuk</a> <span class="text-slate-500">/ Buat pesanan atas nama</span></nav>

<p class="eyebrow mt-3">Fitur pelengkap</p>
<h1 class="page-title mt-1">Buat pesanan atas nama pelanggan.</h1>
<p class="page-sub max-w-xl">Untuk pelanggan yang bertanya lewat WhatsApp dan belum membuat pesanan sendiri. Pesanan ditandai dibuat oleh Admin.</p>

<form method="POST" action="{{ route('pesanan-masuk.store') }}" class="card mt-5 max-w-3xl p-5 sm:p-6" x-data="kapasitasForm(@js($minggu), @js(old('expected_deadline', '')))">
    @csrf
    <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
        <x-icon name="info" class="mt-0.5 size-5 shrink-0" />
        <p>Hanya untuk pelanggan yang sudah terdaftar. Pesanan akan berstatus Menunggu Konsultasi dan ditandai <strong>Dibuat oleh Admin</strong>.</p>
    </div>

    <div class="mt-5">
        <label for="customer_id" class="label">Pelanggan terdaftar</label>
        <select id="customer_id" name="customer_id" class="field mt-1.5 @error('customer_id') border-lost @enderror">
            <option value="">Pilih pelanggan</option>
            @foreach ($pelanggan as $p)
                <option value="{{ $p->id }}" @selected((string) old('customer_id') === (string) $p->id)>{{ $p->name }} · {{ $p->customerProfile->institution ?? 'Perorangan' }} · {{ ['lead' => 'Lead', 'new_customer' => 'New Customer', 'returning_customer' => 'Pelanggan Lama'][$p->customerProfile->status] ?? $p->customerProfile->status }}</option>
            @endforeach
        </select>
        @error('customer_id') <p class="err">{{ $message }}</p> @enderror
    </div>

    <fieldset class="mt-5">
        <legend class="label">Layanan</legend>
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach ($semuaLayanan as $l)
                <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white">
                    <input type="radio" name="service_id" value="{{ $l->id }}" class="sr-only" @checked((string) old('service_id') === (string) $l->id)> {{ $l->name }}
                </label>
            @endforeach
        </div>
        @error('service_id') <p class="err">{{ $message }}</p> @enderror
    </fieldset>

    <div class="mt-5">
        <label for="title" class="label">Judul proyek</label>
        <input id="title" name="title" type="text" value="{{ old('title') }}" class="field mt-1.5 @error('title') border-lost @enderror">
        @error('title') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-5">
        <label for="description" class="label">Deskripsi kebutuhan</label>
        <textarea id="description" name="description" rows="4" class="field mt-1.5 @error('description') border-lost @enderror">{{ old('description') }}</textarea>
        @error('description') <p class="err">{{ $message }}</p> @enderror
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <div>
            <label for="expected_deadline" class="label">Usulan tenggat</label>
            <input id="expected_deadline" name="expected_deadline" type="date" x-model="tenggat" min="{{ now()->addDay()->toDateString() }}" class="field mt-1.5 @error('expected_deadline') border-lost @enderror">
            <p class="mt-1 text-xs text-slate-500">Tenggat pasti disepakati saat konsultasi.</p>
            @error('expected_deadline') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="budget_estimate" class="label">Perkiraan anggaran <span class="tag ml-1">Opsional</span></label>
            <input id="budget_estimate" name="budget_estimate" type="number" min="0" value="{{ old('budget_estimate') }}" class="field mt-1.5 @error('budget_estimate') border-lost @enderror">
            <p class="mt-1 text-xs text-slate-500">Bukan harga final.</p>
            @error('budget_estimate') <p class="err">{{ $message }}</p> @enderror
        </div>
    </div>
    <x-peringatan-kapasitas />

    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('pesanan-masuk.index') }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-dark">Buat pesanan</button>
    </div>
</form>
@endsection
