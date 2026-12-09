@extends('layouts.app')
@section('title', $order->order_code)
@section('heading', 'Pesanan Saya')

@section('content')
<a href="{{ route('pesanan.index') }}" class="tautan-balik">
    <x-icon name="arrow-left" class="ikon ikon-kecil" /> Kembali ke pesanan saya
</a>

<div class="kepala-halaman">
    <div>
        <p class="label-atas">Detail Pesanan</p>
        <h1 class="judul-halaman">{{ $order->title }}</h1>
        <p class="sub-judul">
            <span class="kode">{{ $order->order_code }}</span> ·
            <span class="lencana lencana-biru">{{ $order->status->customer_label }}</span> ·
            Diajukan {{ $order->created_at->translatedFormat('d M Y') }}
        </p>
    </div>
</div>

@if ($order->closure)
    <section class="kartu kartu-angka latar-merah-muda" style="margin-bottom: 20px; color: var(--tinta);">
        <h2 style="font-size: 18px;">Pesanan {{ strtolower($order->status->customer_label) }}</h2>
        <p class="teks-kecil" style="margin-top: 4px;"><b>{{ $order->closure->reason->label }}.</b> {{ $order->closure->reason_note }}</p>
    </section>
@endif

<div class="grid-detail">
    <section class="kartu kartu-angka">
        <h2 style="font-size: 18px;">Kebutuhan</h2>
        <dl class="daftar-detail" style="font-size: 14px;">
            <dt>Layanan</dt><dd>{{ $order->service->name }}</dd>
            <dt>Tenggat diharapkan</dt><dd>{{ $order->expected_deadline->translatedFormat('d M Y') }}</dd>
            <dt>Perkiraan anggaran</dt>
            <dd>{{ $order->budget_estimate ? 'Rp'.number_format($order->budget_estimate, 0, ',', '.').' (perkiraan, bukan harga final)' : '—' }}</dd>
        </dl>
        <p class="teks-kecil jarak-atas" style="white-space: pre-line;">{{ $order->description }}</p>
        @include('pesanan.referensi')
    </section>

    <div class="tumpuk">
        @if (! $order->status->is_final)
            <section class="kartu kartu-angka">
                <h2 style="font-size: 18px;">Konsultasi</h2>
                <p class="teks-kecil teks-redup" style="margin-top: 4px;">Bahas kebutuhan dan harga dengan Owner lewat WhatsApp.</p>
                <a href="{{ \App\Services\WaLinkBuilder::buildOwnerConsultation($order) }}" target="_blank" rel="noopener" class="tombol tombol-utama tombol-penuh jarak-atas">Lanjut Konsultasi via WhatsApp</a>
            </section>
        @endif

        @if ($order->pricing)
            <section class="kartu kartu-angka">
                <h2 style="font-size: 18px;">Tagihan</h2>
                <dl class="daftar-detail daftar-detail-rapat">
                    <dt>Harga akhir</dt><dd class="tebal">Rp{{ number_format($order->pricing->final_price, 0, ',', '.') }}</dd>
                    <dt>DP</dt><dd class="tebal">Rp{{ number_format($order->pricing->dp_amount, 0, ',', '.') }}</dd>
                    <dt>Sudah dibayar</dt><dd class="tebal">Rp{{ number_format($order->totalDibayar(), 0, ',', '.') }}</dd>
                    <dt>Sisa tagihan</dt><dd class="tebal">Rp{{ number_format($order->sisaTagihan(), 0, ',', '.') }}</dd>
                </dl>
                @if ($order->status->code == 'menunggu_dp')
                    <p class="kotak-pesan latar-kuning-muda teks-kecil jarak-atas" style="color: var(--tinta); margin-bottom: 0;">Bayar DP lewat transfer atau QRIS sesuai arahan Owner di WhatsApp. Pengerjaan dimulai setelah DP dicatat.</p>
                @endif
                @if ($order->payments->isNotEmpty())
                    <ul class="daftar-bayar">
                        @foreach ($order->payments as $transaksi)
                            <li class="baris-antara">
                                <span>{{ $transaksi->payment_type == 'dp' ? 'DP' : 'Pelunasan' }} · {{ $transaksi->paid_at->translatedFormat('d M Y') }}</span>
                                <span class="tebal">Rp{{ number_format($transaksi->amount, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif

        @if ($order->project)
            <section class="kartu kartu-angka">
                <h2 style="font-size: 18px;">Proyek</h2>
                <p class="teks-kecil teks-redup" style="margin-top: 4px;">Pantau progres pengerjaan dan ngobrol dengan desainer.</p>
                <div class="baris jarak-atas" style="flex-wrap: wrap; gap: 8px;">
                    <a href="{{ route('pesanan.tracking', $order) }}" class="tombol tombol-utama">Tracking Proyek</a>
                    @if ($order->project->chat)
                        <a href="{{ route('chat.show', $order->project->chat) }}" class="tombol">Chat Desainer</a>
                    @endif
                </div>
            </section>

            @if ($order->status->code == 'selesai')
                <section class="kartu kartu-angka">
                    <h2 style="font-size: 18px;">Rating dan ulasan</h2>
                    @if ($order->project->rating)
                        <div class="bintang">
                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                <span class="{{ $bintang <= $order->project->rating->rating ? 'nyala' : '' }}">★</span>
                            @endfor
                        </div>
                        <p class="teks-kecil" style="margin-top: 4px;">{{ $order->project->rating->review }}</p>
                    @else
                        <form method="POST" action="{{ route('pesanan.rating', $order) }}" style="margin-top: 8px;">
                            @csrf
                            {{-- klik bintang: bintang sampai yang diklik jadi kuning --}}
                            <div class="bintang pilih-bintang">
                                @for ($bintang = 1; $bintang <= 5; $bintang++)
                                    <label class="{{ old('rating', 0) >= $bintang ? 'nyala' : '' }}" title="{{ $bintang }} bintang">
                                        <input type="radio" name="rating" value="{{ $bintang }}" onclick="warnaiBintang(this)" @checked(old('rating') == $bintang)>★
                                    </label>
                                @endfor
                            </div>
                            @error('rating') <p class="pesan-salah">{{ $message }}</p> @enderror

                            <div class="kelompok-isian jarak-atas">
                                <label for="review" class="label">Ulasan <span class="teks-opsional">(opsional)</span></label>
                                <textarea id="review" name="review" rows="3" class="input">{{ old('review') }}</textarea>
                                @error('review') <p class="pesan-salah">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="tombol tombol-utama tombol-penuh">Kirim Rating</button>
                        </form>
                    @endif
                </section>
            @endif
        @endif

        @if ($order->status->is_final)
            <a href="{{ route('pesanan.ulang', $order) }}" class="tombol tombol-penuh">Pesan Lagi</a>
        @endif

        @include('pesanan.riwayat')
    </div>
</div>
@endsection
