@extends('layouts.app')

@section('title', 'Kelola Buku')
@section('subtitle', 'Tambah, edit, hapus, cari, filter, dan lihat detail koleksi')

@section('content')
    <div class="toolbar">
        <form class="searchbar" method="GET">
            <input name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis">
            <select name="category">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="btn soft" type="submit">Filter</button>
        </form>
        <a class="btn" href="{{ route('petugas.books.create') }}">Tambah Buku</a>
    </div>
    <div class="card panel table-wrap">
        <table>
            <thead><tr><th>Judul</th><th>Kategori</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($books as $book)
                <tr>
                    <td><strong>{{ $book->title }}</strong><div class="muted">{{ $book->author }} · {{ $book->publisher }}</div></td>
                    <td>{{ $book->category->name }}</td>
                    <td>{{ $book->stock }}</td>
                    <td><span class="badge {{ $book->stock > 0 ? 'success' : 'warn' }}">{{ $book->status }}</span></td>
                    <td style="display:flex;gap:8px;flex-wrap:wrap">
                        <a class="btn soft" href="{{ route('petugas.books.show', $book) }}">Detail</a>
                        <a class="btn soft" href="{{ route('petugas.books.edit', $book) }}">Edit</a>
                        <form method="POST" action="{{ route('petugas.books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty">Belum ada buku. Tambahkan koleksi pertama untuk mulai menggunakan sistem.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $books->links() }}
    </div>
@endsection
