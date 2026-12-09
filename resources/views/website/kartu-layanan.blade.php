<div class="kartu kartu-layanan">
    <x-ikon-layanan :layanan="$layanan" />
    <h3>{{ $layanan->name }}</h3>
    <p class="teks-kecil teks-redup">{{ $layanan->short_description }}</p>
    <a href="{{ route('pesanan.create', $layanan->slug) }}" class="tombol tombol-gelap tombol-kecil">Ajukan Pesanan</a>
    <a href="{{ \App\Services\WaLinkBuilder::buildAdminInquiry($layanan) }}" target="_blank" rel="noopener" class="tombol tombol-kecil">Tanya via WhatsApp</a>
    <a href="{{ route('website.layanan.show', $layanan->slug) }}" class="tautan-kembali" style="margin-top: 4px;">Lihat detail →</a>
</div>
