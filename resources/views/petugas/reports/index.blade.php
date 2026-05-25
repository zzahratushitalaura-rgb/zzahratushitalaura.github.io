@extends('layouts.app')

@section('title', 'Generate Laporan')
@section('subtitle', 'Klik kategori untuk menampilkan data laporan')

@section('content')
    @include('reports.partials.tabbed', [
        'reportRoute' => route('petugas.reports.index'),
        'exportRoute' => route('petugas.reports.export', request()->only(['from', 'to', 'tab'])),
        'roleLabel' => 'petugas',
    ])
@endsection
