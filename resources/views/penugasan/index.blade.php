@extends('layouts.app')
@section('title', 'Proyek Belum Ditugaskan')
@section('heading', 'Proyek Belum Ditugaskan')

@section('content')
<div class="kepala-halaman">
    <div>
        <p class="label-atas">Penugasan Proyek</p>
        <h1 class="judul-halaman">Proyek belum ditugaskan.</h1>
        <p class="sub-judul maks-672">Hanya proyek yang DP-nya sudah diterima Owner yang muncul di sini. Pilih desainer berdasarkan keahlian dan beban kerja.</p>
    </div>
</div>

@error('designer_id') <p class="kotak-pesan pesan-gagal">{{ $message }}</p> @enderror

<div class="grid-2 celah-20 rata-atas">
    @forelse ($proyek as $item)
        <section class="kartu kartu-angka">
            <div class="baris celah-8 boleh-turun">
                <span class="kode">{{ $item->order->order_code }}</span>
                <span class="lencana lencana-hijau">DP diterima</span>
            </div>
            <h2 class="atas-4 ukuran-20">{{ $item->order->title }}</h2>
            <p class="teks-kecil teks-redup">{{ $item->order->service->name }} · {{ $item->order->contact_name }}</p>
            <p class="teks-kecil potong-3-baris atas-12">{{ $item->order->description }}</p>
            <div class="baris celah-8 boleh-turun atas-12">
                <span class="lencana lencana-abu">{{ $item->order->references->count() }} referensi</span>
                <span class="lencana lencana-abu">Tenggat {{ $item->deadline->translatedFormat('d M Y') }}</span>
                <span class="lencana {{ $item->sisaHari() < 0 ? 'lencana-merah' : 'lencana-abu' }}">
                    {{ $item->sisaHari() < 0 ? 'terlambat '.abs($item->sisaHari()).' hari' : $item->sisaHari().' hari lagi' }}
                </span>
            </div>
            <div class="baris jarak-atas celah-8">
                <button type="button" onclick="bukaPopup('popup-tugaskan-{{ $item->id }}')" class="tombol tombol-utama">Tugaskan</button>
                <a href="{{ route('pemantauan.show', $item) }}" class="tombol">Detail</a>
            </div>
        </section>

        {{-- popup pilih desainer, yang keahliannya cocok di atas --}}
        @php
            $urutDesainer = $desainer->sortByDesc(fn ($orang) => $orang->designerSkills->contains('service_id', $item->order->service_id));
        @endphp
        <dialog id="popup-tugaskan-{{ $item->id }}" class="popup">
            <form method="POST" action="{{ route('penugasan.simpan', $item) }}" class="popup-isi">
                @csrf
                <p class="label-atas">Penugasan Proyek</p>
                <h2 class="ukuran-20">{{ $item->order->order_code }} · {{ $item->order->title }}</h2>

                <p class="teks-kecil tebal jarak-atas">Pilih desainer <span class="teks-opsional">urut berdasarkan kecocokan keahlian</span></p>
                @foreach ($urutDesainer as $orang)
                    <label class="pilihan-radio">
                        <div class="baris celah-8">
                            <input type="radio" name="designer_id" value="{{ $orang->id }}" required>
                            <span class="tebal">{{ $orang->id == auth()->id() ? 'Kerjakan sendiri' : $orang->name }}</span>
                            @if ($orang->designerSkills->contains('service_id', $item->order->service_id))
                                <span class="lencana lencana-hijau">Cocok</span>
                            @endif
                            <span class="teks-kecil tebal dorong-kanan">{{ $orang->proyek_aktif }} proyek aktif</span>
                        </div>
                        <div class="baris celah-4 boleh-turun atas-6">
                            @foreach ($orang->designerSkills as $keahlian)
                                <span class="lencana lencana-abu">{{ $keahlian->service->name }}</span>
                            @endforeach
                        </div>
                    </label>
                @endforeach

                <div class="aksi-form">
                    <button type="button" onclick="tutupPopup('popup-tugaskan-{{ $item->id }}')" class="tombol">Batal</button>
                    <button type="submit" class="tombol tombol-gelap">Tugaskan</button>
                </div>
            </form>
        </dialog>
    @empty
        <p class="kartu kartu-isi teks-tengah teks-redup">Semua proyek sudah ditugaskan.</p>
    @endforelse
</div>
@endsection
