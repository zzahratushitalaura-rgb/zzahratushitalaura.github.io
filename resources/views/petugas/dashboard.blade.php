@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('subtitle', 'Kelola operasional buku, peminjaman, dan pengembalian')

@section('content')
    @include('petugas.dashboard-partials.stats')
@endsection
