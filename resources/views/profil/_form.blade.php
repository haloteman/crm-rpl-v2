<form method="POST" action="{{ route('profil.update') }}" class="card p-5 sm:p-6">
    @csrf
    <div class="flex items-center gap-4">
        <span class="flex size-14 items-center justify-center rounded-full border-2 border-ink bg-lime font-display text-xl font-extrabold">{{ collect(explode(' ', $user->name))->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</span>
        <div><h2 class="font-display text-xl font-extrabold">Profil</h2><p class="text-sm text-slate-600">Dipakai Admin untuk menghubungi Anda.</p></div>
    </div>
    <div class="mt-5">
        <label for="name" class="label">Nama lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="field mt-1.5 @error('name') border-lost @enderror">
        @error('name') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-4">
        <label for="email" class="label">Email</label>
        <input id="email" type="email" value="{{ $user->email }}" disabled class="field mt-1.5 cursor-not-allowed bg-paper">
        <p class="mt-1 text-xs text-slate-500">Email dipakai untuk masuk dan tidak dapat diubah di sini.</p>
    </div>
    <div class="mt-4">
        <label for="phone" class="label">Nomor HP</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->customerProfile->phone) }}" class="field mt-1.5 @error('phone') border-lost @enderror">
        <p class="mt-1 text-xs text-slate-500">Disimpan dalam format internasional untuk tautan WhatsApp.</p>
        @error('phone') <p class="err">{{ $message }}</p> @enderror
    </div>
    <div class="mt-4">
        <label for="institution" class="label">Instansi <span class="tag ml-1">Opsional</span></label>
        <input id="institution" name="institution" type="text" value="{{ old('institution', $user->customerProfile->institution) }}" class="field mt-1.5 @error('institution') border-lost @enderror">
        @error('institution') <p class="err">{{ $message }}</p> @enderror
    </div>
    <button type="submit" class="btn-primary mt-6">Simpan perubahan</button>
</form>