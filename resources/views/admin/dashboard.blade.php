@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Akses penuh untuk mengatur seluruh data PustakaKita')

@section('content')
    @include('admin.dashboard-partials.stats')
@endsection
