@props(['kontributor'])
@php
    // urutan warna dipakai juga di form porsi, supaya satu orang selalu satu warna
    $warna = ['bg-violet', 'bg-lime', 'bg-sun', 'bg-coral', 'bg-sky-300', 'bg-pink-300'];
    $totalPoin = $kontributor->sum('poin');
    $inisial = fn ($nama) => collect(explode(' ', $nama))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
@endphp
<section class="card overflow-hidden">
    <div class="p-5 sm:p-6">
        <h2 class="font-display text-2xl font-extrabold">Laporan kontribusi desainer</h2>
        <p class="mt-1 text-sm text-slate-600">Dihitung dari progres yang disimpan lewat akun masing-masing. Ini ukuran keaktifan, bukan penilaian mutu.</p>

        @if ($totalPoin > 0)
            <div class="mt-5 flex h-9 overflow-hidden rounded-xl border-2 border-ink" role="img" aria-label="Pembagian andil progres">
                @foreach ($kontributor as $k)
                    @if ($k['andil'] > 0)
                        <div class="{{ $warna[$loop->index % 6] }} border-r-2 border-ink last:border-r-0" style="width: {{ $k['andil'] }}%" title="{{ $k['user']->name }} {{ $k['andil'] }}%"></div>
                    @endif
                @endforeach
            </div>
            <ul class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm">
                @foreach ($kontributor as $k)
                    <li class="flex items-center gap-2"><span class="size-3 rounded-full border-[1.5px] border-ink {{ $warna[$loop->index % 6] }}"></span>{{ $k['user']->name }} <strong>{{ $k['andil'] }}%</strong></li>
                @endforeach
            </ul>
        @elseif ($kontributor->isNotEmpty())
            <p class="mt-4 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">Belum ada progres yang tercatat pada proyek ini.</p>
        @endif
    </div>

    @forelse ($kontributor as $k)
        <article class="border-t-2 border-ink p-5 sm:px-6">
            <div class="flex items-center gap-3">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-full border-2 border-ink font-display text-base font-extrabold {{ $warna[$loop->index % 6] }} {{ $loop->index % 6 === 0 ? 'text-white' : '' }}">{{ $inisial($k['user']->name) }}</span>
                <div class="min-w-0 flex-1">
                    <h3 class="flex flex-wrap items-center gap-2 font-display text-lg font-extrabold">{{ $k['user']->name }} @if ($loop->first && $k['poin'] > 0) <span class="badge badge-green">Paling aktif</span> @endif</h3>
                    <p class="text-xs text-slate-500">{{ $k['peran'] }}@if ($k['terakhir']), terakhir mengisi {{ $k['terakhir']->translatedFormat('d M, H:i') }}@endif</p>
                </div>
                <div class="text-right">
                    <div class="font-display text-2xl font-extrabold leading-none">{{ $k['andil'] }}%</div>
                    <div class="mt-1 text-xs text-slate-500">andil progres</div>
                </div>
            </div>

            @if (! $k['jumlah_update'])
                <p class="mt-3 rounded-lg bg-lost-tint px-3 py-2 text-sm font-semibold text-lost">Belum pernah mengisi progres.</p>
            @else
                <p class="mt-3 text-sm text-slate-600"><strong class="text-ink">{{ $k['jumlah_update'] }}</strong> pembaruan dalam <strong class="text-ink">{{ $k['hari_aktif'] }}</strong> hari, dengan <strong class="text-ink">{{ $k['bukti'] }}</strong> lampiran bukti.</p>
            @endif

            @if ($k['tahap'])
                <dl class="mt-3 grid gap-x-6 sm:grid-cols-2">
                    @foreach ($k['tahap'] as $nama => $naik)
                        <div class="flex justify-between gap-3 border-b border-line py-1.5 text-sm"><dt>{{ $nama }}</dt><dd class="font-bold">+{{ $naik }}%</dd></div>
                    @endforeach
                </dl>
            @endif

            @if ($k['log']->isNotEmpty())
                <details class="group mt-3 text-sm">
                    <summary class="cursor-pointer font-bold text-violet">Lihat bukti pekerjaan ({{ $k['log']->count() }})</summary>
                    <ol class="mt-3 space-y-4 border-l-2 border-ink pl-4">
                        @foreach ($k['log'] as $u)
                            <li>
                                <p class="text-xs text-slate-500">{{ $u->created_at->translatedFormat('d M Y, H:i') }}, progres proyek menjadi {{ $u->percentage }}%</p>
                                <p class="font-semibold">{{ $u->stage }}</p>
                                @if ($u->note) <p class="mt-1 whitespace-pre-line text-slate-600">{{ $u->note }}</p> @endif
                                @if ($u->attachments->isNotEmpty())
                                    <div class="mt-2 flex flex-wrap gap-2">@foreach ($u->attachments as $lampiran) <x-lampiran :lampiran="$lampiran" /> @endforeach</div>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </details>
            @endif
        </article>
    @empty
        <p class="border-t-2 border-ink p-6 text-sm text-slate-600">Belum ada desainer pada proyek ini.</p>
    @endforelse
</section>
