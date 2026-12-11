@props(['name', 'label', 'model', 'placeholder' => '', 'auto' => 'new-password'])
<div {{ $attributes->merge(['class' => 'mt-4']) }}>
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <div class="relative mt-1.5">
        <input id="{{ $name }}" name="{{ $name }}" :type="lihat ? 'text' : 'password'" type="password" x-model="{{ $model }}" autocomplete="{{ $auto }}" placeholder="{{ $placeholder }}"
               class="field pr-12 @error($name) border-lost @enderror">
        <button type="button" @click="lihat = ! lihat" :aria-label="lihat ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-600 hover:text-ink">
            <x-icon name="eye" x-show="! lihat" class="size-5" /><x-icon name="eye-slash" x-show="lihat" x-cloak class="size-5" />
        </button>
    </div>
    @error($name) <p class="err">{{ $message }}</p> @enderror
</div>