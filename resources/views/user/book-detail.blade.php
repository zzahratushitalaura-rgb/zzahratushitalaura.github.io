@extends('layouts.app')

@section('title', 'Detail Buku')
@section('subtitle', $book->title)

@php
    $cover = $book->cover
        ? asset('storage/'.$book->cover)
        : ($book->isbn ? 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-L.jpg?default=false' : null);

    $coverToneFor = function ($book) {
        $tones = ['#5b0303', '#244236', '#27385f', '#704019', '#4b315f', '#6b2635'];
        return $tones[crc32($book->title) % count($tones)];
    };

    $synopsisMap = [
        'Laut Bercerita' => 'Kisah Biru Laut dan kawan-kawan aktivis yang berjuang di masa penuh tekanan. Novel ini menyorot keberanian, kehilangan, keluarga, dan ingatan yang terus mencari keadilan.',
        'Cantik Itu Luka' => 'Perjalanan keluarga Dewi Ayu dibalut realisme magis, sejarah, dan luka sosial. Ceritanya tajam, gelap, sekaligus memikat lewat tokoh-tokoh yang sulit dilupakan.',
        'Milea Suara Dari Dilan' => 'Sudut pandang Dilan tentang masa remaja, cinta, dan perpisahan dengan Milea. Buku ini ringan dibaca, hangat, dan penuh kenangan khas masa sekolah.',
        'Cosmos' => 'Ajakan menjelajah alam semesta, sejarah ilmu pengetahuan, dan posisi manusia di tengah keluasan kosmos. Cocok untuk pembaca yang ingin sains terasa dekat.',
        'A Brief History Of Time' => 'Pembahasan tentang waktu, lubang hitam, asal-usul semesta, dan pertanyaan besar fisika modern. Bahasanya dirancang agar gagasan rumit tetap bisa diikuti pembaca umum.',
        'Dasar Pemrograman Web' => 'Panduan awal membangun halaman web dari struktur HTML, gaya CSS, sampai logika dasar aplikasi. Materinya dibuat bertahap agar mudah diikuti pemula.',
        'Manajemen Usaha Kecil' => 'Buku praktis untuk mengelola usaha kecil, mulai dari perencanaan, pencatatan keuangan, pemasaran, hingga menjaga pelanggan. Cocok untuk pelajar dan calon wirausaha.',
        'Ronggeng Dukuh Paruk' => 'Kisah Srintil dan Dukuh Paruk yang berubah oleh tradisi, cinta, dan gejolak zaman. Novel ini kuat dalam suasana desa serta konflik batin tokohnya.',
    ];

    $synopsis = $synopsisMap[$book->title] ?? $book->description ?: 'Buku pilihan PustakaKita yang siap menemani waktu membaca kamu. Ajukan peminjaman, tunggu persetujuan petugas, lalu ambil buku di perpustakaan.';
@endphp

@section('content')
    <section class="detail-layout">
        <div class="detail-main">
            <a class="detail-back" href="{{ route('user.catalog') }}">Kembali</a>
            <div class="detail-top">
                <div class="detail-cover-frame">
                    @if($cover)
                        <img class="book-cover" src="{{ $cover }}" alt="Cover {{ $book->title }}" onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
                        <div class="catalog-cover-art detail-cover-fallback" style="--cover-tone: {{ $coverToneFor($book) }}">
                            <span>{{ $book->category->name }}</span>
                            <strong>{{ $book->title }}</strong>
                            <small>PustakaKita</small>
                        </div>
                    @else
                        <div class="catalog-cover-art" style="--cover-tone: {{ $coverToneFor($book) }}">
                            <span>{{ $book->category->name }}</span>
                            <strong>{{ $book->title }}</strong>
                            <small>PustakaKita</small>
                        </div>
                    @endif
                </div>
                <div class="detail-copy">
                    <span class="detail-category">{{ $book->category->name }}</span>
                    <h1>{{ $book->title }}</h1>
                    <p class="detail-author">oleh {{ $book->author }}</p>
                    <div class="detail-facts">
                        <div><span>Penerbit</span><strong>{{ $book->publisher ?: '-' }}</strong></div>
                        <div><span>Tahun</span><strong>{{ $book->published_year ?: '-' }}</strong></div>
                        <div><span>ISBN</span><strong>{{ $book->isbn ?: '-' }}</strong></div>
                        <div><span>Stok</span><strong>{{ $book->stock }} Buku</strong></div>
                    </div>
                </div>
            </div>

            <div class="detail-synopsis">
                <span>Sinopsis</span>
                <p>{{ $synopsis }}</p>
            </div>

            <div class="detail-actions">
                <a class="btn detail-borrow" href="{{ route('user.books.borrow', $book) }}" @if($book->stock < 1) aria-disabled="true" @endif>Pinjam Buku</a>
            </div>
        </div>

        <aside class="review-panel" id="ulasan">
            <div class="review-heading">
                <span>Ulasan</span>
                <strong>{{ $book->reviews->count() }} komentar</strong>
            </div>
            @forelse($book->reviews as $review)
                <div class="review-card">
                    <div class="review-avatar">{{ strtoupper(substr($review->user->name, 0, 1)) }}</div>
                    <div>
                        <strong>{{ $review->user->name }}</strong>
                        <div class="review-stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                        <p>{{ $review->comment }}</p>
                    </div>
                </div>
            @empty
                <div class="review-empty">
                    <strong>Belum ada ulasan</strong>
                    <p>Jadilah pembaca pertama yang memberi pengalaman membaca.</p>
                </div>
            @endforelse

            <form class="review-form" method="POST" action="{{ route('reviews.store', $book) }}">
                @csrf
                <input name="comment" placeholder="Tulis ulasan singkat..." required>
                <select name="rating" required>
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                </select>
                <button type="submit">Kirim</button>
            </form>
        </aside>
    </section>
@endsection
