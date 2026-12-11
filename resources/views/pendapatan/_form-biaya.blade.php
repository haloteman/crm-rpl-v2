{{-- isian biaya langsung, dipakai dialog tambah dan ubah. $tampilError supaya galat hanya muncul di dialog yang dikirim --}}
<label class="block">
    <span class="label">Jenis biaya</span>
    <select name="cost_type_id" class="field mt-1.5">
        @foreach ($jenisBiaya as $jenis)
            <option value="{{ $jenis->id }}" @selected(($tampilError ? old('cost_type_id', $biaya?->cost_type_id) : $biaya?->cost_type_id) == $jenis->id)>{{ $jenis->label }}</option>
        @endforeach
    </select>
    @if ($tampilError) @error('cost_type_id') <p class="err">{{ $message }}</p> @enderror @endif
</label>
<label class="block">
    <span class="label">Nominal (Rp)</span>
    <input type="number" name="amount" min="1" value="{{ $tampilError ? old('amount', $biaya?->amount) : $biaya?->amount }}" class="field mt-1.5">
    @if ($tampilError) @error('amount') <p class="err">{{ $message }}</p> @enderror @endif
</label>
<label class="block">
    <span class="label">Tanggal</span>
    <input type="date" name="incurred_at" value="{{ $tampilError ? old('incurred_at', $biaya?->incurred_at?->toDateString() ?? now()->toDateString()) : ($biaya?->incurred_at?->toDateString() ?? now()->toDateString()) }}" class="field mt-1.5">
    @if ($tampilError) @error('incurred_at') <p class="err">{{ $message }}</p> @enderror @endif
</label>
<label class="block">
    <span class="label">Catatan <span class="font-normal text-slate-500">(opsional)</span></span>
    <input type="text" name="note" value="{{ $tampilError ? old('note', $biaya?->note) : $biaya?->note }}" class="field mt-1.5">
    @if ($tampilError) @error('note') <p class="err">{{ $message }}</p> @enderror @endif
</label>
