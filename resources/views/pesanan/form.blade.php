@extends('layouts.app')
@section('title', 'Ajukan Pesanan')
@section('heading', 'Ajukan Pesanan')

@section('content')
@php
    $minggu = collect($kapasitasMinggu)->map(fn ($m) => [
        'awal' => $m['awal_minggu']->toDateString(), 'akhir' => $m['akhir_minggu']->toDateString(),
        'status' => $m['status'], 'sisa' => $m['sisa'], 'kapasitas' => $m['kapasitas'], 'terisi' => $m['terisi'],
    ])->values();
    $kolomTambahan = $layanan->extra_field_schema ?? [];
@endphp
<a href="{{ route('website.layanan.show', $layanan->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink">
    <x-icon name="arrow-left" class="size-3.5" /> Kembali ke layanan
</a>

<p class="eyebrow mt-3">{{ $pesananAsal ? 'Pesan lagi' : 'Ajukan pesanan' }}</p>
<h1 class="page-title mt-1">Ajukan pesanan {{ $layanan->name }}.</h1>
<p class="page-sub max-w-xl">Harga akhir ditetapkan Owner setelah konsultasi lewat WhatsApp.</p>

@if ($pesananAsal)
    <div class="mt-4 flex max-w-3xl items-start gap-3 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm">
        <x-icon name="arrow-path" class="mt-0.5 size-5 shrink-0" />
        <p>Formulir terisi dari pesanan <strong class="font-mono">{{ $pesananAsal->order_code }}</strong>. Silakan ubah bila ada yang berbeda. Tenggat perlu diisi ulang.</p>
    </div>
@endif

<form method="POST" action="{{ route('pesanan.store', $layanan->slug) }}" enctype="multipart/form-data" class="card mt-5 max-w-3xl p-5 sm:p-6" x-data="kapasitasForm(@js($minggu), @js(old('expected_deadline', '')))">
    @csrf
    @if ($pesananAsal) <input type="hidden" name="reorder_from_id" value="{{ $pesananAsal->id }}"> @endif

    <div class="grid gap-4 rounded-xl border-2 border-line bg-canvas p-4 text-sm sm:grid-cols-2">
        <div><div class="text-xs text-slate-500">Nama</div><div class="font-semibold">{{ $user->name }}</div></div>
        <div><div class="text-xs text-slate-500">Nomor HP</div><div class="font-semibold">{{ $user->customerProfile->phone }}</div></div>
        <a href="{{ route('profil.edit') }}" class="text-xs font-bold text-violet underline underline-offset-4 sm:col-span-2">Ubah data diri di pengaturan</a>
    </div>

    <div class="mt-5">
        <label for="title" class="label">Judul proyek</label>
        <input id="title" name="title" type="text" value="{{ old('title', $pesananAsal?->title) }}" class="field mt-1.5 @error('title') border-lost @enderror">
        @error('title') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-5">
        <label for="description" class="label">Deskripsi kebutuhan</label>
        <textarea id="description" name="description" rows="5" class="field mt-1.5 @error('description') border-lost @enderror">{{ old('description', $pesananAsal?->description) }}</textarea>
        @error('description') <p class="err">{{ $message }}</p> @enderror
    </div>

    @if (count($kolomTambahan))
        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            @foreach ($kolomTambahan as $kolom)
                <div>
                    <label for="extra-{{ $kolom['key'] }}" class="label">{{ $kolom['label'] }} <span class="tag ml-1">Opsional</span></label>
                    <input id="extra-{{ $kolom['key'] }}" name="extra[{{ $kolom['key'] }}]" type="text" maxlength="255" value="{{ old('extra.'.$kolom['key'], $pesananAsal?->extra_fields[$kolom['key']] ?? '') }}" class="field mt-1.5 @error('extra.'.$kolom['key']) border-lost @enderror">
                    @error('extra.'.$kolom['key']) <p class="err">{{ $message }}</p> @enderror
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <div>
            <label for="referensi_file" class="label">File referensi <span class="tag ml-1">Opsional</span></label>
            <input id="referensi_file" name="referensi_file" type="file" accept=".jpg,.jpeg,.png,.pdf" class="mt-1.5 block w-full text-sm file:mr-3 file:rounded-lg file:border-2 file:border-ink file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-bold hover:file:bg-lime">
            <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau PDF. Maksimal 10 MB.</p>
            @error('referensi_file') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="referensi_link" class="label">Tautan referensi <span class="tag ml-1">Opsional</span></label>
            <input id="referensi_link" name="referensi_link" type="url" value="{{ old('referensi_link') }}" placeholder="https://" class="field mt-1.5 @error('referensi_link') border-lost @enderror">
            @error('referensi_link') <p class="err">{{ $message }}</p> @enderror
        </div>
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
            <input id="budget_estimate" name="budget_estimate" type="number" min="0" value="{{ old('budget_estimate', $pesananAsal?->budget_estimate ? (int) $pesananAsal->budget_estimate : '') }}" class="field mt-1.5 @error('budget_estimate') border-lost @enderror">
            <p class="mt-1 text-xs text-slate-500">Bukan harga final.</p>
            @error('budget_estimate') <p class="err">{{ $message }}</p> @enderror
        </div>
    </div>
    <x-peringatan-kapasitas />

    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('website.layanan.show', $layanan->slug) }}" class="btn-outline">Batal</a>
        <button type="submit" class="btn-dark">Ajukan Pesanan</button>
    </div>
</form>
@endsection
