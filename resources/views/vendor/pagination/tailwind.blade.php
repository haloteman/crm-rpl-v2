{{-- tampilan nomor halaman (dipakai oleh ->links()) --}}
@if ($paginator->hasPages())
    <nav class="halaman-nomor" aria-label="Nomor halaman">
        <p class="teks-redup">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>

        <div class="halaman-nomor-daftar">
            {{-- tombol sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="nomor mati">&lsaquo;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="nomor" rel="prev">&lsaquo;</a>
            @endif

            {{-- nomor-nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="nomor mati">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="nomor aktif">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="nomor">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- tombol berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="nomor" rel="next">&rsaquo;</a>
            @else
                <span class="nomor mati">&rsaquo;</span>
            @endif
        </div>
    </nav>
@endif
