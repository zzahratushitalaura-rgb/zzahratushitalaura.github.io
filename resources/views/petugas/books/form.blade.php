@extends('layouts.app')

@section('title', $book->exists ? 'Edit Buku' : 'Tambah Buku')
@section('subtitle', 'Lengkapi data buku dengan validasi input')

@section('content')
    <form class="card panel" method="POST" action="{{ $book->exists ? route('petugas.books.update', $book) : route('petugas.books.store') }}" enctype="multipart/form-data">
        @csrf
        @if($book->exists) @method('PUT') @endif
        <div class="form-grid">
            <label>Judul <input name="title" value="{{ old('title', $book->title) }}" required></label>
            <label>Penulis <input name="author" value="{{ old('author', $book->author) }}" required></label>
            <label>Penerbit <input name="publisher" value="{{ old('publisher', $book->publisher) }}"></label>
            <label>Tahun Terbit <input type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}"></label>
            <label>ISBN <input name="isbn" value="{{ old('isbn', $book->isbn) }}"></label>
            <label>Stok <input type="number" name="stock" min="0" value="{{ old('stock', $book->stock ?? 1) }}" required></label>
            <label>Kategori
                <select name="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Status
                <select name="status" required>
                    <option value="tersedia" @selected(old('status', $book->status) === 'tersedia')>Tersedia</option>
                    <option value="dipinjam" @selected(old('status', $book->status) === 'dipinjam')>Dipinjam</option>
                </select>
            </label>
            <label>Cover Buku <input type="file" name="cover" accept="image/*"></label>
        </div>
        <label style="margin-top:16px">Deskripsi <textarea name="description">{{ old('description', $book->description) }}</textarea></label>
        <div style="display:flex;gap:10px;margin-top:18px">
            <button class="btn" type="submit">Simpan Buku</button>
            <a class="btn soft" href="{{ route('petugas.books.index') }}">Batal</a>
        </div>
    </form>
@endsection
