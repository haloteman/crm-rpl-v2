@extends('layouts.app')
@section('title', $order->order_code)
@section('heading', 'Pesanan')

@section('content')
@php
    $owner = auth()->user()->can('price.set');
    $rp = fn ($x) => 'Rp'.number_format($x, 0, ',', '.');
    $kode = $order->status->code;
    $profil = $order->customer->customerProfile;
    $inisial = collect(explode(' ', $order->contact_name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
    $tutup = in_array($kode, ['dibatalkan', 'ditolak']);
    $urutan = $semuaStatus->reject(fn ($s) => $s->code === 'ditolak')->values();
    $posisi = $urutan->search(fn ($s) => $s->code === $kode);
    $terkunci = (bool) $order->consultation?->locked_at;
    $pricing = $owner ? $order->pricing : null;
    $statusKap = ['available' => ['Tersedia', 'badge-green'], 'almost_full' => ['Hampir penuh', 'badge-sun'], 'full' => ['Penuh', 'badge-coral']][$kapasitas['status']];
    $dialogAwal = old('_dialog') ?: null;
    $pesanWa = '';
    if (auth()->user()->hasRole('Owner')) {
        $linkWa = \App\Services\WaLinkBuilder::buildCustomerContact($order, auth()->user()->name);
        parse_str(parse_url($linkWa, PHP_URL_QUERY) ?? '', $q);
        $pesanWa = $q['text'] ?? '';
    }
    $metode = ['transfer' => 'Transfer bank', 'qris' => 'QRIS'];
@endphp
<div x-data="{ dialog: @js($dialogAwal) }">
    <nav class="text-sm"><a href="{{ route('pesanan-masuk.index') }}" class="font-bold text-violet underline underline-offset-4">{{ $owner ? 'Pesanan' : 'Pesanan Masuk' }}</a> <span class="text-slate-500">/ <span class="font-mono">{{ $order->order_code }}</span></span></nav>

    <p class="eyebrow mt-3">Detail Pesanan</p>
    <h1 class="page-title">{{ $order->title }}</h1>
    <p class="page-sub flex flex-wrap items-center gap-2">
        <span class="tag font-mono">{{ $order->order_code }}</span>
        <x-status :code="$kode" :label="$order->status->label" />
        <span>Diajukan {{ $order->created_at->translatedFormat('d M') }}</span>
        @if ($order->created_via === 'admin') <span class="tag">Dibuat Admin{{ $order->createdBy ? ' · '.$order->createdBy->name : '' }}</span> @endif
    </p>

    @error('koreksi') <div class="mt-4 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">{{ $message }}</div> @enderror
    @error('status') <div class="mt-4 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">{{ $message }}</div> @enderror

    @if ($order->closure)
        <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm">
            <x-icon name="exclamation-circle" class="mt-0.5 size-5 shrink-0 text-lost" />
            <p><strong>Pesanan {{ $kode === 'ditolak' ? 'ditolak Owner' : 'dibatalkan' }}.</strong> Alasan: {{ $order->closure->reason?->label }}@if ($order->closure->reason_note) — {{ $order->closure->reason_note }}@endif</p>
        </div>
    @endif

    {{-- tahapan status --}}
    <ol class="card mt-5 grid grid-cols-3 gap-3 p-4 text-xs sm:grid-cols-6">
        @foreach ($urutan as $i => $s)
            <li>
                <div class="h-2.5 rounded-full border-2 border-ink {{ ! $tutup && $posisi !== false && $i < $posisi ? 'bg-lime' : (! $tutup && $posisi === $i ? 'bg-sun' : 'bg-white') }}"></div>
                <div class="mt-2 {{ ! $tutup && $posisi === $i ? 'font-bold' : 'text-slate-600' }}">{{ $s->label }}</div>
            </li>
        @endforeach
    </ol>

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1fr_380px]">
        {{-- kolom kiri --}}
        <div class="space-y-5">
            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Customer</h2>
                <div class="mt-4 flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-center gap-4">
                        <span class="flex size-14 items-center justify-center rounded-full border-2 border-ink bg-lime font-display text-xl font-extrabold">{{ $inisial }}</span>
                        <div>
                            <div class="font-bold">{{ $order->contact_name }}</div>
                            <div class="text-sm text-slate-500">{{ $profil->institution ?? 'Perorangan' }}</div>
                            <x-status-pelanggan :status="$profil->status" class="mt-1" />
                        </div>
                    </div>
                    @can('customer.view') <a href="{{ route('pelanggan.show', $order->customer) }}" class="btn-outline py-2 text-[13px]">Lihat profil pelanggan</a> @endcan
                </div>
                <dl class="mt-4 grid grid-cols-[100px_1fr] gap-y-2 text-sm">
                    <dt class="text-slate-500">Nomor HP</dt><dd class="font-mono font-semibold">{{ $order->contact_phone }}</dd>
                    <dt class="text-slate-500">Email</dt><dd class="font-semibold">{{ $order->customer->email }}</dd>
                </dl>

                @role('Owner')
                    <div class="mt-4 rounded-xl border-2 border-ink bg-lime-tint p-4">
                        <p class="flex items-center gap-2 text-sm font-semibold"><x-icon name="chat" class="size-4" /> Pesan WhatsApp yang akan terisi otomatis:</p>
                        <p class="mt-2 rounded-lg border-2 border-ink bg-white px-3 py-2 text-sm">{{ $pesanWa }}</p>
                        <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="btn-primary mt-3">Hubungi Customer via WhatsApp</a>
                    </div>
                @endrole
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Kebutuhan</h2>
                <div class="mt-3 flex items-center gap-3">
                    <x-ikon-layanan :layanan="$order->service" class="size-11!" />
                    <div><div class="font-bold">{{ $order->service->name }}</div><div class="text-xs text-slate-500">Tenggat diharapkan {{ $order->expected_deadline->translatedFormat('d M Y') }}</div></div>
                </div>
                <p class="mt-3 whitespace-pre-line text-sm">{{ $order->description }}</p>
                <dl class="mt-3 grid grid-cols-[110px_1fr] gap-y-2 text-sm">
                    <dt class="text-slate-500">Perkiraan anggaran</dt>
                    <dd class="font-semibold">{{ $order->budget_estimate ? $rp($order->budget_estimate).' (perkiraan, bukan harga final)' : '—' }}</dd>
                    @foreach ($order->extra_fields ?? [] as $kunci => $nilai)
                        @php $kolom = collect($order->service->extra_field_schema ?? [])->firstWhere('key', $kunci); @endphp
                        <dt class="text-slate-500">{{ $kolom['label'] ?? ucfirst($kunci) }}</dt><dd class="font-semibold">{{ $nilai }}</dd>
                    @endforeach
                </dl>
                <h3 class="mt-4 text-xs font-bold">Referensi dari customer</h3>
                <div class="mt-2"><x-referensi :order="$order" /></div>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Riwayat status</h2>
                <ol class="mt-4 space-y-4 border-l-2 border-ink pl-6">
                    @foreach ($order->statusHistories->sortBy('changed_at') as $riwayat)
                        <li class="relative">
                            <span class="absolute -left-[37px] top-0 flex size-7 items-center justify-center rounded-full border-2 border-ink {{ $loop->last ? 'bg-sun' : 'bg-lime' }}"><x-icon name="check" class="size-3.5" /></span>
                            <div class="font-bold">{{ $riwayat->from_status ? ($labelStatus[$riwayat->to_status] ?? $riwayat->to_status) : 'Pesanan diajukan' }}</div>
                            <div class="text-xs text-slate-500">{{ $riwayat->changed_at->translatedFormat('d M Y') }}</div>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        {{-- kolom kanan: kesepakatan --}}
        <div class="space-y-5">
            <section class="card p-5">
                <div class="flex items-center justify-between"><h2 class="font-display text-xl font-extrabold">Kesepakatan</h2>@if ($terkunci) <span class="tag"><x-icon name="lock" class="mr-1 size-3" /> Terkunci</span> @endif</div>

                {{-- 1. hasil konsultasi --}}
                <div class="mt-4 border-t border-line pt-4">
                    <h3 class="flex items-center gap-2 font-bold"><span class="flex size-6 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs">1</span> Hasil konsultasi @if ($terkunci) <x-icon name="lock" class="size-4" /> @endif</h3>
                    @if (auth()->user()->can('consult.note') && $order->bolehCatatKonsultasi())
                        <form method="POST" action="{{ route('konsultasi.simpan', $order) }}" class="mt-3">
                            @csrf
                            <label for="notes" class="label">Lingkup pekerjaan yang disepakati</label>
                            <textarea id="notes" name="notes" rows="3" class="field mt-1.5 @error('notes') border-lost @enderror">{{ old('notes', $order->consultation?->notes) }}</textarea>
                            @error('notes') <p class="err">{{ $message }}</p> @enderror
                            <label for="revision_terms" class="label mt-3">Ketentuan revisi</label>
                            <textarea id="revision_terms" name="revision_terms" rows="3" placeholder="Contoh: Revisi minor maksimal 2 kali." class="field mt-1.5">{{ old('revision_terms', $order->consultation?->revision_terms) }}</textarea>
                            <button type="submit" class="btn-outline mt-3">Simpan Catatan</button>
                            <p class="mt-2 text-xs text-slate-500">Boleh disimpan dulu. Status tetap Menunggu Konsultasi.</p>
                        </form>
                    @else
                        <p class="mt-1 text-xs text-slate-500">Diisi Owner · hanya-baca</p>
                        <h4 class="mt-3 text-xs font-bold">Lingkup pekerjaan</h4>
                        <p class="mt-1 whitespace-pre-line rounded-xl border-2 border-line bg-canvas px-3 py-2 text-sm">{{ $order->consultation?->notes ?: 'Belum diisi Owner.' }}</p>
                        <h4 class="mt-3 text-xs font-bold">Ketentuan revisi</h4>
                        <p class="mt-1 whitespace-pre-line rounded-xl border-2 border-line bg-canvas px-3 py-2 text-sm">{{ $order->consultation?->revision_terms ?: 'Belum diisi Owner.' }}</p>
                    @endif
                </div>

                {{-- 2. harga dan DP --}}
                <div class="mt-4 border-t border-line pt-4">
                    <h3 class="flex items-center gap-2 font-bold"><span class="flex size-6 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs">2</span> Harga akhir dan DP @if ($pricing) <x-icon name="lock" class="size-4" /> @endif</h3>
                    @can('price.set')
                        @if ($pricing)
                            <dl class="mt-3 divide-y divide-line rounded-xl border-2 border-line bg-canvas text-sm">
                                <div class="flex justify-between px-3 py-2"><dt class="text-slate-600">Harga akhir</dt><dd class="font-bold">{{ $rp($pricing->final_price) }}</dd></div>
                                <div class="flex justify-between px-3 py-2"><dt class="text-slate-600">DP</dt><dd class="font-bold">{{ $rp($pricing->dp_amount) }}</dd></div>
                                <div class="flex justify-between px-3 py-2"><dt class="text-slate-600">Sisa pelunasan</dt><dd class="font-bold">{{ $rp($pricing->sisaPelunasan()) }}</dd></div>
                                @if ($order->payments->isNotEmpty())
                                    <div class="flex justify-between px-3 py-2"><dt class="text-slate-600">Sisa tagihan sekarang</dt><dd class="font-bold">{{ $rp($order->sisaTagihan()) }}</dd></div>
                                @endif
                            </dl>
                            @if ($kode === 'menunggu_dp')
                                <button type="button" @click="dialog = 'ubah-harga'" class="btn-outline mt-3">Ubah harga</button>
                            @endif
                            @if ($order->pricingHistories->isNotEmpty())
                                <details class="mt-3 text-sm">
                                    <summary class="cursor-pointer font-bold">Riwayat perubahan harga ({{ $order->pricingHistories->count() }})</summary>
                                    <ul class="mt-2 space-y-2">
                                        @foreach ($order->pricingHistories as $h)
                                            <li class="rounded-lg border-2 border-line px-3 py-2 text-xs">
                                                {{ $rp($h->old_final_price) }} → <strong>{{ $rp($h->new_final_price) }}</strong>
                                                · DP {{ $h->old_dp_type === 'percent' ? $h->old_dp_value.'%' : $rp($h->old_dp_value) }} → <strong>{{ $h->new_dp_type === 'percent' ? $h->new_dp_value.'%' : $rp($h->new_dp_value) }}</strong>
                                                <div class="text-slate-500">{{ $h->changedBy?->name }} · {{ $h->changed_at->translatedFormat('d M Y H:i') }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endif
                        @elseif ($kode === 'menunggu_konsultasi')
                            <form method="POST" action="{{ route('harga.simpan', $order) }}" class="mt-3 space-y-3" x-data="{ harga: {{ (int) old('final_price', 0) }}, tipe: '{{ old('dp_type', 'percent') }}', nilai: {{ (float) old('dp_value', 50) }}, get dp() { return this.tipe === 'percent' ? Math.round(this.harga * this.nilai / 100) : Number(this.nilai || 0); }, rp(x) { return 'Rp' + Number(x || 0).toLocaleString('id-ID'); } }">
                                @csrf
                                <input type="hidden" name="_dialog" value="harga">
                                <div>
                                    <label for="final_price" class="label">Harga akhir (Rp)</label>
                                    <input id="final_price" name="final_price" type="number" min="1" x-model.number="harga" class="field mt-1.5 @error('final_price') border-lost @enderror">
                                    @error('final_price') <p class="err">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <span class="label">Jenis DP</span>
                                    <div class="mt-1.5 flex gap-2">
                                        <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white"><input type="radio" name="dp_type" value="percent" x-model="tipe" class="sr-only"> Persen (%)</label>
                                        <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white"><input type="radio" name="dp_type" value="nominal" x-model="tipe" class="sr-only"> Nominal (Rp)</label>
                                    </div>
                                    @error('dp_type') <p class="err">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="dp_value" class="label" x-text="tipe === 'percent' ? 'Besaran DP (%)' : 'Besaran DP (Rp)'">Besaran DP</label>
                                    <input id="dp_value" name="dp_value" type="number" min="1" step="any" x-model.number="nilai" class="field mt-1.5 @error('dp_value') border-lost @enderror">
                                    @error('dp_value') <p class="err">{{ $message }}</p> @enderror
                                </div>
                                <dl class="divide-y divide-line rounded-xl border-2 border-line bg-canvas text-sm">
                                    <div class="flex justify-between px-3 py-2"><dt class="text-slate-600">Harga akhir</dt><dd class="font-bold" x-text="rp(harga)">Rp0</dd></div>
                                    <div class="flex justify-between px-3 py-2"><dt class="text-slate-600">DP</dt><dd class="font-bold" x-text="rp(dp)">Rp0</dd></div>
                                    <div class="flex justify-between px-3 py-2"><dt class="text-slate-600">Sisa pelunasan</dt><dd class="font-bold" x-text="rp(harga - dp)">Rp0</dd></div>
                                </dl>
                                <button type="button" @click="dialog = 'konfirmasi-harga'" :disabled="! harga || ! nilai" class="btn-dark w-full">Tetapkan Harga dan DP</button>

                                <x-dialog name="konfirmasi-harga" title="Tetapkan harga dan DP?" eyebrow="Harga dan DP" size="max-w-md">
                                    <div class="space-y-4 px-5 py-5 sm:px-6">
                                        <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                                            <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
                                            <p><strong>Setelah ditetapkan, catatan terkunci dan customer langsung melihat tagihan.</strong> Tidak ada tombol setuju atau tolak. Customer membayar DP sebagai persetujuan.</p>
                                        </div>
                                        <dl class="divide-y divide-line rounded-xl border-2 border-ink text-sm">
                                            <div class="flex justify-between px-4 py-2.5"><dt class="text-slate-500">Pesanan</dt><dd class="font-semibold">{{ $order->order_code }} · {{ $order->title }}</dd></div>
                                            <div class="flex justify-between px-4 py-2.5"><dt class="text-slate-500">Harga akhir</dt><dd class="font-bold" x-text="rp(harga)"></dd></div>
                                            <div class="flex justify-between px-4 py-2.5"><dt class="text-slate-500">DP</dt><dd class="font-bold" x-text="rp(dp)"></dd></div>
                                            <div class="flex justify-between px-4 py-2.5"><dt class="text-slate-500">Sisa pelunasan</dt><dd class="font-bold" x-text="rp(harga - dp)"></dd></div>
                                        </dl>
                                    </div>
                                    <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                                        <button type="button" @click="dialog = null" class="btn-outline">Kembali mengubah</button>
                                        <button type="submit" class="btn-dark">Ya, tetapkan</button>
                                    </div>
                                </x-dialog>
                            </form>
                        @else
                            <p class="mt-2 text-sm text-slate-600">Harga belum ditetapkan.</p>
                        @endif
                    @else
                        {{-- Admin: tanpa nominal --}}
                        <div class="mt-3 flex items-start gap-3 rounded-xl border-2 border-line bg-[repeating-linear-gradient(135deg,#f5f2eb,#f5f2eb_8px,#ece6d9_8px,#ece6d9_16px)] px-4 py-3 text-sm">
                            <x-icon name="lock" class="mt-0.5 size-5 shrink-0" />
                            <p><strong>Nominal tidak tersedia untuk role Admin.</strong> Harga, DP, dan pelunasan hanya dapat dilihat Owner.</p>
                        </div>
                    @endcan
                    <div class="mt-3 flex items-center gap-2 text-sm font-semibold">Status pembayaran: @if ($tutup) <span class="badge badge-gray">Tidak ada tagihan</span> @else <x-status-bayar :status="$order->payment_status" /> @endif</div>
                </div>

                {{-- 3. pembayaran --}}
                @can('revenue.manage')
                    <div class="mt-4 border-t border-line pt-4">
                        <h3 class="flex items-center gap-2 font-bold"><span class="flex size-6 items-center justify-center rounded-full border-2 border-ink bg-lime text-xs">3</span> {{ $order->payment_status === 'unpaid' ? 'Catat DP diterima' : 'Pembayaran' }}</h3>

                        @if ($kode === 'menunggu_dp' && $pricing)
                            <p class="mt-2 text-sm text-slate-600">Setelah memeriksa dana masuk (transfer atau QRIS), catat DP agar proyek otomatis dibuat.</p>
                            <button type="button" @click="dialog = 'dp'" class="btn-primary mt-3">Catat DP Diterima</button>
                        @elseif ($order->payment_status === 'dp_received' && $pricing)
                            <p class="mt-2 text-sm text-slate-600">Sisa tagihan <strong>{{ $rp($order->sisaTagihan()) }}</strong>. Pelunasan boleh dicatat bertahap.</p>
                            <button type="button" @click="dialog = 'pelunasan'" class="btn-primary mt-3">Catat pelunasan</button>
                        @elseif (! $pricing && ! $tutup)
                            <p class="mt-2 text-sm text-slate-600">Tetapkan harga dan DP lebih dulu.</p>
                        @endif

                        @if ($order->payments->isNotEmpty())
                            <ul class="mt-4 space-y-3">
                                @foreach ($order->payments->sortBy('paid_at') as $bayar)
                                    @php $valid = $bayar->status === \App\Models\PaymentTransaction::VALID; @endphp
                                    <li class="rounded-xl border-2 border-ink p-3 text-sm {{ $valid ? '' : 'bg-paper opacity-70' }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="badge {{ $bayar->payment_type === 'dp' ? 'badge-tint' : 'badge-green' }}">{{ $bayar->payment_type === 'dp' ? 'DP' : 'Pelunasan' }}</span>
                                            <span class="font-bold {{ $valid ? '' : 'line-through' }}">{{ $rp($bayar->amount) }}</span>
                                        </div>
                                        <div class="mt-1 text-xs text-slate-500">{{ $bayar->paid_at->translatedFormat('d M Y') }} · {{ $metode[$bayar->method] ?? $bayar->method }} @unless ($valid) · <strong class="text-lost">Dibatalkan</strong>@if ($bayar->cancel_reason) ({{ $bayar->cancel_reason }})@endif @endunless</div>
                                        <div class="mt-2 flex flex-wrap items-center gap-2">
                                            @foreach ($bayar->proofs as $bukti)
                                                <a href="{{ route('bukti.unduh', $bukti) }}" class="inline-flex items-center gap-1.5 rounded-lg border-2 border-ink bg-white px-2.5 py-1 text-xs font-bold hover:bg-lime"><x-icon name="paper-clip" class="size-3.5" /> {{ $bukti->original_name }}</a>
                                            @endforeach
                                            @if ($valid) <button type="button" @click="dialog = 'koreksi-{{ $bayar->id }}'" class="text-xs font-bold text-violet underline underline-offset-4">Koreksi</button> @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endcan

                {{-- batal / tolak --}}
                @if (! $tutup && ($order->bolehPindahKe('dibatalkan') || $order->bolehPindahKe('ditolak')))
                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4">
                        @can('order.cancel') @if ($order->bolehPindahKe('dibatalkan')) <button type="button" @click="dialog = 'batal'" class="btn bg-white text-lost">Batalkan Pesanan</button> @endif @endcan
                        @role('Owner') @if ($order->bolehPindahKe('ditolak')) <button type="button" @click="dialog = 'tolak'" class="btn bg-white text-lost">Tolak Pesanan</button> @endif @endrole
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Hanya sebelum DP diterima. Alasan wajib diisi.</p>
                @elseif (! $tutup)
                    <div class="mt-4 flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
                        <x-icon name="info" class="mt-0.5 size-5 shrink-0" /> <p><strong>Pesanan tidak dapat dibatalkan.</strong> DP sudah diterima, jadi pesanan berlanjut sebagai proyek.</p>
                    </div>
                @endif
            </section>

            @if (! $tutup && in_array($kode, ['menunggu_konsultasi', 'menunggu_dp']))
                <section class="card p-5">
                    <h2 class="flex items-center gap-2 font-display text-lg font-extrabold"><x-icon name="calendar" class="size-5" /> Kapasitas minggu tenggat</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ $kapasitas['awal_minggu']->translatedFormat('d M') }}–{{ $kapasitas['akhir_minggu']->translatedFormat('d M Y') }}</p>
                    <div class="mt-3 flex items-center justify-between text-sm"><span>Terisi <strong>{{ $kapasitas['terisi'] }}</strong> dari <strong>{{ $kapasitas['kapasitas'] }}</strong></span><span class="badge {{ $statusKap[1] }}">{{ $statusKap[0] }}</span></div>
                    @if ($kapasitas['status'] === 'full') <p class="mt-2 text-xs font-semibold text-lost">Slot minggu ini penuh. Pertimbangkan menggeser tenggat atau menolak pesanan.</p> @endif
                </section>
            @endif

            @if ($order->project && $owner)
                <a href="{{ route('pendapatan.proyek', $order->project) }}" class="btn-outline w-full">Lihat pendapatan proyek</a>
            @endif
        </div>
    </div>

    {{-- ===== dialog ===== --}}
    @if ($pricing && $kode === 'menunggu_dp')
        <x-dialog name="ubah-harga" title="Ubah harga dan DP" :eyebrow="$order->order_code" size="max-w-md">
            <form method="POST" action="{{ route('harga.ubah', $order) }}" x-data="{ harga: {{ (int) old('final_price', $pricing->final_price) }}, tipe: '{{ old('dp_type', $pricing->dp_type) }}', nilai: {{ (float) old('dp_value', $pricing->dp_value) }}, get dp() { return this.tipe === 'percent' ? Math.round(this.harga * this.nilai / 100) : Number(this.nilai || 0); }, rp(x) { return 'Rp' + Number(x || 0).toLocaleString('id-ID'); } }">
                @csrf <input type="hidden" name="_dialog" value="ubah-harga">
                <div class="space-y-4 px-5 py-5 sm:px-6">
                    <x-galat dialog="ubah-harga" />
                    <div><label class="label">Harga akhir (Rp)</label><input name="final_price" type="number" min="1" x-model.number="harga" class="field mt-1.5"></div>
                    <div>
                        <span class="label">Jenis DP</span>
                        <div class="mt-1.5 flex gap-2">
                            <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white"><input type="radio" name="dp_type" value="percent" x-model="tipe" class="sr-only"> Persen (%)</label>
                            <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white"><input type="radio" name="dp_type" value="nominal" x-model="tipe" class="sr-only"> Nominal (Rp)</label>
                        </div>
                    </div>
                    <div><label class="label">Besaran DP</label><input name="dp_value" type="number" min="1" step="any" x-model.number="nilai" class="field mt-1.5"></div>
                    <p class="rounded-xl border-2 border-line bg-canvas px-3 py-2 text-sm">DP menjadi <strong x-text="rp(dp)"></strong>, sisa pelunasan <strong x-text="rp(harga - dp)"></strong>. Perubahan dicatat di riwayat harga.</p>
                </div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Batal</button><button type="submit" class="btn-dark">Simpan perubahan</button></div>
            </form>
        </x-dialog>
    @endif

    @can('revenue.manage')
        @if ($pricing && $kode === 'menunggu_dp')
        <x-dialog name="dp" title="Catat DP diterima" eyebrow="Pembayaran" size="max-w-md">
            <form method="POST" action="{{ route('pembayaran.dp', $order) }}" enctype="multipart/form-data">
                @csrf <input type="hidden" name="_dialog" value="dp">
                <div class="space-y-4 px-5 py-5 sm:px-6">
                    <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm"><x-icon name="info" class="mt-0.5 size-5 shrink-0" /> Periksa dulu dana masuk di rekening atau QRIS. Setelah dicatat, proyek dibuat otomatis dan status pelanggan diperbarui.</div>
                    <x-galat dialog="dp" />
                    @include('pesanan-masuk._isian-bayar', ['nominal' => $pricing->dp_amount, 'petunjuk' => 'Besaran DP yang ditetapkan: '.$rp($pricing->dp_amount)])
                </div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Batal</button><button type="submit" class="btn-dark">Catat DP diterima</button></div>
            </form>
        </x-dialog>
        @endif

        @if ($pricing && $order->payment_status === 'dp_received')
        <x-dialog name="pelunasan" title="Catat pelunasan" eyebrow="Pembayaran" size="max-w-md">
            <form method="POST" action="{{ route('pembayaran.pelunasan', $order) }}" enctype="multipart/form-data">
                @csrf <input type="hidden" name="_dialog" value="pelunasan">
                <div class="space-y-4 px-5 py-5 sm:px-6">
                    <x-galat dialog="pelunasan" />
                    @include('pesanan-masuk._isian-bayar', ['nominal' => $order->sisaTagihan(), 'petunjuk' => 'Sisa tagihan: '.$rp($order->sisaTagihan()).'. Nominal lebih kecil dicatat sebagai pelunasan bertahap.'])
                </div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Batal</button><button type="submit" class="btn-dark">Catat pelunasan</button></div>
            </form>
        </x-dialog>
        @endif

        @foreach ($order->payments->where('status', \App\Models\PaymentTransaction::VALID) as $bayar)
            <x-dialog name="koreksi-{{ $bayar->id }}" :title="'Koreksi '.($bayar->payment_type === 'dp' ? 'DP' : 'pelunasan')" :eyebrow="$order->order_code" size="max-w-md">
                <form method="POST" action="{{ route('pembayaran.koreksi', $bayar) }}" enctype="multipart/form-data" x-data="{ aksi: '{{ $bayar->payment_type === 'dp' ? 'koreksi' : old('aksi', 'koreksi') }}' }">
                    @csrf <input type="hidden" name="_dialog" value="koreksi-{{ $bayar->id }}">
                    <div class="space-y-4 px-5 py-5 sm:px-6">
                        <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm"><x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" /> Pencatatan lama tidak ditimpa: transaksi lama dibatalkan, koreksinya dicatat sebagai transaksi baru.</div>
                        <x-galat dialog="koreksi-{{ $bayar->id }}" />
                        <div>
                            <span class="label">Tindakan</span>
                            <div class="mt-1.5 flex gap-2">
                                <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white"><input type="radio" name="aksi" value="koreksi" x-model="aksi" class="sr-only"> Koreksi nominal</label>
                                @if ($bayar->payment_type !== 'dp') <label class="chip cursor-pointer has-[input:checked]:bg-ink has-[input:checked]:text-white"><input type="radio" name="aksi" value="batal" x-model="aksi" class="sr-only"> Batalkan saja</label> @endif
                            </div>
                        </div>
                        <div><label class="label">Alasan</label><textarea name="cancel_reason" rows="2" class="field mt-1.5">{{ old('_dialog') === 'koreksi-'.$bayar->id ? old('cancel_reason') : '' }}</textarea></div>
                        <div x-show="aksi === 'koreksi'" x-cloak class="space-y-4">
                            @include('pesanan-masuk._isian-bayar', ['nominal' => $bayar->amount, 'petunjuk' => null, 'tanggal' => $bayar->paid_at->toDateString(), 'cara' => $bayar->method])
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Batal</button><button type="submit" class="btn-dark">Simpan</button></div>
                </form>
            </x-dialog>
        @endforeach
    @endcan

    @can('order.cancel')
        @if (! $tutup && $order->bolehPindahKe('dibatalkan'))
        <x-dialog name="batal" title="{{ $order->order_code }} · {{ $order->title }}" eyebrow="Batalkan pesanan" size="max-w-md">
            <form method="POST" action="{{ route('pesanan-masuk.batal', $order) }}">
                @csrf <input type="hidden" name="_dialog" value="batal">
                <div class="space-y-4 px-5 py-5 sm:px-6">
                    <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm"><x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" /> Pesanan yang dibatalkan tidak dapat diaktifkan lagi. Pembatalan hanya atas permintaan customer dan hanya sebelum DP diterima.</div>
                    <x-galat dialog="batal" />
                    <div><label class="label">Alasan</label>
                        <select name="reason_id" class="field mt-1.5"><option value="">Pilih alasan</option>@foreach ($alasanBatal as $a) <option value="{{ $a->id }}" @selected((string) old('reason_id') === (string) $a->id && old('_dialog') === 'batal')>{{ $a->label }}</option> @endforeach</select></div>
                    <div><label class="label">Keterangan alasan</label><textarea name="reason_note" rows="3" placeholder="Contoh: Customer meminta pembatalan via WhatsApp karena acara diundur." class="field mt-1.5">{{ old('_dialog') === 'batal' ? old('reason_note') : '' }}</textarea>
                        <p class="mt-1 text-xs text-slate-500">Tersimpan bersama waktu dan nama pelaku: {{ auth()->user()->name }}.</p></div>
                </div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Kembali</button><button type="submit" class="btn-danger">Konfirmasi pembatalan</button></div>
            </form>
        </x-dialog>
        @endif
    @endcan

    @role('Owner')
        @if (! $tutup && $order->bolehPindahKe('ditolak'))
        <x-dialog name="tolak" title="{{ $order->order_code }} · {{ $order->title }}" eyebrow="Tolak pesanan" size="max-w-md">
            <form method="POST" action="{{ route('pesanan-masuk.tolak', $order) }}">
                @csrf <input type="hidden" name="_dialog" value="tolak">
                <div class="space-y-4 px-5 py-5 sm:px-6">
                    <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm"><x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" /> Dipakai bila kapasitas penuh atau tenggat terlalu singkat. Customer menerima notifikasi.</div>
                    <x-galat dialog="tolak" />
                    <div><label class="label">Alasan</label>
                        <select name="reason_id" class="field mt-1.5"><option value="">Pilih alasan</option>@foreach ($alasanTolak as $a) <option value="{{ $a->id }}" @selected((string) old('reason_id') === (string) $a->id && old('_dialog') === 'tolak')>{{ $a->label }}</option> @endforeach</select></div>
                    <div><label class="label">Keterangan alasan</label><textarea name="reason_note" rows="3" class="field mt-1.5">{{ old('_dialog') === 'tolak' ? old('reason_note') : '' }}</textarea></div>
                </div>
                <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6"><button type="button" @click="dialog = null" class="btn-outline">Kembali</button><button type="submit" class="btn-danger">Tolak pesanan</button></div>
            </form>
        </x-dialog>
        @endif
    @endrole
</div>
@endsection