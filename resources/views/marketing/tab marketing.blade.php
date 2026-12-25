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
<nav aria-label="Halaman marketing" {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>
    @foreach ($tab as [$rute, $pola, $label, $ikon])
        <a href="{{ route($rute) }}" @if (request()->routeIs($pola)) aria-current="page" @endif
           class="btn-outline py-2 {{ request()->routeIs($pola) ? 'bg-ink! text-white shadow-[3px_3px_0_0_var(--color-violet)]!' : '' }}">
            <x-icon :name="$ikon" class="size-4" /> {{ $label }}
        </a>
    @endforeach
</nav>