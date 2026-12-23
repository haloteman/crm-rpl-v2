@extends('layouts.app')
@section('title', $project->order->order_code)
@section('heading', 'Proyek Saya')

@section('content')
@php
    $order = $project->order;
    $final = $project->status->is_final;
    $terlambat = $project->status->code !== 'selesai' && $project->sisaHari() < 0;
    $adaErrorProgres = $errors->hasAny(['tahap', 'tahap.*', 'note', 'lampiran_file', 'lampiran_link']);
    $dialogAwal = $errors->has('status') ? 'galat-status' : ($adaErrorProgres ? 'progres' : '');
    $pembaruanTerakhir = $project->progressUpdates->first();
    $punyaLampiran = $project->progressUpdates->contains(fn ($u) => $u->attachments->isNotEmpty());
    $pj = $project->designer_id === auth()->id();
    $minTahap = $project->stages->pluck('percentage', 'id');
    $isiTahap = $project->stages->mapWithKeys(fn ($t) => [$t->id => (int) old('tahap.'.$t->id, $t->percentage)]);
@endphp
<div x-data="{ dialog: @js($dialogAwal ?: null) }">
    <nav class="text-sm"><a href="{{ route('proyek-saya.index') }}" class="font-bold text-violet underline underline-offset-4">Proyek Saya</a> <span class="text-slate-500">/ <span class="font-mono">{{ $order->order_code }}</span></span></nav>

    <div class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <x-status :code="$project->status->code" :label="$project->status->label" />
                <span class="tag">{{ $order->service->name }}</span>
                @if ($terlambat) <span class="badge badge-coral">terlambat {{ abs($project->sisaHari()) }} hari</span> @endif
            </div>
            <h1 class="page-title mt-2">{{ $order->title }}</h1>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($project->chat)
                <a href="{{ route('chat.show', $project->chat) }}" class="btn-outline"><x-icon name="chat" class="size-4" /> Buka Chat</a>
            @endif
            @unless ($final)
                <button type="button" @click="dialog = 'progres'" class="btn-primary"><x-icon name="arrow-up-tray" class="size-4" /> Perbarui Progres</button>
                @if ($pj)
                <button type="button" @click="dialog = 'revisi'" class="btn-outline">Tandai Revisi</button>
                <button type="button" @click="dialog = 'selesai'" class="btn-dark">Tandai Selesai</button>
                @endif
            @endunless
        </div>
    </div>

    @if ($final)
        <div class="mt-5 flex items-start gap-3 rounded-xl border-2 border-ink bg-lime-tint px-4 py-3 text-sm font-medium">
            <x-icon name="lock" class="mt-0.5 size-5 shrink-0" /> Proyek sudah Selesai. Hasil akhir terbuka bagi customer dan proyek tidak dapat diubah lagi.
        </div>
    @endif

    <div class="mt-6 grid items-start gap-5 lg:grid-cols-[1fr_340px]">
        <div class="space-y-5">
            <x-tahapan :project="$project" />

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Brief pesanan</h2>
                <p class="mt-2 whitespace-pre-line text-sm">{{ $order->description }}</p>
                <h3 class="mt-4 text-xs font-bold">Referensi</h3>
                <div class="mt-2"><x-referensi :order="$order" /></div>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Riwayat pembaruan</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($project->progressUpdates as $u)
                        <div class="flex gap-4 rounded-xl border-2 border-ink bg-white p-4">
                            <div class="w-14 shrink-0">
                                <div class="font-display text-2xl font-extrabold leading-none">{{ $u->percentage }}%</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $u->created_at->translatedFormat('d M') }}</div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 font-bold">
                                    {{ $u->stage }}
                                    @if ($u->stage === 'Ditandai Revisi') <x-status code="revisi" label="Revisi" /> @endif
                                </div>
                                <div class="mt-1.5"><x-pengisi :update="$u" /></div>
                                @if ($u->note) <p class="mt-1 whitespace-pre-line text-sm">{{ $u->note }}</p> @endif
                                @if ($u->attachments->isNotEmpty())
                                    <div class="mt-2 flex flex-wrap gap-2">@foreach ($u->attachments as $lampiran) <x-lampiran :lampiran="$lampiran" /> @endforeach</div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="rounded-xl border-2 border-dashed border-ink p-6 text-center text-sm text-slate-600">Belum ada pembaruan. Klik <strong>Perbarui Progres</strong> untuk mencatat pekerjaan pertama.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="space-y-5">
            <section class="card bg-warn-tint p-5">
                <h2 class="flex items-center gap-2 font-display text-xl font-extrabold"><x-icon name="lock" class="size-5" /> Ketentuan revisi yang disepakati</h2>
                <p class="mt-2 whitespace-pre-line text-sm font-semibold">{{ $order->consultation?->revision_terms ?: 'Belum ada ketentuan revisi yang dicatat.' }}</p>
                <p class="mt-3 text-xs text-slate-600">Dicatat Owner saat konsultasi. Hanya-baca.</p>
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Ringkasan</h2>
                <dl class="mt-3 grid grid-cols-[90px_1fr] gap-y-2 text-sm">
                    <dt class="text-slate-500">Layanan</dt><dd class="font-semibold">{{ $order->service->name }}</dd>
                    <dt class="text-slate-500">Customer</dt><dd class="font-semibold">{{ $order->customer->name }}</dd>
                    <dt class="text-slate-500">Tim</dt><dd class="font-semibold">{{ $project->namaTim() ?: '—' }}</dd>
                    <dt class="text-slate-500">PJ</dt><dd class="font-semibold">{{ $project->designer?->name ?? '—' }}</dd>
                    <dt class="text-slate-500">Tenggat</dt><dd class="font-semibold">{{ $project->deadline->translatedFormat('d M Y') }} @unless ($final) · {{ $project->sisaHari() < 0 ? 'terlambat '.abs($project->sisaHari()).' hari' : $project->sisaHari().' hari lagi' }} @endunless</dd>
                    <dt class="text-slate-500">Diperbarui</dt><dd class="font-semibold">{{ $project->updated_at->translatedFormat('d M') }}</dd>
                </dl>
                <div class="mt-4 text-xs font-bold">Progres</div>
                <x-progress :value="$project->progress_percentage" :late="$terlambat" class="mt-1" />
            </section>

            <section class="card p-5">
                <h2 class="font-display text-xl font-extrabold">Riwayat penugasan</h2>
                <ol class="mt-4 space-y-4">
                    @foreach ($project->assignments->sortByDesc('assigned_at') as $a)
                        <li class="flex gap-3">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-full border-2 border-ink {{ $a->assignment_type === 'transfer' ? 'bg-sun' : 'bg-lime' }}">
                                <x-icon :name="$a->assignment_type === 'transfer' ? 'arrows-right-left' : 'plus'" class="size-3.5" />
                            </span>
                            <div class="text-sm">
                                <div class="font-bold">{{ $a->assignment_type === 'transfer' ? 'Masuk tim (perubahan)' : 'Penugasan awal' }}: {{ $a->designer->name }}</div>
                                <div class="text-xs text-slate-500">{{ $a->assigned_at->translatedFormat('d M Y') }}</div>
                                @if ($a->note) <p class="mt-1">{{ $a->note }}</p> @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
                <x-icon name="info" class="mt-0.5 size-5 shrink-0" /> Harga dan pembayaran tidak ditampilkan untuk Desainer.
            </div>
        </div>
    </div>

    @unless ($final)
    {{-- dialog: perbarui progres --}}
    <x-dialog name="progres" :title="$order->order_code.' · '.$order->title" eyebrow="Perbarui Progres">
        <form method="POST" action="{{ route('proyek-saya.progres', $project) }}" enctype="multipart/form-data" x-data="{ n: @js($isiTahap), min: @js($minTahap) }">
            @csrf
            <div class="space-y-4 px-5 py-5 sm:px-6">
                <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-sky-100 px-4 py-3 text-sm">
                    <x-icon name="info" class="mt-0.5 size-5 shrink-0" /> Pembaruan ini langsung terlihat di tracking customer.
                </div>

                <div>
                    <div class="label">Progres tiap tahap</div>
                    <div class="mt-1.5 space-y-4">
                        @foreach ($project->stages as $t)
                            <div>
                                <label for="tahap-{{ $t->id }}" class="text-sm font-semibold">{{ $t->name }}</label>
                                <div class="mt-1 flex items-center gap-4">
                                    <input type="range" :min="min[{{ $t->id }}]" max="100" x-model.number="n[{{ $t->id }}]" class="h-2 flex-1 accent-violet" aria-label="Geser progres {{ $t->name }}">
                                    <div class="flex items-center gap-1.5">
                                        <input id="tahap-{{ $t->id }}" name="tahap[{{ $t->id }}]" type="number" :min="min[{{ $t->id }}]" max="100" x-model.number="n[{{ $t->id }}]" @change="n[{{ $t->id }}] = Math.min(100, Math.max(min[{{ $t->id }}], Math.round(n[{{ $t->id }}]) || 0))" class="field w-20 text-center font-bold">
                                        <span class="font-bold">%</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Semua tahap tersimpan. Progres yang sudah disimpan tidak bisa diturunkan.</p>
                    @error('tahap') <p class="err">{{ $message }}</p> @enderror
                    @error('tahap.*') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="note" class="label">Catatan <span class="tag ml-1">Opsional</span></label>
                    <textarea id="note" name="note" rows="3" class="field mt-1.5 @error('note') border-lost @enderror">{{ old('note') }}</textarea>
                    @error('note') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="lampiran_file" class="label">Lampiran <span class="tag ml-1">Opsional</span></label>
                    <div class="mt-1.5 rounded-xl border-2 border-dashed border-ink p-4 text-center">
                        <x-icon name="arrow-up-tray" class="mx-auto size-5" />
                        <p class="mt-1 text-sm font-bold">Unggah file bukti progres</p>
                        <p class="text-xs text-slate-500">JPG, PNG, atau PDF. Maksimal 10 MB.</p>
                        <input id="lampiran_file" name="lampiran_file" type="file" accept=".jpg,.jpeg,.png,.pdf" class="mt-3 block w-full text-sm file:mr-3 file:rounded-lg file:border-2 file:border-ink file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-bold hover:file:bg-lime">
                    </div>
                    @error('lampiran_file') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="lampiran_link" class="label">Atau tempel tautan hasil</label>
                    <input id="lampiran_link" name="lampiran_link" type="url" value="{{ old('lampiran_link') }}" placeholder="https://drive.google.com/..." class="field mt-1.5 @error('lampiran_link') border-lost @enderror">
                    <p class="mt-1 text-xs text-slate-500">Untuk file besar seperti video, unggah ke penyimpanan lain lalu tempel tautannya di sini.</p>
                    @error('lampiran_link') <p class="err">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                <button type="submit" class="btn-dark">Simpan pembaruan</button>
            </div>
        </form>
    </x-dialog>

    {{-- dialog: tandai revisi --}}
    <x-dialog name="revisi" :title="$order->order_code.' · '.$order->title" eyebrow="Tandai Revisi" size="max-w-md">
        <form method="POST" action="{{ route('proyek-saya.revisi', $project) }}">
            @csrf
            <div class="space-y-4 px-5 py-5 sm:px-6">
                <p class="text-sm">Tandai Revisi dipakai saat customer meminta perubahan. Statusnya akan terlihat di tracking customer.</p>
                <div>
                    <label for="note-revisi" class="label">Catatan <span class="tag ml-1">Opsional</span></label>
                    <textarea id="note-revisi" name="note" rows="3" placeholder="Contoh: Customer meminta ukuran judul diperbesar." class="field mt-1.5"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                <button type="submit" class="btn-dark">Tandai Revisi</button>
            </div>
        </form>
    </x-dialog>

    {{-- dialog: tandai selesai --}}
    <x-dialog name="selesai" :title="$order->order_code.' · '.$order->title" eyebrow="Tandai Selesai" size="max-w-md">
        <form method="POST" action="{{ route('proyek-saya.selesai', $project) }}">
            @csrf
            <div class="space-y-4 px-5 py-5 sm:px-6">
                <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                    <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0" />
                    <p><strong>Pastikan hasil akhir sudah dilampirkan pada pembaruan progres.</strong> Setelah Selesai, hasil akhir terbuka bagi customer dan proyek tidak dapat diubah lagi.</p>
                </div>
                <dl class="divide-y divide-line rounded-xl border-2 border-ink text-sm">
                    <div class="flex justify-between gap-4 px-4 py-2.5"><dt class="text-slate-500">Pembaruan terakhir</dt><dd class="text-right font-semibold">@if ($pembaruanTerakhir) {{ $pembaruanTerakhir->created_at->translatedFormat('d M') }} · {{ $pembaruanTerakhir->percentage }}% · {{ $pembaruanTerakhir->stage }} @else Belum ada @endif</dd></div>
                    <div class="flex items-center justify-between gap-4 px-4 py-2.5"><dt class="text-slate-500">Lampiran hasil</dt><dd>@if ($punyaLampiran) <span class="badge badge-green">Terlampir</span> @else <span class="badge badge-red">Belum ada</span> @endif</dd></div>
                </dl>
            </div>
            <div class="flex justify-end gap-2 border-t border-line bg-paper px-5 py-4 sm:px-6">
                <button type="button" @click="dialog = null" class="btn-outline">Batal</button>
                <button type="submit" class="btn-dark">Konfirmasi selesai</button>
            </div>
        </form>
    </x-dialog>

    {{-- dialog: status tidak sesuai urutan --}}
    <x-dialog name="galat-status" title="Status tidak sesuai urutan" eyebrow="Perubahan status" size="max-w-md">
        <div class="space-y-4 px-5 py-5 sm:px-6">
            <div class="flex items-start gap-3 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm">
                <x-icon name="exclamation-triangle" class="mt-0.5 size-5 shrink-0 text-lost" />
                <p>@error('status') <strong>{{ $message }}.</strong> @enderror Proyek berstatus <strong>{{ $project->status->label }}</strong>. Perbarui progres lalu tandai Selesai.</p>
            </div>
        </div>
        <div class="flex justify-end border-t border-line bg-paper px-5 py-4 sm:px-6">
            <button type="button" @click="dialog = null" class="btn-primary">Mengerti</button>
        </div>
    </x-dialog>
    @endunless
</div>
@endsection
