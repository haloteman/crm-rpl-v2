{{-- pindah antar halaman marketing tanpa lewat menu samping; isinya mengikuti hak akses --}}
@php
    $u = auth()->user();
    $tab = array_filter([
        $u->hasRole('Owner') ? ['pantau-marketing.index', 'pantau-marketing.*', 'Pantau', 'monitor'] : null,
        $u->can('marketing.view') ? ['segmentasi.index', 'segmentasi.*', 'Segmentasi', 'chart-bar'] : null,
        $u->can('marketing.send') ? ['template-promo.index', 'template-promo.*', 'Template promo', 'gift'] : null,
        $u->can('marketing.send') ? ['kirim-promo.index', 'kirim-promo.*', 'Kirim promo', 'paper-airplane'] : null,
        $u->hasRole('Owner') ? ['pengaturan-rfm.edit', 'pengaturan-rfm.*', 'Pengaturan RFM', 'settings'] : null,
    ]);
@endphp
<nav aria-label="Halaman marketing" {{ $attributes->merge(['class' => 'flex w-fit max-w-full gap-1 overflow-x-auto rounded-2xl border-2 border-ink bg-white p-1 shadow-hard-sm']) }}>
    @foreach ($tab as [$rute, $pola, $label, $ikon])
        <a href="{{ route($rute) }}" @if (request()->routeIs($pola)) aria-current="page" @endif
           class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl px-3 py-1.5 text-xs font-bold {{ request()->routeIs($pola) ? 'bg-ink text-white' : 'hover:bg-lime-tint' }}">
            <x-icon :name="$ikon" class="size-4" /> {{ $label }}
        </a>
    @endforeach
</nav>