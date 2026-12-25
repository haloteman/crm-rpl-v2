@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
@if (auth()->user()->hasRole('Customer'))
    @include('dashboard.customer')
@else
    @include('dashboard.'.$jenis)
@endif
@endsection