{{-- butuh x-data="kapasitasForm(...)" di induknya; muncul bila tenggat jatuh di minggu penuh / hampir penuh --}}
<div x-show="info && info.status !== 'available'" x-cloak class="mt-3 flex items-start gap-3 rounded-xl border-2 border-ink px-4 py-3 text-sm"
     :class="info && info.status === 'full' ? 'bg-lost-tint' : 'bg-warn-tint'">
    <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
    <p>
        <template x-if="info && info.status === 'full'">
            <span><strong>Slot minggu itu sudah penuh.</strong> (<span x-text="tanggal(info.awal)"></span>–<span x-text="tanggal(info.akhir)"></span>, terisi <span x-text="info.terisi"></span> dari <span x-text="info.kapasitas"></span>). Pesanan tetap bisa diajukan, tetapi tenggat dapat bergeser atau pesanan ditolak setelah konsultasi.</span>
        </template>
        <template x-if="info && info.status === 'almost_full'">
            <span><strong>Slot minggu itu hampir penuh.</strong> Tersisa <span x-text="info.sisa"></span> dari <span x-text="info.kapasitas"></span> slot (<span x-text="tanggal(info.awal)"></span>–<span x-text="tanggal(info.akhir)"></span>). Tenggat dapat disesuaikan saat konsultasi.</span>
        </template>
    </p>
</div>