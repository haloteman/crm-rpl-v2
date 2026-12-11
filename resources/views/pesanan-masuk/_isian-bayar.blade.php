{{-- isian pembayaran, dipakai dialog DP, pelunasan, dan koreksi. Galat ditampilkan lewat <x-galat> di dialognya --}}
@php
    $tanggal ??= now()->toDateString();
    $cara ??= 'transfer';
@endphp
<label class="block">
    <span class="label">Tanggal diterima</span>
    <input type="date" name="paid_at" max="{{ now()->toDateString() }}" value="{{ $tanggal }}" class="field mt-1.5">
</label>
<label class="block">
    <span class="label">Nominal diterima (Rp)</span>
    <input type="number" name="amount" min="1" value="{{ $nominal }}" class="field mt-1.5">
    @if ($petunjuk) <span class="mt-1 block text-xs text-slate-500">{{ $petunjuk }}</span> @endif
</label>
<div>
    <p class="label">Metode</p>
    <div class="mt-1.5 flex gap-4 text-sm">
        <label class="inline-flex items-center gap-2"><input type="radio" name="method" value="transfer" @checked($cara === 'transfer')> Transfer bank</label>
        <label class="inline-flex items-center gap-2"><input type="radio" name="method" value="qris" @checked($cara === 'qris')> QRIS</label>
    </div>
</div>
<label class="block">
    <span class="label">Bukti pembayaran <span class="font-normal text-slate-500">(opsional)</span></span>
    <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="field mt-1.5">
    <span class="mt-1 block text-xs text-slate-500">JPG, PNG, atau PDF, maksimal 10 MB.</span>
</label>
