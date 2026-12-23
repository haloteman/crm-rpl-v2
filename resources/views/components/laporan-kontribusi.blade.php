@props(['kontributor'])
<section class="card p-5">
    <h2 class="font-display text-xl font-extrabold">Laporan kontribusi desainer</h2>
    <p class="mt-1 text-sm text-slate-600">Urut dari penyumbang progres terbesar. Angka dihitung dari pembaruan yang disimpan lewat akun masing-masing, jadi pakai sebagai bahan pertimbangan, bukan penilaian mutu.</p>

    <div class="mt-4 space-y-3">
        @forelse ($kontributor as $k)
            <div class="rounded-xl border-2 border-ink bg-white p-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-display text-lg font-extrabold">#{{ $loop->iteration }} {{ $k['user']->name }}</span>
                    <span class="tag">{{ $k['peran'] }}</span>
                    @if ($loop->first && $k['poin'] > 0) <span class="badge badge-green">Paling aktif</span> @endif
                    @if (! $k['jumlah_update']) <span class="badge badge-red">Belum mengisi progres</span> @endif
                </div>

                <x-progress :value="$k['andil']" class="mt-2" />
                <p class="mt-1 text-xs text-slate-500">Andil progres {{ $k['andil'] }}% ({{ (float) $k['poin'] }} poin)</p>

                <dl class="mt-3 grid grid-cols-2 gap-2 text-sm sm:grid-cols-4">
                    <div><dt class="text-xs text-slate-500">Pembaruan</dt><dd class="font-bold">{{ $k['jumlah_update'] }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Hari aktif</dt><dd class="font-bold">{{ $k['hari_aktif'] }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Lampiran bukti</dt><dd class="font-bold">{{ $k['bukti'] }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Terakhir mengisi</dt><dd class="font-bold">{{ $k['terakhir']?->translatedFormat('d M, H:i') ?? '-' }}</dd></div>
                </dl>

                @if ($k['tahap'])
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($k['tahap'] as $nama => $naik) <span class="tag">{{ $nama }} +{{ $naik }}%</span> @endforeach
                    </div>
                @endif

                @if ($k['log']->isNotEmpty())
                    <details class="mt-3 text-sm">
                        <summary class="cursor-pointer font-bold text-violet">Lihat bukti pekerjaan ({{ $k['log']->count() }})</summary>
                        <ul class="mt-2 space-y-2">
                            @foreach ($k['log'] as $u)
                                <li class="rounded-lg border border-line p-3">
                                    <div class="font-semibold">{{ $u->stage }}</div>
                                    <div class="text-xs text-slate-500">{{ $u->created_at->translatedFormat('d M Y, H:i') }} · progres proyek {{ $u->percentage }}%</div>
                                    @if ($u->note) <p class="mt-1 whitespace-pre-line">{{ $u->note }}</p> @endif
                                    @if ($u->attachments->isNotEmpty())
                                        <div class="mt-2 flex flex-wrap gap-2">@foreach ($u->attachments as $lampiran) <x-lampiran :lampiran="$lampiran" /> @endforeach</div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-600">Belum ada desainer pada proyek ini.</p>
        @endforelse
    </div>
</section>
