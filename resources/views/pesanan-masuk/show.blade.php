@extends('layouts.app')
@section('title', $order->order_code)
@section('heading', 'Pesanan')

@php
    $kode = $order->status->code;
    $ditutup = in_array($kode, ['dibatalkan', 'ditolak']);
    $labelBayar = ['unpaid' => 'Belum bayar', 'dp_received' => 'DP diterima', 'paid' => 'Lunas'];
    $warnaKapasitas = ['available' => 'lencana-hijau', 'almost_full' => 'lencana-kuning', 'full' => 'lencana-merah'];
    $teksKapasitas = ['available' => 'masih longgar', 'almost_full' => 'hampir penuh', 'full' => 'penuh'];

    // nama popup yang dibuka lagi otomatis kalau ada error validasi
    $bukaModal = '';
    if ($errors->has('reason_id') || $errors->has('reason_note')) $bukaModal = old('jenis_tutup', '');
    if ($errors->has('final_price') || $errors->has('dp_value')) $bukaModal = 'harga';
    if ($errors->has('amount') || $errors->has('paid_at') || $errors->has('method') || $errors->has('bukti')) $bukaModal = old('form_bayar', '');
@endphp

@section('content')
<p class="teks-kecil">
    <a href="{{ route('pesanan-masuk.index') }}" class="tautan">Pesanan</a>
    / <span class="kode">{{ $order->order_code }}</span>
</p>

<div class="kepala-halaman jarak-atas">
    <div>
        <p class="label-atas">Detail Pesanan</p>
        <h1 class="judul-halaman">{{ $order->title }}</h1>
        <p class="sub-judul baris celah-8 boleh-turun">
            <span class="lencana lencana-abu kode">{{ $order->order_code }}</span>
            <span class="lencana {{ $ditutup ? 'lencana-merah' : 'lencana-biru' }}">{{ $order->status->label }}</span>
            @if ($order->created_via == 'admin')
                <span class="lencana lencana-ungu">Dibuat Admin</span>
            @endif
            Diajukan {{ $order->created_at->translatedFormat('d M') }}
        </p>
    </div>
</div>

@error('status') <p class="kotak-pesan pesan-gagal">{{ $message }}</p> @enderror
@error('koreksi') <p class="kotak-pesan pesan-gagal">{{ $message }}</p> @enderror

{{-- tahapan status pesanan: sudah lewat = hijau, sekarang = kuning, belum = putih --}}
@unless ($ditutup)
    <ol class="kartu tahapan">
        @foreach ($semuaStatus->where('code', '!=', 'ditolak') as $status)
            @php
                $lewat = $status->sort_order < $order->status->sort_order;
                $sekarang = $status->code == $kode;
            @endphp
            <li class="{{ $sekarang ? 'sekarang' : ($lewat ? 'lewat' : '') }}">
                <div class="tahapan-garis"></div>
                <div class="tahapan-nama">{{ $status->label }}</div>
            </li>
        @endforeach
    </ol>
@endunless

@if ($order->closure)
    <section class="kartu kartu-angka latar-merah-muda bawah-20 warna-tinta">
        <h2 class="ukuran-18">Pesanan {{ strtolower($order->status->label) }}</h2>
        <dl class="daftar-detail daftar-detail-rapat">
            <dt>Alasan</dt><dd class="tebal">{{ $order->closure->reason->label }}</dd>
            <dt>Catatan</dt><dd>{{ $order->closure->reason_note }}</dd>
            <dt>Tanggal</dt><dd>{{ $order->closure->closed_at->translatedFormat('d M Y, H:i') }}</dd>
        </dl>
    </section>
@endif

<div class="grid-detail grid-detail-samping">
    <div class="tumpuk">
        <div class="kartu kartu-angka">
            <section>
                <h2 class="ukuran-18">Customer</h2>
                <div class="baris-antara jarak-atas rata-atas boleh-turun">
                    <div>
                        <div class="tebal">{{ $order->contact_name }}</div>
                        <div class="teks-kecil teks-redup">{{ $order->customer->customerProfile->institution ?? 'Perorangan' }}</div>
                        <span class="lencana lencana-abu atas-4">{{ ['lead' => 'Lead', 'new_customer' => 'New Customer', 'returning_customer' => 'Pelanggan Lama'][$order->customer->customerProfile->status] }}</span>
                    </div>
                    <a href="{{ route('pelanggan.show', $order->customer) }}" class="tombol tombol-kecil">Lihat profil pelanggan</a>
                </div>
                <dl class="daftar-detail daftar-detail-rapat kolom-label-100">
                    <dt>Nomor HP</dt><dd class="kode">{{ $order->contact_phone }}</dd>
                    <dt>Email</dt><dd>{{ $order->customer->email }}</dd>
                </dl>

                @role('Owner')
                    @php $linkWa = \App\Services\WaLinkBuilder::buildCustomerContact($order, auth()->user()->name); @endphp
                    <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="tombol tombol-utama jarak-atas">Hubungi Customer via WhatsApp</a>
                @endrole
            </section>

            <section class="garis-atas">
                <h2 class="ukuran-18">Kebutuhan</h2>
                <div class="tebal jarak-atas">{{ $order->service->name }}</div>
                <div class="teks-kecil teks-redup">Tenggat diharapkan {{ $order->expected_deadline->translatedFormat('d M Y') }}</div>
                <span class="lencana {{ $warnaKapasitas[$kapasitas['status']] }} atas-4">
                    Minggu {{ $kapasitas['awal_minggu']->translatedFormat('d M') }}–{{ $kapasitas['akhir_minggu']->translatedFormat('d M') }}:
                    {{ $kapasitas['terisi'] }}/{{ $kapasitas['kapasitas'] }}, {{ $teksKapasitas[$kapasitas['status']] }}
                </span>
                <p class="teks-kecil jarak-atas jaga-baris">{{ $order->description }}</p>
                <dl class="daftar-detail daftar-detail-rapat kolom-label-140">
                    <dt>Perkiraan anggaran</dt>
                    <dd class="tebal">{{ $order->budget_estimate ? 'Rp'.number_format($order->budget_estimate, 0, ',', '.').' (perkiraan)' : '—' }}</dd>
                </dl>
                @include('pesanan.referensi')
            </section>
        </div>

        @include('pesanan.riwayat')
    </div>

    <div class="kartu kartu-angka">
        <div class="baris-antara">
            <h2 class="ukuran-18">Kesepakatan</h2>
            @if ($order->consultation?->locked_at)
                <span class="lencana lencana-abu">Terkunci</span>
            @endif
        </div>

        {{-- 1. hasil konsultasi --}}
        <h3 class="judul-langkah">1 · Hasil konsultasi</h3>
        @if (auth()->user()->can('consult.note') && $order->bolehCatatKonsultasi())
            <form method="POST" action="{{ route('konsultasi.simpan', $order) }}">
                @csrf
                <div class="kelompok-isian">
                    <label for="notes" class="label">Lingkup pekerjaan yang disepakati</label>
                    <textarea id="notes" name="notes" rows="4" class="input">{{ old('notes', $order->consultation?->notes) }}</textarea>
                    @error('notes') <p class="pesan-salah">{{ $message }}</p> @enderror
                </div>

                <div class="kelompok-isian">
                    <label for="revision_terms" class="label">Ketentuan revisi</label>
                    <textarea id="revision_terms" name="revision_terms" rows="3" class="input">{{ old('revision_terms', $order->consultation?->revision_terms) }}</textarea>
                </div>

                <button type="submit" class="tombol">Simpan Catatan</button>
                <p class="teks-kecil teks-redup atas-8">Boleh disimpan dulu. Status tetap Menunggu Konsultasi.</p>
            </form>
        @else
            <p class="teks-kecil tebal">Lingkup pekerjaan</p>
            <p class="kotak-isi">{{ $order->consultation?->notes ?? 'Belum diisi Owner.' }}</p>
            <p class="teks-kecil tebal jarak-atas">Ketentuan revisi</p>
            <p class="kotak-isi">{{ $order->consultation?->revision_terms ?? 'Belum diisi Owner.' }}</p>
        @endif

        {{-- 2. harga akhir dan DP --}}
        <h3 class="judul-langkah">2 · Harga akhir dan DP</h3>
        @can('price.set')
            @if ($order->pricing)
                <dl class="kotak-isi daftar-detail daftar-detail-rapat atas-0">
                    <dt>Harga akhir</dt><dd class="tebal">Rp{{ number_format($order->pricing->final_price, 0, ',', '.') }}</dd>
                    <dt>DP</dt><dd class="tebal">Rp{{ number_format($order->pricing->dp_amount, 0, ',', '.') }}</dd>
                    <dt>Sisa tagihan</dt><dd class="tebal">Rp{{ number_format($order->sisaTagihan(), 0, ',', '.') }}</dd>
                </dl>
                @if ($kode == 'menunggu_dp')
                    <button type="button" onclick="bukaPopup('popup-harga')" class="tombol jarak-atas">Ubah Harga dan DP</button>
                @endif
                @if ($order->pricingHistories->isNotEmpty())
                    <details class="teks-kecil jarak-atas">
                        <summary class="tebal bisa-diklik">Riwayat perubahan harga</summary>
                        <ul class="atas-8">
                            @foreach ($order->pricingHistories as $riwayatHarga)
                                <li class="bawah-4">
                                    {{ $riwayatHarga->changed_at->translatedFormat('d M Y') }}:
                                    Rp{{ number_format($riwayatHarga->old_final_price, 0, ',', '.') }} → Rp{{ number_format($riwayatHarga->new_final_price, 0, ',', '.') }}
                                    ({{ $riwayatHarga->changedBy->name }})
                                </li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            @elseif ($kode == 'menunggu_konsultasi')
                <p class="teks-kecil teks-redup">Tetapkan setelah konsultasi selesai. Catatan konsultasi akan dikunci.</p>
                <button type="button" onclick="bukaPopup('popup-harga')" class="tombol tombol-utama jarak-atas">Tetapkan Harga dan DP</button>
            @else
                <p class="teks-kecil teks-redup">Harga belum ditetapkan.</p>
            @endif
        @else
            <p class="teks-kecil">Status pembayaran: <span class="lencana lencana-biru">{{ $labelBayar[$order->payment_status] }}</span></p>
            <p class="teks-kecil teks-redup atas-4">Nominal harga hanya bisa dilihat Owner.</p>
        @endcan

        {{-- 3. pembayaran --}}
        @can('revenue.manage')
            @if ($order->pricing)
                <h3 class="judul-langkah">3 · Pembayaran</h3>
                <p class="teks-kecil">Status: <span class="lencana lencana-biru">{{ $labelBayar[$order->payment_status] }}</span></p>

                @if ($kode == 'menunggu_dp' && $order->payment_status == 'unpaid')
                    <p class="teks-kecil teks-redup atas-8">Setelah memeriksa dana masuk (transfer atau QRIS), catat DP agar proyek otomatis dibuat.</p>
                    <button type="button" onclick="bukaPopup('popup-dp')" class="tombol tombol-utama jarak-atas">Catat DP Diterima</button>
                @elseif ($order->payment_status == 'dp_received')
                    <button type="button" onclick="bukaPopup('popup-pelunasan')" class="tombol tombol-utama jarak-atas">Catat Pelunasan</button>
                @endif

                @if ($order->payments->isNotEmpty())
                    <ul class="teks-kecil jarak-atas">
                        @foreach ($order->payments->sortBy('paid_at') as $transaksi)
                            {{-- transaksi yang dibatalkan dicoret dan dibuat pudar --}}
                            <li class="kotak-transaksi {{ $transaksi->status == 'cancelled' ? 'dibatalkan' : '' }}">
                                <div class="baris-antara tebal nominal">
                                    <span>{{ $transaksi->payment_type == 'dp' ? 'DP' : 'Pelunasan' }}</span>
                                    <span>Rp{{ number_format($transaksi->amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="ukuran-12">
                                    {{ $transaksi->paid_at->translatedFormat('d M Y') }} · {{ $transaksi->method == 'qris' ? 'QRIS' : 'Transfer' }}
                                    @foreach ($transaksi->proofs as $bukti)
                                        · <a class="garis-bawah" href="{{ route('bukti.unduh', $bukti) }}">Bukti</a>
                                    @endforeach
                                </div>
                                @if ($transaksi->status == 'cancelled')
                                    <div class="ukuran-12">Dibatalkan: {{ $transaksi->cancel_reason }}</div>
                                @else
                                    <button type="button" onclick="bukaPopup('popup-koreksi-{{ $transaksi->id }}')" class="tautan atas-4 ukuran-12">Perbaiki pencatatan</button>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endif
        @endcan

        {{-- batal dan tolak, hanya sebelum DP diterima --}}
        @if ($order->bolehPindahKe('dibatalkan') || $order->bolehPindahKe('ditolak'))
            <div class="baris garis-atas celah-8 boleh-turun dalam-atas-16">
                @can('order.cancel')
                    @if ($order->bolehPindahKe('dibatalkan'))
                        <button type="button" onclick="bukaPopup('popup-batal')" class="tombol tombol-kecil teks-merah">Batalkan Pesanan</button>
                    @endif
                @endcan
                @role('Owner')
                    @if ($order->bolehPindahKe('ditolak'))
                        <button type="button" onclick="bukaPopup('popup-tolak')" class="tombol tombol-kecil teks-merah">Tolak Pesanan</button>
                    @endif
                @endrole
            </div>
            <p class="teks-redup atas-8 ukuran-12">Batalkan: atas permintaan customer. Tolak: keputusan Owner karena kapasitas penuh atau tenggat terlalu singkat. Keduanya hanya sebelum DP diterima, alasan wajib diisi.</p>
        @endif
    </div>
</div>

{{-- popup tetapkan / ubah harga --}}
@can('price.set')
    <dialog id="popup-harga" class="popup" @if ($bukaModal == 'harga') data-buka-otomatis @endif>
        <form method="POST" action="{{ route($order->pricing ? 'harga.ubah' : 'harga.simpan', $order) }}" class="popup-isi">
            @csrf
            <p class="label-atas">Modul 3 · Harga</p>
            <h2 class="ukuran-20">{{ $order->pricing ? 'Ubah' : 'Tetapkan' }} harga akhir dan DP</h2>

            <div class="kelompok-isian jarak-atas">
                <label for="final_price" class="label">Harga akhir (Rp)</label>
                <input type="number" id="final_price" name="final_price" min="1" value="{{ old('final_price', $order->pricing?->final_price) }}" class="input">
                @error('final_price') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="kelompok-isian">
                <p class="label">Jenis DP</p>
                <div class="baris teks-kecil celah-16">
                    <label><input type="radio" name="dp_type" value="percent" @checked(old('dp_type', $order->pricing?->dp_type ?? 'percent') == 'percent')> Persen</label>
                    <label><input type="radio" name="dp_type" value="nominal" @checked(old('dp_type', $order->pricing?->dp_type) == 'nominal')> Nominal</label>
                </div>
            </div>

            <div class="kelompok-isian">
                <label for="dp_value" class="label">Besaran DP (persen atau rupiah)</label>
                <input type="number" id="dp_value" name="dp_value" min="1" value="{{ old('dp_value', $order->pricing?->dp_value ?? 50) }}" class="input">
                @error('dp_value') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-harga')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-gelap">Simpan</button>
            </div>
        </form>
    </dialog>
@endcan

{{-- popup catat DP dan pelunasan --}}
@can('revenue.manage')
    @if ($order->pricing)
        @foreach (['dp' => 'Catat DP diterima', 'pelunasan' => 'Catat pelunasan'] as $jenis => $judul)
            <dialog id="popup-{{ $jenis }}" class="popup" @if ($bukaModal == $jenis) data-buka-otomatis @endif>
                <form method="POST" action="{{ route('pembayaran.'.$jenis, $order) }}" enctype="multipart/form-data" class="popup-isi">
                    @csrf
                    <input type="hidden" name="form_bayar" value="{{ $jenis }}">
                    <p class="label-atas">Modul 3 · Pembayaran</p>
                    <h2 class="ukuran-20">{{ $judul }}</h2>
                    @if ($jenis == 'dp')
                        <p class="kotak-pesan latar-lime-muda teks-kecil jarak-atas tipis">Periksa dulu dana masuk di rekening atau QRIS. Setelah dicatat, proyek dibuat otomatis dan status pelanggan diperbarui.</p>
                    @endif

                    <div class="kelompok-isian jarak-atas">
                        <label for="paid_at_{{ $jenis }}" class="label">Tanggal diterima</label>
                        <input type="date" id="paid_at_{{ $jenis }}" name="paid_at" max="{{ now()->toDateString() }}" value="{{ old('paid_at', now()->toDateString()) }}" class="input">
                        @error('paid_at') <p class="pesan-salah">{{ $message }}</p> @enderror
                    </div>

                    <div class="kelompok-isian">
                        <label for="amount_{{ $jenis }}" class="label">Nominal diterima (Rp)</label>
                        <input type="number" id="amount_{{ $jenis }}" name="amount" min="1"
                               value="{{ old('amount', $jenis == 'dp' ? $order->pricing->dp_amount : $order->sisaTagihan()) }}" class="input">
                        <p class="teks-redup atas-4 ukuran-12">
                            {{ $jenis == 'dp' ? 'Besaran DP yang ditetapkan' : 'Sisa tagihan' }}:
                            Rp{{ number_format($jenis == 'dp' ? $order->pricing->dp_amount : $order->sisaTagihan(), 0, ',', '.') }}
                        </p>
                        @error('amount') <p class="pesan-salah">{{ $message }}</p> @enderror
                    </div>

                    <div class="kelompok-isian">
                        <p class="label">Metode</p>
                        <div class="baris teks-kecil celah-16">
                            <label><input type="radio" name="method" value="transfer" @checked(old('method', 'transfer') == 'transfer')> Transfer bank</label>
                            <label><input type="radio" name="method" value="qris" @checked(old('method') == 'qris')> QRIS</label>
                        </div>
                        @error('method') <p class="pesan-salah">{{ $message }}</p> @enderror
                    </div>

                    <div class="kelompok-isian">
                        <label for="bukti_{{ $jenis }}" class="label">Bukti pembayaran <span class="teks-opsional">(opsional)</span></label>
                        <input type="file" id="bukti_{{ $jenis }}" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="input">
                        <p class="teks-redup atas-4 ukuran-12">JPG, PNG, atau PDF, maksimal 10 MB.</p>
                        @error('bukti') <p class="pesan-salah">{{ $message }}</p> @enderror
                    </div>

                    <div class="aksi-form">
                        <button type="button" onclick="tutupPopup('popup-{{ $jenis }}')" class="tombol">Batal</button>
                        <button type="submit" class="tombol tombol-gelap">{{ $judul }}</button>
                    </div>
                </form>
            </dialog>
        @endforeach

        {{-- popup perbaiki pencatatan pembayaran --}}
        @foreach ($order->payments->where('status', 'valid') as $transaksi)
            <dialog id="popup-koreksi-{{ $transaksi->id }}" class="popup">
                <form method="POST" action="{{ route('pembayaran.koreksi', $transaksi) }}" enctype="multipart/form-data" class="popup-isi">
                    @csrf
                    <p class="label-atas">Modul 3 · Pembayaran</p>
                    <h2 class="ukuran-20">Perbaiki pencatatan {{ $transaksi->payment_type == 'dp' ? 'DP' : 'pelunasan' }}</h2>
                    <p class="teks-kecil teks-redup atas-8">Transaksi lama tidak dihapus, hanya ditandai dibatalkan.</p>

                    {{-- pilih "Batalkan" menyembunyikan isian nominal di bawah --}}
                    <div class="baris teks-kecil jarak-atas celah-16">
                        <label><input type="radio" name="aksi" value="koreksi" checked onchange="tampilKalauDipilih(this, 'koreksi', 'isian-koreksi-{{ $transaksi->id }}')"> Koreksi nominal</label>
                        @if ($transaksi->payment_type != 'dp')
                            <label><input type="radio" name="aksi" value="batal" onchange="tampilKalauDipilih(this, 'koreksi', 'isian-koreksi-{{ $transaksi->id }}')"> Batalkan</label>
                        @endif
                    </div>

                    <div class="kelompok-isian jarak-atas">
                        <label for="cancel_reason_{{ $transaksi->id }}" class="label">Alasan</label>
                        <input type="text" id="cancel_reason_{{ $transaksi->id }}" name="cancel_reason" required class="input">
                    </div>

                    <div id="isian-koreksi-{{ $transaksi->id }}">
                        <div class="kelompok-isian">
                            <label for="amount_k{{ $transaksi->id }}" class="label">Nominal benar (Rp)</label>
                            <input type="number" id="amount_k{{ $transaksi->id }}" name="amount" min="1" value="{{ $transaksi->amount }}" class="input">
                        </div>

                        <div class="kelompok-isian">
                            <label for="paid_at_k{{ $transaksi->id }}" class="label">Tanggal diterima</label>
                            <input type="date" id="paid_at_k{{ $transaksi->id }}" name="paid_at" max="{{ now()->toDateString() }}" value="{{ $transaksi->paid_at->toDateString() }}" class="input">
                        </div>

                        <div class="kelompok-isian">
                            <p class="label">Metode</p>
                            <div class="baris teks-kecil celah-16">
                                <label><input type="radio" name="method" value="transfer" @checked($transaksi->method == 'transfer')> Transfer bank</label>
                                <label><input type="radio" name="method" value="qris" @checked($transaksi->method == 'qris')> QRIS</label>
                            </div>
                        </div>

                        <div class="kelompok-isian">
                            <label for="bukti_k{{ $transaksi->id }}" class="label">Bukti pembayaran <span class="teks-opsional">(opsional)</span></label>
                            <input type="file" id="bukti_k{{ $transaksi->id }}" name="bukti" accept=".jpg,.jpeg,.png,.pdf" class="input">
                        </div>
                    </div>

                    <div class="aksi-form">
                        <button type="button" onclick="tutupPopup('popup-koreksi-{{ $transaksi->id }}')" class="tombol">Batal</button>
                        <button type="submit" class="tombol tombol-gelap">Simpan</button>
                    </div>
                </form>
            </dialog>
        @endforeach
    @endif
@endcan

{{-- popup batalkan dan tolak pesanan --}}
@foreach (['batal' => $alasanBatal, 'tolak' => $alasanTolak] as $jenis => $daftarAlasan)
    <dialog id="popup-{{ $jenis }}" class="popup" @if ($bukaModal == $jenis) data-buka-otomatis @endif>
        <form method="POST" action="{{ route('pesanan-masuk.'.$jenis, $order) }}" class="popup-isi">
            @csrf
            <input type="hidden" name="jenis_tutup" value="{{ $jenis }}">
            <p class="label-atas teks-merah">{{ $jenis == 'batal' ? 'Batalkan' : 'Tolak' }} pesanan</p>
            <h2 class="ukuran-20">{{ $order->order_code }} · {{ $order->title }}</h2>

            <p class="kotak-pesan latar-kuning-muda teks-kecil jarak-atas warna-tinta">
                @if ($jenis == 'batal')
                    Pesanan yang dibatalkan tidak dapat diaktifkan lagi. Gunakan ini kalau customer sendiri yang meminta berhenti.
                @else
                    Pesanan yang ditolak tidak dapat diaktifkan lagi. Customer melihat alasan dan catatan ini, lalu dapat memesan lagi dengan tenggat lain.
                @endif
            </p>

            @if ($jenis == 'tolak')
                <div class="kotak-isi bawah-16">
                    <div class="tebal">Kapasitas minggu tenggat</div>
                    <div class="angka-ringkasan atas-0 ukuran-24">{{ $kapasitas['terisi'] }}<span class="ukuran-14">/{{ $kapasitas['kapasitas'] }}</span></div>
                    <div class="teks-redup ukuran-12">Minggu {{ $kapasitas['awal_minggu']->translatedFormat('d M') }}–{{ $kapasitas['akhir_minggu']->translatedFormat('d M Y') }}</div>
                </div>
            @endif

            <p class="label">Alasan</p>
            @foreach ($daftarAlasan as $alasan)
                <label class="pilihan-radio baris celah-12">
                    <input type="radio" name="reason_id" value="{{ $alasan->id }}" @checked(old('reason_id') == $alasan->id)> {{ $alasan->label }}
                </label>
            @endforeach
            @error('reason_id') <p class="pesan-salah">{{ $message }}</p> @enderror

            <div class="kelompok-isian jarak-atas">
                <label for="reason_note_{{ $jenis }}" class="label">Catatan</label>
                <textarea id="reason_note_{{ $jenis }}" name="reason_note" rows="3" class="input">{{ old('reason_note') }}</textarea>
                @error('reason_note') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-{{ $jenis }}')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-bahaya">{{ $jenis == 'batal' ? 'Batalkan' : 'Tolak' }} Pesanan</button>
            </div>
        </form>
    </dialog>
@endforeach
@endsection
