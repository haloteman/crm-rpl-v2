@php $pakaiOld = $tampilError; @endphp
<div>
    <label class="label">Jenis biaya</label>
    <select name="cost_type_id" class="field mt-1.5 @if ($tampilError) @error('cost_type_id') border-lost @enderror @endif">
        <option value="">Pilih jenis biaya</option>
        @foreach ($jenisBiaya as $j)
            <option value="{{ $j->id }}" @selected((string) ($pakaiOld ? old('cost_type_id', $biaya?->cost_type_id) : $biaya?->cost_type_id) === (string) $j->id)>{{ $j->label }}</option>
        @endforeach
    </select>
    @if ($tampilError) @error('cost_type_id') <p class="err">{{ $message }}</p> @enderror @endif
</div>
<div>
    <label class="label">Nominal (Rp)</label>
    <input name="amount" type="number" min="1" step="1" value="{{ $pakaiOld ? old('amount', $biaya ? (int) $biaya->amount : '') : ($biaya ? (int) $biaya->amount : '') }}" class="field mt-1.5 @if ($tampilError) @error('amount') border-lost @enderror @endif">
    @if ($tampilError) @error('amount') <p class="err">{{ $message }}</p> @enderror @endif
</div>
<div>
    <label class="label">Tanggal biaya</label>
    <input name="incurred_at" type="date" value="{{ $pakaiOld ? old('incurred_at', $biaya?->incurred_at?->toDateString() ?? now()->toDateString()) : ($biaya?->incurred_at?->toDateString() ?? now()->toDateString()) }}" class="field mt-1.5 @if ($tampilError) @error('incurred_at') border-lost @enderror @endif">
    @if ($tampilError) @error('incurred_at') <p class="err">{{ $message }}</p> @enderror @endif
</div>
<div>
    <label class="label">Catatan <span class="tag ml-1">Opsional</span></label>
    <textarea name="note" rows="2" class="field mt-1.5">{{ $pakaiOld ? old('note', $biaya?->note) : $biaya?->note }}</textarea>
    @if ($tampilError) @error('note') <p class="err">{{ $message }}</p> @enderror @endif
</div>