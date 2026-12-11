@props(['lampiran'])
@if ($lampiran->attachment_type === 'file')
    <a href="{{ route('lampiran.unduh', $lampiran) }}" class="inline-flex items-center gap-2 rounded-lg border-2 border-ink bg-white px-3 py-1.5 text-xs font-bold hover:bg-lime">
        <x-icon name="document" class="size-4" /> {{ $lampiran->original_name }}
    </a>
@else
    <a href="{{ $lampiran->url_or_path }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border-2 border-ink bg-white px-3 py-1.5 text-xs font-bold hover:bg-lime">
        <x-icon name="link" class="size-4" /> {{ \Illuminate\Support\Str::limit(preg_replace('#^https?://#', '', $lampiran->url_or_path), 32) }}
    </a>
@endif