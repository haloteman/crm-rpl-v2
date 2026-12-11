@extends('layouts.app')
@section('title', 'Ubah Profil')
@section('heading', 'Pengaturan')

@section('content')
<a href="{{ route('profil.show') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-violet underline underline-offset-4 hover:text-ink"><x-icon name="arrow-left" class="size-3.5" /> Kembali ke pengaturan</a>
<h1 class="page-title mt-3">Ubah profil.</h1>
<div class="mt-5 max-w-2xl">@include('profil._form')</div>
@endsection