<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PustakaKita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        :root {
            --ink: #231f20;
            --muted: #6f6258;
            --paper: #fffaf0;
            --cream: #f3eadb;
            --maroon: #651414;
            --wine: #8b2f2f;
            --maroon-soft: #8a4540;
            --cream-deep: #e7d2b7;
            --line: #eadcc8;
        }
        body { margin: 0; background: #e8dece; color: var(--ink); font-family: Inter, system-ui, sans-serif; font-size: 15px; }
        a { color: inherit; text-decoration: none; }
        .page { width: min(1280px, calc(100% - 48px)); min-height: 100vh; margin: 0 auto; background: var(--paper); box-shadow: 0 30px 90px rgba(55, 38, 23, .12); }
        .nav { min-height: 68px; display: flex; align-items: center; justify-content: space-between; padding: 0 38px; background: #fffaf0; border-bottom: 1px solid var(--line); }
        .brand { display: inline-flex; align-items: center; gap: 10px; color: var(--maroon); font-weight: 800; font-size: 18px; }
        .brand::before { content: "PK"; display: grid; place-items: center; width: 36px; height: 36px; border-radius: 8px; color: #fffaf0; background: var(--maroon); font-size: 13px; }
        .links { display: flex; align-items: center; gap: 28px; color: var(--muted); font-size: 13px; font-weight: 700; }
        .auth { display: flex; gap: 10px; }
        .auth a, .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 38px; border-radius: 10px; padding: 9px 18px; color: #fffaf0; background: var(--maroon); font-weight: 800; font-size: 13px; box-shadow: 0 10px 22px rgba(101, 20, 20, .18); }
        .auth a:first-child { color: var(--maroon); background: #f0dfca; box-shadow: none; }
        .hero { display: grid; grid-template-columns: minmax(0, 1fr) 420px; gap: 52px; align-items: center; padding: 72px 64px 52px; background: linear-gradient(135deg, #fffaf0 0%, #f4eadc 58%, #e8d9c4 100%); }
        .pill { display: inline-flex; border-radius: 999px; padding: 8px 15px; color: var(--maroon); background: rgba(101, 20, 20, .10); font-size: 12px; font-weight: 800; }
        h1 { margin: 18px 0 14px; max-width: 620px; color: var(--maroon); font-family: "Playfair Display", Georgia, serif; font-size: 54px; line-height: 1.04; letter-spacing: 0; }
        .hero p { margin: 0 0 24px; max-width: 560px; line-height: 1.75; font-size: 15px; color: var(--muted); }
        .hero-actions { display: flex; align-items: center; gap: 14px; }
        .ghost { color: var(--maroon); font-weight: 800; font-size: 13px; }
        .best { border-radius: 8px; padding: 24px; background: var(--maroon); color: #f7e7c8; box-shadow: 0 22px 50px rgba(101, 20, 20, .18); }
        .best h2 { margin: 0 0 16px; color: #fffaf0; font-size: 16px; font-weight: 800; }
        .best-item { display: grid; grid-template-columns: 1fr auto; gap: 12px; align-items: center; margin-top: 12px; border-radius: 8px; padding: 14px 15px; background: rgba(255, 250, 240, .08); border: 1px solid rgba(255, 250, 240, .11); }
        .best-item strong { display: block; line-height: 1.2; color: #fffaf0; font-size: 13px; }
        .best-item small { color: #d7c5aa; font-size: 12px; }
        .status { color: var(--maroon) !important; background: var(--cream); border-radius: 999px; padding: 5px 9px; font-weight: 800; }
        .section { padding: 42px 64px 46px; }
        .section small { display: block; margin-bottom: 6px; color: var(--maroon-soft); font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: .08em; }
        .section h2 { margin: 0 0 24px; color: var(--maroon); font-family: "Playfair Display", Georgia, serif; font-size: 34px; line-height: 1.1; }
        .book-grid, .step-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .book-card { overflow: hidden; border-radius: 8px; background: #fffdf8; border: 1px solid var(--line); box-shadow: 0 16px 34px rgba(55, 38, 23, .09); transition: transform .2s ease, box-shadow .2s ease; }
        .book-card:hover { transform: translateY(-4px); box-shadow: 0 22px 42px rgba(55, 38, 23, .14); }
        .book-cover { min-height: 238px; display: grid; place-items: center; padding: 20px; background: linear-gradient(135deg, var(--maroon), var(--wine)); }
        .real-cover { width: 142px; height: 198px; object-fit: cover; border-radius: 4px; box-shadow: 0 18px 28px rgba(35, 8, 8, .28); }
        .cover-art { width: 142px; min-height: 198px; display: grid; align-content: space-between; border-radius: 6px; padding: 16px 12px; color: var(--cream); background: linear-gradient(160deg, #7b1d1d, #3f0808); border: 2px solid rgba(255, 250, 240, .38); box-shadow: 0 18px 28px rgba(35, 8, 8, .28); text-align: center; }
        .cover-art span { color: var(--cream-deep); font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .cover-art strong { display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 4; color: #fffaf0; font-family: "Playfair Display", Georgia, serif; font-size: 21px; line-height: 1.05; }
        .cover-art.cover-fallback { display: none; }
        .book-body { padding: 20px; }
        .book-meta { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; color: var(--maroon-soft); font-size: 12px; font-weight: 800; }
        .book-body h3 { min-height: 52px; display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 2; margin: 0 0 5px; color: var(--maroon); font-size: 21px; line-height: 1.24; }
        .book-body p { margin: 0; color: var(--muted); line-height: 1.65; }
        .book-body .synopsis { min-height: 106px; display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 4; margin-top: 12px; }
        .step-grid { grid-template-columns: repeat(4, 1fr); }
        .step { min-height: 120px; border-radius: 8px; padding: 16px; background: #fff; border: 1px solid var(--line); color: var(--muted); }
        .step b { display: grid; place-items: center; width: 30px; height: 30px; border-radius: 8px; background: var(--maroon); color: #fffaf0; font-size: 12px; }
        .step strong { display: block; margin-top: 14px; color: var(--ink); font-size: 14px; }
        .step small { color: var(--muted); text-transform: none; font-weight: 500; line-height: 1.5; }
        .cta { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin: 18px 58px 34px; border-radius: 8px; padding: 28px 30px; background: var(--maroon); color: #f7e7c8; }
        .cta h2 { margin: 0 0 6px; color: #fffaf0; font-family: "Playfair Display", Georgia, serif; font-size: 28px; line-height: 1.1; }
        .cta p { margin: 0; color: #e6c7b5; }
        .contact { display: grid; grid-template-columns: 1fr auto auto; align-items: center; gap: 22px; padding: 24px 38px; background: var(--maroon); color: #fffaf0; font-size: 13px; }
        .contact strong { display: block; margin-bottom: 4px; font-size: 16px; }
        .contact-card { display: grid; gap: 3px; min-width: 190px; border-left: 1px solid rgba(255, 250, 240, .18); padding-left: 20px; color: #d9c6ad; }
        .contact-card b { color: #fffaf0; font-size: 12px; text-transform: uppercase; letter-spacing: .08em; }
        @media (max-width: 780px) {
            .page { width: 100%; }
            .links { display: none; }
            .hero { grid-template-columns: 1fr; padding: 38px 24px 24px; }
            h1 { font-size: 38px; }
            .section { padding: 24px; }
            .book-grid, .step-grid { grid-template-columns: 1fr; }
            .cta { margin-inline: 24px; flex-direction: column; align-items: flex-start; }
            .contact { grid-template-columns: 1fr; padding-inline: 24px; }
            .contact-card { border-left: 0; padding-left: 0; }
        }
    </style>
</head>
<body>
    @php
        $featuredBooks = [
            [
                'category' => 'Novel',
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'isbn' => '9786024246945',
                'synopsis' => 'Kisah Biru Laut dan kawan-kawan aktivis yang berjuang di masa penuh tekanan. Novel ini menyorot keberanian, kehilangan, keluarga, dan ingatan yang terus mencari keadilan.',
            ],
            [
                'category' => 'Sastra',
                'title' => 'Cantik Itu Luka',
                'author' => 'Eka Kurniawan',
                'isbn' => '9786020312583',
                'synopsis' => 'Perjalanan keluarga Dewi Ayu dibalut realisme magis, sejarah, dan luka sosial. Ceritanya tajam, gelap, sekaligus memikat lewat tokoh-tokoh yang sulit dilupakan.',
            ],
            [
                'category' => 'Romansa',
                'title' => 'Milea Suara Dari Dilan',
                'author' => 'Pidi Baiq',
                'isbn' => '9786020851563',
                'synopsis' => 'Sudut pandang Dilan tentang masa remaja, cinta, dan perpisahan dengan Milea. Buku ini ringan dibaca, hangat, dan penuh kenangan khas masa sekolah.',
            ],
            [
                'category' => 'Sains',
                'title' => 'Cosmos',
                'author' => 'Carl Sagan',
                'isbn' => '9780345539434',
                'synopsis' => 'Ajakan menjelajah alam semesta, sejarah ilmu pengetahuan, dan posisi manusia di tengah keluasan kosmos. Cocok untuk pembaca yang ingin sains terasa dekat.',
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Dasar Pemrograman Web',
                'author' => 'Rani Setiawan',
                'isbn' => '',
                'synopsis' => 'Panduan awal membangun halaman web dari struktur HTML, gaya CSS, sampai logika dasar aplikasi. Materinya dibuat bertahap agar mudah diikuti pemula.',
            ],
            [
                'category' => 'Sejarah',
                'title' => 'Ronggeng Dukuh Paruk',
                'author' => 'Ahmad Tohari',
                'isbn' => '9789792201965',
                'synopsis' => 'Kisah Srintil dan Dukuh Paruk yang berubah oleh tradisi, cinta, dan gejolak zaman. Novel ini kuat dalam suasana desa serta konflik batin tokohnya.',
            ],
        ];
    @endphp

    <main class="page">
        <nav class="nav">
            <a class="brand" href="{{ route('landing') }}">PustakaKita</a>
            <div class="links">
                <a href="{{ route('landing') }}">Beranda</a>
                <a href="#katalog">Katalog</a>
            </div>
            <div class="auth">
                <a href="{{ route('user.login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            </div>
        </nav>

        <section class="hero">
            <div>
                <span class="pill">Platform Perpustakaan Digital #1</span>
                <h1>Pinjam buku kapan saja, tanpa ribet</h1>
                <p>Temukan koleksi yang kamu butuhkan, ajukan peminjaman dengan cepat, lalu pantau statusnya dari akun PustakaKita.</p>
                <div class="hero-actions">
                    <a class="btn" href="{{ route('user.login') }}">Masuk Katalog</a>
                    <a class="ghost" href="{{ route('register') }}">Daftar anggota</a>
                </div>
            </div>
            <aside class="best">
                <h2>Best Seller</h2>
                @foreach([
                    ['Cantik Itu Luka', 'Eka Kurniawan'],
                    ['Laut Bercerita', 'Leila S. Chudori'],
                    ['Milea Suara Dari Dilan', 'Pidi Baiq'],
                ] as [$title, $author])
                    <div class="best-item"><span><strong>{{ $title }}</strong><small>{{ $author }}</small></span><small class="status">Tersedia</small></div>
                @endforeach
            </aside>
        </section>

        <section class="section" id="katalog">
            <small>Katalog</small>
            <h2>Koleksi pilihan lengkap dengan sinopsis</h2>
            <div class="book-grid">
                @foreach($featuredBooks as $book)
                    <article class="book-card">
                        <div class="book-cover">
                            @if($book['isbn'])
                                <img class="real-cover" src="https://covers.openlibrary.org/b/isbn/{{ $book['isbn'] }}-L.jpg?default=false" alt="Cover {{ $book['title'] }}" onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
                            @endif
                            <div class="cover-art {{ $book['isbn'] ? 'cover-fallback' : '' }}">
                                <span>{{ $book['category'] }}</span>
                                <strong>{{ $book['title'] }}</strong>
                                <span>PustakaKita</span>
                            </div>
                        </div>
                        <div class="book-body">
                            <div class="book-meta">
                                <span>{{ $book['category'] }}</span>
                                <span>Tersedia</span>
                            </div>
                            <h3>{{ $book['title'] }}</h3>
                            <p>{{ $book['author'] }}</p>
                            <p class="synopsis">{{ $book['synopsis'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="section">
            <small>Cara Pinjam</small>
            <h2>Pinjam dalam 4 langkah</h2>
            <div class="step-grid">
                @foreach(['Cari buku', 'Pesan online', 'Ambil buku', 'Kembalikan'] as $step)
                    <div class="step"><b>{{ $loop->iteration }}</b><strong>{{ $step }}</strong><small>Ikuti alur peminjaman digital.</small></div>
                @endforeach
            </div>
        </section>

        <section class="cta">
            <div>
                <h2>Siap mulai meminjam?</h2>
                <p>Daftar akun, pilih buku, lalu pantau peminjaman dari dashboard user.</p>
            </div>
            <a class="btn" href="{{ route('register') }}">Daftar Sekarang</a>
        </section>

        <footer class="contact">
            <div>
                <strong>PustakaKita</strong>
                <span>Perpustakaan digital untuk katalog, peminjaman, dan pengembalian buku.</span>
            </div>
            <div class="contact-card">
                <b>Alamat</b>
                <span>Jl. Kenangan No. 12, Bogor Tengah, Kota Bogor</span>
            </div>
            <div class="contact-card">
                <b>Kontak</b>
                <span>0896-9901-3439</span>
                <span>pustakakita@mail.com</span>
            </div>
        </footer>
    </main>
</body>
</html>
