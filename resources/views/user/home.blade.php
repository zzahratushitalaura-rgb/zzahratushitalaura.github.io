@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas perpustakaan')

@php
    $coverFor = function ($book) {
        if ($book->cover) {
            return asset('storage/'.$book->cover);
        }

        return $book->isbn
            ? 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-M.jpg'
            : 'https://placehold.co/160x230/5b0303/f2ead9?text='.urlencode($book->title);
    };

    $statusLabel = fn ($status) => [
        'menunggu' => 'Menunggu',
        'dipinjam' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
    ][$status] ?? ucfirst($status);
@endphp

@section('content')
    <section class="dashboard-shell">
        <div class="dashboard-intro">
            <span class="pk-pill">Perpustakaan Digital</span>
            <h1>Pinjam buku dengan rapi dan mudah.</h1>
            <p>Dashboard ini menampilkan ringkasan koleksi, status peminjaman, dan buku pilihan. Untuk melihat semua buku, buka halaman katalog.</p>
            <a class="btn" href="{{ route('user.catalog') }}">Buka Katalog</a>
        </div>

        <aside class="best-panel">
            <h2>Best Seller</h2>
            <div class="best-list">
                @foreach($bestBooks as $book)
                    <a class="best-item" href="{{ route('user.books.show', $book) }}">
                        <img src="{{ $coverFor($book) }}" alt="Cover {{ $book->title }}">
                        <span>
                            <strong>{{ $book->title }}</strong>
                            <small>{{ $book->author }}</small>
                        </span>
                        <span>Tersedia</span>
                    </a>
                @endforeach
            </div>
        </aside>
    </section>

    <section class="summary-grid">
        <article>
            <span>Koleksi Buku</span>
            <strong>{{ $bookCount }}</strong>
        </article>
        <article>
            <span>Total Peminjaman</span>
            <strong>{{ $borrowedCount }}</strong>
        </article>
        <article>
            <span>Status Akun</span>
            <strong>Aktif</strong>
        </article>
    </section>

    <section class="pk-section">
        <div class="section-heading">
            <div>
                <span>Riwayat Terbaru</span>
                <h2>Peminjaman kamu</h2>
            </div>
            <a class="btn" href="{{ route('user.profile') }}">Lihat Profil</a>
        </div>

        <div class="history-list">
            @forelse($activeBorrowings as $borrowing)
                <article>
                    <strong>{{ $borrowing->book->title }}</strong>
                    <span>{{ $statusLabel($borrowing->status) }}</span>
                    <small>{{ optional($borrowing->deadline_at)->format('d M Y') ?: 'Menunggu petugas' }}</small>
                </article>
            @empty
                <div class="empty">Belum ada peminjaman. Pilih buku dari katalog untuk mulai.</div>
            @endforelse
        </div>
    </section>
@endsection
