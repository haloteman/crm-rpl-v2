@extends(auth()->check() ? 'layouts.app' : 'layouts.base')
@section('title', 'Akses Ditolak')
@section(auth()->check() ? 'content' : 'body')
<div class="mx-auto mt-6 max-w-2xl sm:mt-16">
    <div class="card relative overflow-hidden p-8 text-center sm:p-12">
        <div aria-hidden="true" class="absolute -left-8 -top-8 size-32 rounded-full border-2 border-ink bg-sun"></div>
        <div aria-hidden="true" class="absolute -bottom-6 -right-6 size-24 rotate-12 rounded-2xl border-2 border-ink bg-lime"></div>
        <p class="relative font-display text-8xl font-extrabold leading-none sm:text-9xl">403</p>
        <h1 class="relative mt-4 font-display text-3xl font-extrabold">Akses ditolak.</h1>
        <p class="relative mx-auto mt-3 max-w-md text-slate-600">{{ $exception->getMessage() ?: 'Halaman ini bukan untuk role Anda. Kembali ke dashboard untuk melanjutkan pekerjaan.' }}</p>
        <a href="{{ auth()->check() ? route('beranda') : route('website.beranda') }}" class="btn-primary relative mt-6">{{ auth()->check() ? 'Kembali ke dashboard' : 'Kembali ke beranda' }}</a>
    </div>
</div>
@endsection