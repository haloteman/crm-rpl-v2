@props(['dialog'])
{{-- daftar galat validasi untuk satu dialog; dikenali lewat input tersembunyi _dialog --}}
@if (old('_dialog') === $dialog && $errors->any())
    <ul class="space-y-1 rounded-xl border-2 border-ink bg-lost-tint px-4 py-3 text-sm font-semibold text-lost">
        @foreach ($errors->all() as $galat) <li>{{ $galat }}</li> @endforeach
    </ul>
@endif