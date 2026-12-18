@extends('layouts.app')
@section('title', 'Chat '.$chat->project->order->order_code)
@section('heading', 'Chat Proyek')

@section('content')
@php
    $proyek = $chat->project;
    $order = $proyek->order;
    $saya = auth()->user();
    $customer = $saya->hasRole('Customer');
    $jumlahRevisi = $proyek->statusHistories->where('to_status', 'revisi')->count();
    $jenis = [
        'question' => ['Pertanyaan', 'badge-sky'],
        'revision_request' => ['Permintaan revisi', 'badge-pink'],
        'reply' => ['Balasan', 'badge-tint'],
    ];
@endphp
<a href="{{ route('chat.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink">
    <x-icon name="arrow-left" class="size-3.5" /> Semua chat
</a>

<div class="mt-3 grid items-start gap-5 lg:grid-cols-[280px_1fr]">
    {{-- daftar chat --}}
    <aside class="card hidden max-h-[75vh] overflow-y-auto p-2 lg:block">
        @foreach ($daftarChat as $peserta)
            @php $o = $peserta->chat->project->order; $aktif = $peserta->chat->id === $chat->id; $belum = $aktif ? 0 : $peserta->jumlahBelumDibaca(); @endphp
            <a href="{{ route('chat.show', $peserta->chat) }}" class="mb-1 block rounded-xl border-2 px-3 py-2.5 text-sm {{ $aktif ? 'border-ink bg-lime shadow-hard-sm' : 'border-transparent hover:border-ink' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-semibold">{{ $o->order_code }}</span>
                    @if ($belum > 0) <span class="rounded-full bg-coral px-1.5 text-[10px] font-bold leading-4">{{ $belum }}</span> @endif
                </div>
                <div class="truncate font-bold">{{ $o->title }}</div>
            </a>
        @endforeach
    </aside>

    <section class="card flex flex-col">
        <header class="border-b border-line p-5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono text-xs font-semibold">{{ $order->order_code }}</span>
                <x-status :code="$proyek->status->code" :label="$proyek->status->label" />
                @if ($hanyaBaca) <span class="badge badge-gray"><x-icon name="lock" class="size-3" /> Hanya baca</span> @endif
            </div>
            <h1 class="mt-1 font-display text-2xl font-extrabold leading-tight">{{ $order->title }}</h1>
            <p class="text-sm text-slate-500">
                @if ($customer) Tim desain: <span class="font-semibold text-ink">{{ $proyek->namaTim() ?: '—' }}</span>
                @else Customer: <span class="font-semibold text-ink">{{ $order->contact_name }}</span> · Tim: <span class="font-semibold text-ink">{{ $proyek->namaTim() }}</span> @endif
            </p>
            <div class="mt-3 rounded-xl border-2 border-ink bg-warn-tint px-4 py-3 text-sm">
                <div class="font-bold">Ketentuan revisi{{ $jumlahRevisi ? ' · sudah '.$jumlahRevisi.' kali masuk revisi' : '' }}</div>
                <p class="mt-0.5 whitespace-pre-line">{{ $order->consultation?->revision_terms ?: 'Belum ada ketentuan revisi yang dicatat.' }}</p>
            </div>
        </header>

        <div data-scroll-bottom class="max-h-[55vh] min-h-64 space-y-4 overflow-y-auto bg-canvas/60 p-5">
            @forelse ($chat->messages as $pesan)
                @php $milikSaya = $pesan->sender_id === $saya->id; [$namaJenis, $kelasJenis] = $jenis[$pesan->message_type] ?? ['Pesan', 'badge-gray']; @endphp
                <div class="flex {{ $milikSaya ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] sm:max-w-[70%]">
                        <div class="mb-1 flex flex-wrap items-center gap-2 text-xs {{ $milikSaya ? 'justify-end' : '' }}">
                            <span class="font-bold">{{ $milikSaya ? 'Anda' : $pesan->sender->name }}</span>
                            <span class="badge {{ $kelasJenis }}">{{ $namaJenis }}</span>
                        </div>
                        <div class="rounded-2xl border-2 border-ink px-4 py-3 text-sm {{ $milikSaya ? 'bg-lime' : 'bg-white' }} {{ $pesan->message_type === 'revision_request' ? 'ring-4 ring-pink-200' : '' }}">
                            <p class="whitespace-pre-line break-words">{{ $pesan->body }}</p>
                            @foreach ($pesan->attachments as $lampiran)
                                <a href="{{ route('chat.unduh', $lampiran) }}" class="mt-2 inline-flex items-center gap-2 rounded-lg border-2 border-ink bg-white px-3 py-1.5 text-xs font-bold hover:bg-lime">
                                    <x-icon name="paper-clip" class="size-4" /> {{ $lampiran->original_name }}
                                </a>
                            @endforeach
                        </div>
                        <div class="mt-1 text-[11px] text-slate-500 {{ $milikSaya ? 'text-right' : '' }}">{{ $pesan->created_at->translatedFormat('d M, H:i') }}</div>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-sm text-slate-600">Belum ada pesan. Mulai percakapan di bawah.</div>
            @endforelse
        </div>

        @if ($hanyaBaca)
            <div class="flex items-center gap-3 border-t-2 border-ink bg-paper p-4 text-sm">
                <x-icon name="lock" class="size-5 shrink-0" /> Proyek sudah Selesai, jadi chat ini hanya bisa dibaca.
            </div>
        @else
            <form method="POST" action="{{ route('chat.kirim', $chat) }}" enctype="multipart/form-data" class="border-t-2 border-ink bg-paper p-4">
                @csrf
                <label for="body" class="sr-only">Pesan</label>
                <textarea id="body" name="body" rows="3" placeholder="{{ $customer ? 'Tulis pertanyaan atau permintaan revisi...' : 'Tulis balasan untuk customer...' }}" class="field @error('body') border-lost @enderror">{{ old('body') }}</textarea>
                @error('body') <p class="err">{{ $message }}</p> @enderror

                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="space-y-2">
                        <div>
                            <label for="lampiran" class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold"><x-icon name="paper-clip" class="size-4" /> Lampirkan gambar</label>
                            <input id="lampiran" name="lampiran" type="file" accept=".jpg,.jpeg,.png" class="mt-1 block text-xs file:mr-3 file:rounded-lg file:border-2 file:border-ink file:bg-white file:px-3 file:py-1 file:text-xs file:font-bold hover:file:bg-lime">
                            <p class="mt-0.5 text-[11px] text-slate-500">JPG atau PNG, maksimal 2 MB.</p>
                            @error('lampiran') <p class="err">{{ $message }}</p> @enderror
                        </div>
                        @if ($customer)
                            <label class="flex items-center gap-2 text-sm font-semibold">
                                <input type="checkbox" name="permintaan_revisi" value="1" @checked(old('permintaan_revisi')) class="size-4 rounded border-2 border-ink accent-violet">
                                Tandai sebagai permintaan revisi
                            </label>
                        @endif
                    </div>
                    <button type="submit" class="btn-dark"><x-icon name="paper-airplane" class="size-4" /> Kirim</button>
                </div>
            </form>
        @endif
    </section>
</div>
@endsection