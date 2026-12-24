{{-- hasil konsultasi yang dicatat Owner, dibaca semua pihak. Tanpa harga --}}
@props(['order'])
@php $k = $order->consultation; @endphp
<section {{ $attributes->merge(['class' => 'card bg-warn-tint p-5']) }}>
    <h2 class="font-display text-lg font-extrabold">Kesepakatan</h2>
    <dl class="mt-3 space-y-3 text-sm">
        <div><dt class="text-xs text-slate-600">Lingkup pekerjaan</dt><dd class="whitespace-pre-line font-semibold">{{ $k?->notes ?: 'Belum dicatat Owner.' }}</dd></div>
        <div><dt class="text-xs text-slate-600">{{ $order->deadline_agreed_at ? 'Tenggat disepakati' : 'Usulan tenggat customer' }}</dt><dd class="font-semibold">{{ $order->expected_deadline->translatedFormat('d M Y') }}</dd></div>
        @if ($k?->revision_terms)
            <div><dt class="text-xs text-slate-600">Ketentuan revisi</dt><dd class="whitespace-pre-line font-semibold">{{ $k->revision_terms }}</dd></div>
        @endif
    </dl>
</section>
