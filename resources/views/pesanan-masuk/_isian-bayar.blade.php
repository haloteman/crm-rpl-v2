{{-- isian pembayaran, dipakai dialog termin 1 dan termin lanjutan. Galat ditampilkan lewat <x-galat> di dialognya --}}
@php
    $tanggal ??= now()->toDateString();
    $cara ??= 'transfer';
@endphp

<div>
    <label class="label">Nominal diterima (Rp)</label>
    <input
        name="amount"
        type="number"
        min="1"
        step="any"
        value="{{ (int) ($nominal ?? 0) }}"
        class="field mt-1.5"
    >
    @if (! empty($petunjuk ?? null))
        <p class="mt-1 text-xs text-slate-500">{{ $petunjuk }}</p>
    @endif
</div>

<div>
    <label class="label">Tanggal diterima</label>
    <input
        name="paid_at"
        type="date"
        max="{{ now()->toDateString() }}"
        value="{{ $tanggal }}"
        class="field mt-1.5"
    >
</div>

<div>
    <span class="label">Metode</span>
    <div class="mt-1.5 flex gap-2">
        <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white">
            <input type="radio" name="method" value="transfer" class="sr-only" @checked($cara === 'transfer')>
            Transfer bank
        </label>
        <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white">
            <input type="radio" name="method" value="qris" class="sr-only" @checked($cara === 'qris')>
            QRIS
        </label>
    </div>
</div>

<div>
    <label class="label">Bukti pembayaran <span class="tag ml-1">Opsional</span></label>
    <input
        name="bukti"
        type="file"
        accept=".jpg,.jpeg,.png,.pdf"
        class="mt-1.5 block w-full text-sm file:mr-3 file:rounded-lg file:border-2 file:border-ink file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-bold hover:file:bg-lime"
    >
    <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau PDF. Maksimal 10 MB.</p>
</div>
