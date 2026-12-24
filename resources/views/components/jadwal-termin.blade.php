{{-- jadwal termin; $owner menampilkan status WhatsApp dan tombol tunda --}}
@props(['order', 'owner' => false])
@php $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.'); @endphp
@if ($order->termins->isNotEmpty())
    <div {{ $attributes }}>
        <h4 class="text-xs font-bold">Jadwal termin</h4>
        <ul class="mt-2 space-y-2">
            @foreach ($order->termins as $t)
                @php
                    $t->setRelation('order', $order);
                    $lunas = $t->lunas();
                    [$label, $warna] = match (true) {
                        $lunas => ['Lunas', 'badge-green'],
                        $order->status->is_final => [$order->status->code === 'selesai' ? 'Belum dibayar' : 'Batal ditagih', 'badge-gray'],
                        (bool) $t->billed_at => ['Ditagih', 'badge-sun'],
                        default => ['Belum ditagih', 'badge-gray'],
                    };
                @endphp
                <li class="rounded-xl border-2 border-line px-3 py-2 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold">Termin {{ $t->urutan }} · {{ $t->percent }}%</span>
                        <span class="font-bold">{{ $rp($t->amount) }}</span>
                    </div>
                    <div class="mt-1 flex items-center justify-between gap-2 text-xs text-slate-500">
                        <span>{{ $t->trigger_progress == 0 ? 'Di awal' : 'Saat progres '.$t->trigger_progress.'%' }}@if (! $lunas && $t->due_date) · jatuh tempo {{ $t->due_date->translatedFormat('d M Y') }}@endif</span>
                        <span class="badge {{ $warna }}">{{ $label }}</span>
                    </div>
                    @if ($owner && ! $lunas && $t->billed_at && ! $order->status->is_final)
                        @if ($t->error)
                            <p class="mt-1 text-xs font-semibold text-lost">WhatsApp gagal: {{ $t->error }}</p>
                        @elseif (! $t->notified_at)
                            <p class="mt-1 text-xs text-slate-500">WhatsApp belum terkirim.</p>
                        @elseif (config('services.wa.driver') !== 'fonnte')
                            <p class="mt-1 text-xs font-semibold text-lost">Mode simulasi: WhatsApp tidak benar-benar dikirim. Isi WA_DRIVER=fonnte di .env.</p>
                        @else
                            <p class="mt-1 text-xs text-slate-500">WhatsApp terkirim {{ $t->notified_at->translatedFormat('d M H:i') }}</p>
                        @endif
                        @if ($t->due_date)
                            <form method="POST" action="{{ route('termin.tunda', $t) }}" class="mt-2 flex items-center gap-2 text-xs">
                                @csrf
                                Tunda <input type="number" name="hari" value="1" min="1" max="14" class="field w-16! py-1!" aria-label="Jumlah hari tunda"> hari
                                <button type="submit" class="font-bold text-violet underline underline-offset-4">Tunda</button>
                            </form>
                        @endif
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
