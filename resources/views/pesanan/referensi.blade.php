<h3 class="jarak-atas-besar" style="font-size: 14px; font-family: var(--font-biasa);">Referensi dari customer</h3>
<ul class="daftar-referensi">
    @forelse ($order->references as $referensi)
        <li>
            @if ($referensi->reference_type === 'file')
                <a href="{{ route('referensi.unduh', $referensi) }}" class="tautan">{{ $referensi->original_name }}</a>
                <span class="teks-kecil teks-redup">· {{ number_format($referensi->file_size / 1048576, 1, ',', '.') }} MB</span>
            @else
                Tautan: <a href="{{ $referensi->url_or_path }}" target="_blank" rel="noopener" class="tautan">{{ $referensi->url_or_path }}</a>
            @endif
        </li>
    @empty
        <li class="teks-redup">Tidak ada referensi.</li>
    @endforelse
</ul>
