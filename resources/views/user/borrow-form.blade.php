@extends('layouts.app')

@section('title', 'Form Peminjaman')
@section('subtitle', 'Silahkan isi detail peminjaman buku Anda')

@section('content')
    <section class="borrow-card">
        <a href="{{ route('user.books.show', $book) }}" style="color:#e0c1b6;font-size:15px">Kembali</a>
        <h1>FORM PEMINJAMAN</h1>
        <p class="muted" style="font-size:22px">Silahkan isi detail peminjaman buku Anda</p>

        <div style="height:1px;margin:34px 0;background:rgba(223,192,181,.18)"></div>

        <form method="POST" action="{{ route('borrowings.store', $book) }}">
            @csrf
            <div class="form-grid">
                <label style="grid-column:1/-1">Nama Lengkap
                    <input value="{{ auth()->user()->name }}" placeholder="Masukkan nama Anda" disabled>
                </label>
                <label style="grid-column:1/-1">Judul Buku
                    <input value="{{ $book->title }}" disabled>
                </label>
                <label>Tanggal Pinjam
                    <input type="date" name="borrowed_at" value="{{ old('borrowed_at', now()->format('Y-m-d')) }}" required>
                </label>
                <label>Tenggat Kembali
                    <input type="date" name="deadline_at" value="{{ old('deadline_at', now()->addDays(14)->format('Y-m-d')) }}" required>
                </label>
            </div>

            <label style="display:flex;grid-template-columns:auto 1fr;align-items:center;gap:14px;margin-top:38px;color:#dfc0b5;font-size:20px">
                <input type="checkbox" name="agree" value="1" required>
                Saya setuju dengan syarat & ketentuan
            </label>

            <button class="btn" type="submit">PINJAM SEKARANG</button>
        </form>
    </section>
@endsection
