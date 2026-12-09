@extends('layouts.app')
@section('title', 'Pesanan')
@section('heading', 'Pesanan')

@section('content')
<div class="kepala-halaman">
    <div>
        <h1 class="judul-halaman">Pesanan masuk.</h1>
        <p class="sub-judul">Pantau pesanan yang masuk dan tindak lanjuti.</p>
    </div>
    @can('order.create-for')
        <a href="{{ route('pesanan-masuk.create') }}" class="tombol tombol-utama">Buat Pesanan atas Nama</a>
    @endcan
</div>

{{-- kapasitas minggu ini --}}
<section class="kartu kartu-angka baris" style="gap: 16px; flex-wrap: wrap;">
    <div style="flex: 1;">
        <div class="tebal">Layanan terisi dan sisa kapasitas minggu ini</div>
        <div class="teks-kecil teks-redup">{{ $kapasitas['awal_minggu']->translatedFormat('d M') }}–{{ $kapasitas['akhir_minggu']->translatedFormat('d M Y') }}</div>
    </div>
    <div class="angka-ringkasan" style="margin-top: 0; font-size: 36px;">{{ $kapasitas['terisi'] }}<span style="font-size: 16px;">/{{ $kapasitas['kapasitas'] }}</span></div>
    <div>
        <span class="lencana {{ ['available' => 'lencana-hijau', 'almost_full' => 'lencana-kuning', 'full' => 'lencana-merah'][$kapasitas['status']] }}">
            {{ ['available' => 'Tersedia', 'almost_full' => 'Hampir penuh', 'full' => 'Penuh'][$kapasitas['status']] }}, sisa {{ $kapasitas['sisa'] }} slot
        </span>
        @role('Owner')
            <div><a href="{{ route('kapasitas.index') }}" class="tombol tombol-kecil" style="margin-top: 8px;">Atur kapasitas</a></div>
        @endrole
    </div>
</section>

<form method="GET" action="{{ route('pesanan-masuk.index') }}" class="baris jarak-atas-besar" style="flex-wrap: wrap;">
    @if (request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
    @endif
    <div class="isian-cari" style="flex: 0 1 384px;">
        <x-icon name="search" class="ikon ikon-sedang" />
        <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari kode, customer, atau judul" class="input">
    </div>
    <button type="submit" class="tombol">Cari</button>
</form>

{{-- filter status (yang dipilih berwarna gelap) --}}
<div class="baris-filter jarak-atas">
    <a href="{{ route('pesanan-masuk.index', ['cari' => request('cari')]) }}"
       class="pil-filter {{ request('status') ? '' : 'aktif' }}">Semua {{ $totalPesanan }}</a>
    @foreach ($semuaStatus as $status)
        <a href="{{ route('pesanan-masuk.index', ['status' => $status->code, 'cari' => request('cari')]) }}"
           class="pil-filter {{ request('status') === $status->code ? 'aktif' : '' }}">{{ $status->label }} {{ $status->orders_count }}</a>
    @endforeach
</div>

<section class="kartu jarak-atas">
    <div class="gulir-samping">
        <table class="tabel">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Customer</th>
                    <th>Layanan dan Judul</th>
                    <th>Tenggat</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="kode">
                            {{ $order->order_code }}
                            @if ($order->created_via == 'admin')
                                <div><span class="lencana lencana-abu" style="margin-top: 4px; font-family: var(--font-biasa);">Dibuat Admin</span></div>
                            @endif
                        </td>
                        <td>
                            <div class="tebal">{{ $order->contact_name }}</div>
                            <div class="teks-kecil teks-redup">
                                {{ $order->customer->customerProfile->institution ?? 'Perorangan' }} · {{ ['lead' => 'Lead', 'new_customer' => 'New Customer', 'returning_customer' => 'Pelanggan Lama'][$order->customer->customerProfile->status] }}
                            </div>
                        </td>
                        <td>
                            <div class="tebal">{{ $order->title }}</div>
                            <div class="teks-kecil teks-redup">{{ $order->service->name }}</div>
                        </td>
                        <td class="teks-redup">{{ $order->expected_deadline->translatedFormat('d M') }}</td>
                        <td><span class="lencana lencana-biru">{{ $order->status->label }}</span></td>
                        <td>
                            <span class="lencana lencana-abu">{{ ['unpaid' => 'Belum dibayar', 'dp_received' => 'DP diterima', 'paid' => 'Lunas'][$order->payment_status] }}</span>
                            @can('price.set')
                                <div class="teks-kecil teks-redup" style="margin-top: 4px;">
                                    {{ $order->pricing ? 'Sisa Rp'.number_format($order->sisaTagihan(), 0, ',', '.') : 'Belum ditetapkan' }}
                                </div>
                            @endcan
                        </td>
                        <td><a href="{{ route('pesanan-masuk.show', $order) }}" class="tombol tombol-kecil">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="tabel-kosong">Tidak ada pesanan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="halaman-nomor">
        <span>Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} pesanan</span>
        {{ $orders->links() }}
    </div>
</section>
@endsection
