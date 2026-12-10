@extends('layouts.base')

@section('body')
@php $gelap = trim($__env->yieldContent('kiri-tema', 'gelap')) === 'gelap'; @endphp
<div class="grid min-h-screen lg:grid-cols-[1fr_1fr]">
    <aside class="relative hidden flex-col overflow-hidden border-r-2 border-ink p-12 lg:flex {{ $gelap ? 'bg-ink text-white' : 'bg-[#e4e0f8]' }}">
        <a href="{{ route('website.beranda') }}"><x-logo class="{{ $gelap ? '[&>span:last-child]:text-white' : '' }}" /></a>

        <div class="relative z-10 my-auto max-w-md">
            @hasSection('kiri-label') <span class="badge {{ $gelap ? 'bg-sun text-ink' : 'bg-ink text-white' }} px-3 py-1 text-xs">@yield('kiri-label')</span> @endif
            <h2 class="mt-5 font-display text-6xl font-extrabold leading-[1.02]">@yield('kiri-judul')</h2>
            @hasSection('kiri-teks') <p class="mt-5 text-lg {{ $gelap ? 'text-white/75' : 'text-ink/70' }}">@yield('kiri-teks')</p> @endif
            @hasSection('kiri-daftar') @yield('kiri-daftar') @endif
        </div>

        <p class="relative z-10 text-xs {{ $gelap ? 'text-white/60' : 'text-ink/60' }}">&copy; PT Media Creative</p>

        <div aria-hidden="true" class="absolute -bottom-40 left-1/3 size-[26rem] rounded-full {{ $gelap ? 'bg-lime' : 'border-2 border-ink bg-ink' }}"></div>
        <div aria-hidden="true" class="absolute -bottom-16 -left-16 size-40 rounded-full border-2 border-ink bg-sun"></div>
        <div aria-hidden="true" class="absolute right-24 top-28 size-24 rotate-[-8deg] rounded-2xl border-2 border-ink {{ $gelap ? 'bg-violet' : 'bg-lime' }} shadow-[5px_5px_0_0_var(--color-sun)]"></div>
    </aside>

    <main class="flex flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('website.beranda') }}" class="mb-8 lg:hidden"><x-logo /></a>
        <div class="w-full max-w-[480px]">
            <div class="card p-6 sm:p-9">@yield('content')</div>
            @hasSection('luar-kartu') <div class="mt-5 text-center text-sm text-slate-600">@yield('luar-kartu')</div> @endif
        </div>
    </main>
</div>
@endsection