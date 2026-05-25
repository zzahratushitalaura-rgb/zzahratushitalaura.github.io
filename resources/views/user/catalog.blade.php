@extends('layouts.app')

@section('title', 'Katalog')
@section('subtitle', 'Pilih buku sesuai kebutuhan')

@php
    $coverFor = function ($book) {
        if ($book->cover) {
            return asset('storage/'.$book->cover);
        }

        return $book->isbn ? 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-L.jpg?default=false' : null;
    };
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

    $synopsisFor = fn ($book) => $synopsisMap[$book->title] ?? $book->description ?: 'Buku pilihan PustakaKita yang siap menemani waktu membaca kamu. Ajukan peminjaman, tunggu persetujuan petugas, lalu ambil buku di perpustakaan.';
@endphp

@section('content')
    <section class="catalog-page">
        <div class="section-heading">
            <div>
                <span>Katalog Buku</span>
                <h1>Pilih buku sesuai kebutuhan</h1>
            </div>
            <form method="GET" class="catalog-filter">
                <input name="search" value="{{ request('search') }}" placeholder="Cari buku atau penulis">
                <select name="category">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="btn" type="submit">Cari</button>
            </form>
        </div>

        <div class="book-grid">
            @forelse($books as $book)
                <article class="book-card">
                    <a href="{{ route('user.books.show', $book) }}">
                        <div class="book-cover-wrap">
                            @if($coverFor($book))
                                <img class="book-cover" src="{{ $coverFor($book) }}" alt="Cover {{ $book->title }}" onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
                                <div class="catalog-cover-art cover-fallback" style="--cover-tone: {{ $coverToneFor($book) }}">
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
                    </a>
                    <div class="book-card-body">
                        <div class="book-card-meta">
                            <span>{{ $book->category->name }}</span>
                            <span>{{ $book->published_year ?: 'Koleksi' }}</span>
                        </div>
                        <h3>{{ $book->title }}</h3>
                        <p>{{ $book->author }}</p>
                        <p class="book-synopsis">{{ $synopsisFor($book) }}</p>
                        <div class="tiny-actions">
                            <span class="badge">{{ $book->stock > 0 ? 'Tersedia' : 'Habis' }}</span>
                            <a class="btn" href="{{ route('user.books.show', $book) }}">Detail</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty" style="grid-column:1/-1">Buku tidak ditemukan. Coba kata kunci lain.</div>
            @endforelse
        </div>

        <div style="margin-top:24px">{{ $books->links() }}</div>
    </section>
@endsection
