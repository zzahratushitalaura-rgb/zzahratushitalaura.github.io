@extends('layouts.app')

@section('title', 'Kelola Kategori')
@section('subtitle', 'Kelompokkan koleksi buku agar mudah ditemukan')

@section('content')
    <div class="grid grid-2">
        <form class="card panel" method="POST" action="{{ route('petugas.categories.store') }}">
            @csrf
            <h2 style="margin-top:0">Tambah Kategori</h2>
            <label>Nama <input name="name" required></label>
            <label>Deskripsi <textarea name="description"></textarea></label>
            <button class="btn" type="submit">Simpan</button>
        </form>
        <div class="card panel table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Buku</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong><div class="muted">{{ $category->description }}</div></td>
                        <td>{{ $category->books_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('petugas.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            {{ $categories->links() }}
        </div>
    </div>
@endsection
