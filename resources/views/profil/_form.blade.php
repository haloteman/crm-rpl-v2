<section class="card p-5 sm:p-6">
    <h2 class="font-display text-xl font-extrabold">Data diri</h2>
    <p class="text-sm text-slate-600">Pastikan nomor HP aktif agar kami mudah menghubungi Anda.</p>
    <form method="POST" action="{{ route('profil.update') }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label for="name" class="label">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="field mt-1.5 @error('name') border-lost @enderror">
            @error('name') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" value="{{ $user->email }}" disabled class="field mt-1.5 bg-paper text-slate-500">
        </div>
        <div>
            <label for="phone" class="label">Nomor HP</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->customerProfile->phone) }}" class="field mt-1.5 font-mono @error('phone') border-lost @enderror">
            @error('phone') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="institution" class="label">Instansi <span class="font-normal text-slate-500">(opsional)</span></label>
            <input id="institution" name="institution" value="{{ old('institution', $user->customerProfile->institution) }}" class="field mt-1.5 @error('institution') border-lost @enderror">
            @error('institution') <p class="err">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-dark">Simpan perubahan</button>
    </form>
</section>
