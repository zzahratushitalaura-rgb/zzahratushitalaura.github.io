@extends('layouts.app')

@section('title', 'Ulasan')
@section('subtitle', 'Pantau komentar dan rating dari pembaca')

@section('content')
    <div class="toolbar">
        <form class="searchbar" method="GET">
            <input name="search" value="{{ request('search') }}" placeholder="Cari buku, pengguna, atau isi ulasan">
            <button class="btn soft" type="submit">Cari</button>
        </form>
    </div>

    <div class="review-admin-grid">
        @forelse($reviews as $review)
            <article class="review-admin-card">
                <div class="review-admin-head">
                    <div>
                        <span>{{ $review->book->category->name ?? 'Koleksi' }}</span>
                        <h3>{{ $review->book->title }}</h3>
                    </div>
                    <strong>{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</strong>
                </div>
                <p>{{ $review->comment ?: 'Tidak ada komentar tambahan.' }}</p>
                <div class="review-admin-foot">
                    <div>
                        <b>{{ $review->user->name }}</b>
                        <small>{{ $review->created_at->format('d M Y') }}</small>
                    </div>
                    <form method="POST" action="{{ route('petugas.reviews.destroy', $review) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn danger" type="submit">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty">Belum ada ulasan dari pengguna.</div>
        @endforelse
    </div>

    <div style="margin-top:20px">{{ $reviews->links() }}</div>
@endsection
