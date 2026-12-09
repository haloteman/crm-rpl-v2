<section class="kartu kartu-angka">
    <h2 style="font-size: 18px;">Riwayat status</h2>
    <ol class="garis-waktu">
        @foreach ($order->statusHistories->sortBy('changed_at') as $riwayat)
            <li>
                <div class="tebal">{{ $riwayat->from_status ? $labelStatus[$riwayat->to_status] : 'Pesanan diajukan' }}</div>
                <div class="teks-kecil teks-redup">{{ $riwayat->changed_at->translatedFormat('d M Y') }}</div>
            </li>
        @endforeach
    </ol>
</section>
