@extends('layouts.app')
@section('title', $project->order->title)
@section('heading', 'Detail Proyek')

@section('content')
<p class="teks-kecil">
    <a href="{{ route('pemantauan.index') }}" class="tautan">Semua Proyek</a>
    / <span class="kode">{{ $project->order->order_code }}</span>
</p>

<div class="kepala-halaman jarak-atas">
    <div>
        <div class="baris" style="gap: 8px; flex-wrap: wrap;">
            <span class="lencana lencana-biru">{{ $project->status->label }}</span>
            <span class="lencana lencana-abu">{{ $project->order->service->name }}</span>
        </div>
        <h1 class="judul-halaman" style="margin-top: 8px;">{{ $project->order->title }}</h1>
        @role('Owner')
            <p class="sub-judul">Hanya lihat. Penugasan dan progres diatur Kepala Staf dan Desainer.</p>
        @endrole
    </div>
    @can('project.assign')
        @if (in_array($project->status->code, ['dikerjakan', 'revisi']))
            <button type="button" onclick="bukaPopup('popup-pindah')" class="tombol">Pindahkan</button>
        @elseif ($project->status->code == 'menunggu_penugasan')
            <a href="{{ route('penugasan.index') }}" class="tombol tombol-utama">Tugaskan</a>
        @endif
    @endcan
</div>

@include('pemantauan.rincian')

@can('project.assign')
    {{-- popup pindahkan proyek (dibuka lagi otomatis kalau gagal disimpan) --}}
    <dialog id="popup-pindah" class="popup" @if ($errors->has('note') || $errors->has('designer_id')) data-buka-otomatis @endif>
        <form method="POST" action="{{ route('penugasan.pindah', $project) }}" class="popup-isi">
            @csrf
            <p class="label-atas">Pindahkan proyek</p>
            <h2 style="font-size: 20px;">{{ $project->order->order_code }} · {{ $project->order->title }}</h2>
            <p class="kotak-pesan latar-lime-muda teks-kecil jarak-atas" style="font-weight: 400;">
                Riwayat progres tetap tersimpan. Desainer lama tidak bisa membuka proyek ini lagi dan keluar dari chat proyek.
            </p>

            <p class="teks-kecil tebal">Desainer pengganti</p>
            @foreach ($desainer->where('id', '!=', $project->designer_id) as $orang)
                <label class="pilihan-radio baris" style="gap: 8px;">
                    <input type="radio" name="designer_id" value="{{ $orang->id }}" @checked(old('designer_id') == $orang->id)>
                    <span class="tebal">{{ $orang->name }}</span>
                    @if ($orang->designerSkills->contains('service_id', $project->order->service_id))
                        <span class="lencana lencana-hijau">Cocok</span>
                    @endif
                    <span class="teks-kecil tebal" style="margin-left: auto;">{{ $orang->proyek_aktif }} proyek aktif</span>
                </label>
            @endforeach
            @error('designer_id') <p class="pesan-salah">{{ $message }}</p> @enderror

            <div class="kelompok-isian jarak-atas">
                <label for="note" class="label">Alasan pemindahan</label>
                <textarea id="note" name="note" rows="3" class="input">{{ old('note') }}</textarea>
                @error('note') <p class="pesan-salah">{{ $message }}</p> @enderror
            </div>

            <div class="aksi-form">
                <button type="button" onclick="tutupPopup('popup-pindah')" class="tombol">Batal</button>
                <button type="submit" class="tombol tombol-gelap">Pindahkan</button>
            </div>
        </form>
    </dialog>
@endcan
@endsection
