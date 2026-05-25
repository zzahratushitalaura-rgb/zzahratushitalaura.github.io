@extends('layouts.app')

@section('title', 'Detail Buku')
@section('subtitle', $book->title)

@section('content')
    <div class="grid grid-2">
        <div class="card panel">
            <div style="height:260px;border-radius:18px;display:grid;place-items:center;color:#fff;background:linear-gradient(135deg,var(--brown-dark),var(--black));font-size:34px;font-weight:900;text-align:center;padding:24px">{{ $book->title }}</div>
        </div>
        <div class="card panel">
            <h2 style="margin-top:0">{{ $book->title }}</h2>
            <p class="muted">{{ $book->description }}</p>
            <p><strong>Penulis:</strong> {{ $book->author }}</p>
            <p><strong>Kategori:</strong> {{ $book->category->name }}</p>
            <p><strong>ISBN:</strong> {{ $book->isbn ?: '-' }}</p>
            <p><strong>Stok:</strong> {{ $book->stock }}</p>
        </div>
    </div>
    <div class="card panel" style="margin-top:18px">
        <h2 style="margin-top:0">Ulasan</h2>
        @forelse($book->reviews as $review)
            <div style="border-bottom:1px solid var(--line);padding:12px 0"><strong>{{ $review->user->name }}</strong> · {{ $review->rating }}/5<div class="muted">{{ $review->comment }}</div></div>
        @empty
            <div class="empty">Belum ada ulasan untuk buku ini.</div>
        @endforelse
    </div>
@endsection
