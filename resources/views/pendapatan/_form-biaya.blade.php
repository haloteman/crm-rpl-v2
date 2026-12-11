{{-- isian biaya langsung, dipakai dialog tambah dan ubah. $tampilError: isian lama dan galat hanya dipakai di dialog yang barusan dikirim --}}
@php
    $nilai = fn ($kolom, $awal) => $tampilError ? old($kolom, $awal) : $awal;
@endphp

<div>
    <label class="label">Jenis biaya</label>
    <select name="cost_type_id" class="field mt-1.5 @if ($tampilError) @error('cost_type_id') border-lost @enderror @endif">
        <option value="">Pilih jenis biaya</option>
        @foreach ($jenisBiaya as $jenis)
            <option value="{{ $jenis->id }}" @selected((string) $nilai('cost_type_id', $biaya?->cost_type_id) === (string) $jenis->id)>
                {{ $jenis->label }}
            </option>
        @endforeach
    </select>
    @if ($tampilError) @error('cost_type_id') <p class="err">{{ $message }}</p> @enderror @endif
</div>

<div>
    <label class="label">Nominal (Rp)</label>
    <input
        name="amount"
        type="number"
        min="1"
        step="1"
        value="{{ $nilai('amount', isset($biaya?->amount) ? (int) $biaya->amount : '') }}"
        class="field mt-1.5 @if ($tampilError) @error('amount') border-lost @enderror @endif"
    >
    @if ($tampilError) @error('amount') <p class="err">{{ $message }}</p> @enderror @endif
</div>

<div>
    <label class="label">Tanggal biaya</label>
    <input
        name="incurred_at"
        type="date"
        value="{{ $nilai('incurred_at', $biaya?->incurred_at?->toDateString() ?? now()->toDateString()) }}"
        class="field mt-1.5 @if ($tampilError) @error('incurred_at') border-lost @enderror @endif"
    >
    @if ($tampilError) @error('incurred_at') <p class="err">{{ $message }}</p> @enderror @endif
</div>

<div>
    <label class="label">Catatan <span class="tag ml-1">Opsional</span></label>
    <textarea
        name="note"
        rows="2"
        class="field mt-1.5 @if ($tampilError) @error('note') border-lost @enderror @endif"
    >{{ $nilai('note', $biaya?->note) }}</textarea>
    @if ($tampilError) @error('note') <p class="err">{{ $message }}</p> @enderror @endif
</div>