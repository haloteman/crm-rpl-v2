@props(['bedaDariLama' => false])
{{-- butuh x-data="passwordForm()" di induknya --}}
<ul class="mt-4 space-y-1.5 text-sm">
    @foreach ([['panjang', 'Minimal 8 karakter'], ['hurufBesarKecil', 'Ada huruf besar dan huruf kecil'], ['angka', 'Ada angka']] as [$kunci, $teks])
        <li class="flex items-center gap-2" :class="{{ $kunci }} ? 'font-semibold' : 'text-slate-600'">
            <span class="flex size-4 items-center justify-center rounded-full border-[1.5px] border-ink" :class="{{ $kunci }} ? 'bg-lime' : 'bg-white'"><x-icon name="check" class="size-2.5" x-show="{{ $kunci }}" /></span>{{ $teks }}
        </li>
    @endforeach
    @if ($bedaDariLama)
        <li class="flex items-center gap-2" :class="beda ? 'font-semibold' : 'text-slate-600'"><span class="flex size-4 items-center justify-center rounded-full border-[1.5px] border-ink" :class="beda ? 'bg-lime' : 'bg-white'"><x-icon name="check" class="size-2.5" x-show="beda" /></span>Berbeda dari password lama</li>
    @endif
    <li class="flex items-center gap-2" :class="sama ? 'font-semibold' : 'text-slate-600'"><span class="flex size-4 items-center justify-center rounded-full border-[1.5px] border-ink" :class="sama ? 'bg-lime' : 'bg-white'"><x-icon name="check" class="size-2.5" x-show="sama" /></span>Ulangi password sama dengan password baru</li>
</ul>