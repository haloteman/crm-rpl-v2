{{-- daftar referensi pesanan (file dan tautan). Pakai: @include('pesanan.referensi', ['order' => $order]) --}}
<div class="flex flex-wrap gap-2">
    @forelse ($order->references as $ref)
        @if ($ref->reference_type === 'file')
            <a href="{{ route('referensi.unduh', $ref) }}" class="inline-flex items-center gap-2 rounded-lg border-2 border-ink bg-white px-3 py-1.5 text-xs font-bold hover:bg-lime">
                <x-icon name="document" class="size-4" /> {{ $ref->original_name }} <span class="tag">File</span>
            </a>
        @else
            <a href="{{ $ref->url_or_path }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border-2 border-ink bg-white px-3 py-1.5 text-xs font-bold hover:bg-lime">
                <x-icon name="link" class="size-4" /> {{ \Illuminate\Support\Str::limit(preg_replace('#^https?://#', '', $ref->url_or_path), 32) }} <span class="tag">Tautan</span>
            </a>
        @endif
    @empty
        <span class="text-sm text-slate-500">Tidak ada referensi.</span>
    @endforelse
</div>