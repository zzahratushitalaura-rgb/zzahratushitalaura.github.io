@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Klik kategori untuk menampilkan data laporan')

@section('content')
    @include('reports.partials.tabbed', [
        'reportRoute' => route('reports.index'),
        'exportRoute' => route('reports.export', request()->only(['from', 'to', 'tab'])),
        'categoryStoreRoute' => route('categories.store'),
        'roleLabel' => 'admin',
    ])
@endsection
