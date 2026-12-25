@extends('layouts.website')
@section('title', 'Ulasan Pelanggan')

@section('content')
<section class="border-b-2 border-ink">
    <div class="mx-auto max-w-6xl px-4 py-14">
        <p class="eyebrow">Ulasan</p>
        <h1 class="mt-2 max-w-3xl text-5xl font-extrabold leading-[1.05]">Kata pelanggan tentang <span class="mark">hasil kerja kami.</span></h1>
        <p class="mt-3 max-w-2xl text-slate-600">Ulasan berasal dari rating pelanggan setelah proyek selesai.</p>

        <div class="card mt-8 grid gap-8 bg-lime p-6 sm:p-8 md:grid-cols-[auto_1fr] md:items-center">
            <div>
                <div class="flex items-end gap-3">
                    <span class="font-display text-7xl font-extrabold leading-none">{{ number_format($ratingRataRata, 1, ',', '.') }}</span>
                    <span class="pb-2 text-sm font-semibold">dari 5</span>
                </div>
                <div class="mt-3 flex gap-1">
                    @for ($i = 1; $i <= 5; $i++) <x-icon name="star" class="size-7 {{ $i <= round($ratingRataRata) ? 'fill-ink' : 'text-ink/30' }}" /> @endfor
                </div>
                <p class="mt-3 text-sm font-semibold">{{ $jumlahUlasan }} ulasan pelanggan</p>
            </div>

            <ul class="space-y-2" aria-label="Sebaran rating">
                @foreach ([5, 4, 3, 2, 1] as $b)
                    @php
                        $jumlah = (int) ($distribusi[$b] ?? 0);
                        $persen = $jumlahUlasan > 0 ? round($jumlah * 100 / $jumlahUlasan) : 0;
                    @endphp
                    <li class="flex items-center gap-3 text-sm font-semibold">
                        <span class="flex w-9 items-center gap-1">{{ $b }} <x-icon name="star" class="size-4 fill-ink" /></span>
                        <span class="h-3 flex-1 overflow-hidden rounded-full border-2 border-ink bg-white"><span class="block h-full bg-ink" style="width: {{ $persen }}%"></span></span>
                        <span class="w-8 text-right">{{ $jumlah }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-14">
    <div class="mb-6 flex flex-wrap items-center gap-2">
        @php $param = array_filter(['layanan' => $layanan?->slug]); @endphp
        <a href="{{ route('website.ulasan', $param) }}" class="chip {{ $bintang ? '' : 'chip-active' }}">Semua bintang</a>
        @foreach ([5, 4, 3, 2, 1] as $n)
            <a href="{{ route('website.ulasan', $param + ['bintang' => $n]) }}" class="chip {{ $bintang === $n ? 'chip-active' : '' }}">{{ $n }} ★ <span class="opacity-60">{{ $distribusi[$n] ?? 0 }}</span></a>
        @endforeach
        @if ($layanan)
            <span class="tag bg-lime ml-auto">Layanan: {{ $layanan->name }}</span>
            <a href="{{ route('website.ulasan') }}" class="text-xs font-bold underline underline-offset-4">Semua layanan</a>
        @endif
    </div>

    @if ($ulasan->isEmpty())
        <div class="card p-10 text-center">
            <x-icon name="star" class="mx-auto size-10" />
            <p class="mt-3 font-display text-2xl font-extrabold">{{ $bintang ? 'Belum ada ulasan '.$bintang.' bintang.' : 'Belum ada ulasan.' }}</p>
            <p class="mt-1 text-sm text-slate-600">Ulasan muncul setelah pelanggan memberi rating pada proyek yang selesai.</p>
            <a href="{{ route('website.layanan') }}" class="btn-dark mt-5">Lihat Layanan →</a>
        </div>
    @else
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3" x-data="{ dialog: null }">
            @foreach ($ulasan as $r)
                @php
                    $order = $r->project?->order;
                    $profil = $r->customer?->customerProfile;
                @endphp
                <article role="button" tabindex="0" @click="dialog = 'ulasan-{{ $r->id }}'" @keydown.enter="dialog = 'ulasan-{{ $r->id }}'"
                         class="card flex cursor-pointer flex-col p-5 transition hover:-translate-y-1 {{ $loop->iteration % 3 === 2 ? 'lg:bg-lime' : 'bg-white' }}">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex gap-0.5" aria-label="Rating {{ $r->rating }} dari 5">
                            @for ($i = 1; $i <= 5; $i++) <x-icon name="star" class="size-5 {{ $i <= $r->rating ? 'fill-ink' : 'text-ink/25' }}" /> @endfor
                        </div>
                        <span class="text-xs text-slate-600">{{ $r->created_at->translatedFormat('d M Y') }}</span>
                    </div>

                    <p class="mt-4 flex-1 whitespace-pre-line text-[15px] leading-relaxed">
                        {{ $r->review ?: 'Pelanggan memberi rating tanpa menulis ulasan.' }}
                    </p>

                    <div class="mt-5 border-t-2 border-ink pt-4">
                        <div class="flex flex-wrap items-center gap-2 font-bold">{{ $r->customer?->name ?? 'Pelanggan' }} @if ($r->customer_id === auth()->id()) <span class="tag bg-sun">Ulasan Anda</span> @endif</div>
                        <div class="text-sm text-slate-600">{{ $profil?->institution ?: 'Perorangan' }}</div>
                        @if ($order)
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="tag">Layanan {{ $order->service?->name }}</span>
                                <span class="text-xs text-slate-600">{{ $order->title }}</span>
                            </div>
                        @endif
                    </div>
                    <span class="mt-4 text-xs font-bold underline underline-offset-4">Lihat detail →</span>
                </article>

                <x-dialog name="ulasan-{{ $r->id }}" title="Detail ulasan" eyebrow="Ulasan pelanggan" size="max-w-md">
                    <div class="space-y-4 px-5 py-5 sm:px-6">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-1" aria-label="Rating {{ $r->rating }} dari 5">
                                @for ($i = 1; $i <= 5; $i++) <x-icon name="star" class="size-6 {{ $i <= $r->rating ? 'fill-ink' : 'text-ink/25' }}" /> @endfor
                                <strong class="ml-2 text-sm">{{ $r->rating }} dari 5</strong>
                            </div>
                            <span class="text-xs text-slate-600">{{ $r->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                        <p class="max-h-60 overflow-y-auto whitespace-pre-line break-words rounded-xl border-2 border-ink bg-canvas p-4">{{ $r->review ?: 'Pelanggan memberi rating tanpa menulis ulasan.' }}</p>
                        <dl class="grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
                            <dt class="text-slate-500">Pelanggan</dt><dd class="font-bold">{{ $r->customer?->name ?? 'Pelanggan' }}</dd>
                            <dt class="text-slate-500">Instansi</dt><dd>{{ $profil?->institution ?: 'Perorangan' }}</dd>
                            @if ($order)
                                <dt class="text-slate-500">Layanan</dt><dd>{{ $order->service?->name }}</dd>
                                <dt class="text-slate-500">Proyek</dt><dd>{{ $order->title }}</dd>
                            @endif
                        </dl>
                        @if ($order?->service)
                            <a href="{{ route('website.ulasan', ['layanan' => $order->service->slug]) }}" class="btn-outline w-full">Ulasan lain untuk layanan ini →</a>
                        @endif
                    </div>
                </x-dialog>
            @endforeach
        </div>

        @if ($ulasan->hasPages()) <div class="mt-8">{{ $ulasan->links() }}</div> @endif
    @endif
</section>

@include('website.cta')
@endsection