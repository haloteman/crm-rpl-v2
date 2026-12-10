@extends('layouts.app')
@section('title', 'Pendapatan '.$project->order->order_code)
@section('heading', 'Riwayat Pendapatan')

@php $order = $project->order; @endphp

@section('content')
<p class="teks-kecil">
    <a href="{{ route('pendapatan.index') }}" class="tautan">Riwayat Pendapatan</a>
    / <span class="kode">{{ $order->order_code }}</span>
</p>

<div class="kepala-halaman jarak-atas">
    <div>
        <p class="label-atas">Pendapatan per proyek</p>
        <h1 class="judul-halaman">{{ $order->title }}</h1>
        <p class="sub-judul">{{ $order->service->name }} · {{ $order->contact_name }} · Desainer {{ $project->designer?->name ?? '—' }}</p>
    </div>
</div>

<div class="grid-4">
    <div class="kartu kartu-angka">
        <div class="tebal ukuran-12">Harga akhir</div>
        <div class="angka-ringkasan atas-4 ukuran-20">Rp{{ number_format($order->pricing?->final_price ?? 0, 0, ',', '.') }}</div>
    </div>
    <div class="kartu kartu-angka">
        <div class="tebal ukuran-12">Pendapatan kotor</div>
        <div class="angka-ringkasan atas-4 ukuran-20">Rp{{ number_format($pendapatanKotor, 0, ',', '.') }}</div>
    </div>
    <div class="kartu kartu-angka">
        <div class="tebal ukuran-12">Biaya langsung</div>
        <div class="angka-ringkasan atas-4 ukuran-20">Rp{{ number_format($totalBiaya, 0, ',', '.') }}</div>
    </div>
    <div class="kartu kartu-angka kartu-lime">
        <div class="tebal ukuran-12">Pendapatan bersih</div>
        <div class="angka-ringkasan atas-4 ukuran-20">Rp{{ number_format($pendapatanBersih, 0, ',', '.') }}</div>
    </div>
</div>

<div class="grid-2 jarak-atas-besar celah-20 rata-atas">
    <section class="kartu kartu-angka">
        <h2 class="ukuran-18">Pembayaran</h2>
        <ul class="teks-kecil jarak-atas">
            @forelse ($order->payments->sortBy('paid_at') as $transaksi)
                <li class="kotak-transaksi baris-antara {{ $transaksi->status == 'cancelled' ? 'dibatalkan nominal' : '' }}">
                    <span>{{ $transaksi->payment_type == 'dp' ? 'DP' : 'Pelunasan' }} · {{ $transaksi->paid_at->translatedFormat('d M Y') }}</span>
                    <span class="tebal">Rp{{ number_format($transaksi->amount, 0, ',', '.') }}</span>
                </li>
            @empty
                <li class="teks-redup">Belum ada pembayaran.</li>
            @endforelse
        </ul>
        <a href="{{ route('pesanan-masuk.show', $order) }}" class="tombol atas-4">Buka pesanan</a>
    </section>

    <section class="kartu kartu-angka">
        <h2 class="ukuran-18">Biaya langsung</h2>
        <ul class="teks-kecil jarak-atas">
            @forelse ($project->costs as $biaya)
                <li class="kotak-transaksi">
                    <div class="baris-antara tebal">
                        <span>{{ $biaya->costType->label }}</span>
                        <span>Rp{{ number_format($biaya->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="teks-redup ukuran-12">{{ $biaya->incurred_at->translatedFormat('d M Y') }}{{ $biaya->note ? ' · '.$biaya->note : '' }}</div>
                    @can('revenue.manage')
                        <div class="baris celah-12 atas-4 ukuran-12">
                            <button type="button" onclick="bukaPopup('popup-biaya-{{ $biaya->id }}')" class="tautan">Ubah</button>
                            <form method="POST" action="{{ route('biaya.hapus', $biaya) }}" onsubmit="return confirm('Hapus biaya ini?')">
                                @csrf
                                <button type="submit" class="tautan teks-merah">Hapus</button>
                            </form>
                        </div>
                    @endcan
                </li>
            @empty
                <li class="teks-redup">Belum ada biaya langsung.</li>
            @endforelse
        </ul>
        @can('revenue.manage')
            <button type="button" onclick="bukaPopup('popup-biaya-baru')" class="tombol tombol-utama atas-4">Tambah biaya</button>
        @endcan
        @if ($errors->any())
            <p class="pesan-salah atas-8">{{ $errors->first() }}</p>
        @endif
    </section>
</div>

<section class="kartu kartu-angka jarak-atas-besar">
    <h2 class="ukuran-18">Pembagian hasil</h2>
    @if ($project->settlement)
        <p class="teks-redup ukuran-12">Dihitung {{ $project->settlement->calculated_at->translatedFormat('d M Y') }} dari pendapatan bersih Rp{{ number_format($project->settlement->net_revenue, 0, ',', '.') }}</p>
        <table class="tabel tabel-rapat jarak-atas">
            <tbody>
                @foreach ($project->settlement->shares as $bagian)
                    <tr>
                        <td class="tanpa-padding-kiri">{{ $bagian->party->label }}{{ $bagian->recipient ? ' ('.$bagian->recipient->name.')' : '' }}</td>
                        <td>{{ $bagian->percent }}%</td>
                        <td class="kanan tebal tanpa-padding-kanan">Rp{{ number_format($bagian->amount, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="teks-kecil teks-redup atas-8">Dihitung otomatis setelah pesanan lunas dan proyek selesai.</p>
    @endif
</section>

@can('revenue.manage')
    {{-- popup tambah biaya (biaya-baru) dan ubah biaya (biaya-ID) --}}
    @foreach (collect([null])->merge($project->costs) as $biaya)
        @php $idPopup = $biaya ? 'popup-biaya-'.$biaya->id : 'popup-biaya-baru'; @endphp
        <dialog id="{{ $idPopup }}" class="popup">
            <form method="POST" action="{{ $biaya ? route('biaya.ubah', $biaya) : route('biaya.simpan', $project) }}" class="popup-isi">
                @csrf
                <h2 class="ukuran-20 bawah-16">{{ $biaya ? 'Ubah' : 'Tambah' }} biaya langsung</h2>

                <div class="kelompok-isian">
                    <label class="label">Jenis biaya</label>
                    <select name="cost_type_id" class="input">
                        @foreach ($jenisBiaya as $jenis)
                            <option value="{{ $jenis->id }}" @selected($biaya?->cost_type_id == $jenis->id)>{{ $jenis->label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="kelompok-isian">
                    <label class="label">Nominal (Rp)</label>
                    <input type="number" name="amount" min="1" value="{{ $biaya?->amount }}" class="input">
                </div>

                <div class="kelompok-isian">
                    <label class="label">Tanggal</label>
                    <input type="date" name="incurred_at" value="{{ $biaya?->incurred_at->toDateString() ?? now()->toDateString() }}" class="input">
                </div>

                <div class="kelompok-isian">
                    <label class="label">Catatan <span class="teks-opsional">(opsional)</span></label>
                    <input type="text" name="note" value="{{ $biaya?->note }}" class="input">
                </div>

                <div class="aksi-form">
                    <button type="button" onclick="tutupPopup('{{ $idPopup }}')" class="tombol">Batal</button>
                    <button type="submit" class="tombol tombol-gelap">Simpan</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endcan
@endsection
