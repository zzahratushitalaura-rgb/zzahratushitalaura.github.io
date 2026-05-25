@php
    $stats = [
        ['Total Buku', $totalBooks, 'Koleksi aktif di perpustakaan', 'BK', '#5b0303'],
        ['Pengguna', $totalUsers, 'Akun anggota terdaftar', 'US', '#15605e'],
        ['Peminjaman', $totalBorrowings, 'Semua transaksi pinjam', 'PJ', '#8a4540'],
        ['Pengembalian', $totalReturns, 'Buku yang sudah kembali', 'KB', '#2f6f4e'],
        ['Tersedia', $availableBooks, 'Buku siap dipinjam', 'OK', '#198754'],
        ['Dipinjam', $borrowedBooks, 'Buku sedang dipinjam', 'DP', '#b7791f'],
        ['Menunggu', $pendingBorrowings, 'Butuh persetujuan', '!', '#bd3131'],
        ['Kategori', $totalCategories, 'Kelompok koleksi', 'KT', '#6d4a96'],
    ];

    $bars = [
        'Buku' => $totalBooks,
        'Pengguna' => $totalUsers,
        'Peminjaman' => $totalBorrowings,
        'Pengembalian' => $totalReturns,
    ];

    $quickActions = [
        ['Tambah Buku', 'Masukkan koleksi baru', 'TB', route('books.create')],
        ['Kelola User', 'Atur akun anggota', 'US', route('users.index', ['role' => 'user'])],
        ['Data Petugas', 'Pantau akses staf', 'PT', route('users.index', ['role' => 'petugas'])],
        ['Laporan', 'Lihat rekap sistem', 'LP', route('reports.index')],
    ];
@endphp

<section class="admin-hero">
    <div>
        <span>Dashboard Admin</span>
        <h2>Selamat datang, {{ auth()->user()->name }}</h2>
        <p>Pantau koleksi, anggota, peminjaman, dan ulasan dalam satu ruang kerja yang ringkas.</p>
        <div class="admin-actions">
            <a class="btn" href="{{ route('books.create') }}">Tambah Buku</a>
            <a class="btn soft" href="{{ route('users.index', ['role' => 'user']) }}">Data Pengguna</a>
            <a class="btn soft" href="{{ route('reports.index') }}">Lihat Laporan</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="admin-hero-logout" type="submit">Logout</button>
            </form>
        </div>
    </div>
    <aside>
        <strong>{{ $pendingBorrowings }}</strong>
        <span>Pengajuan menunggu approval</span>
        <a href="{{ route('borrowings.index') }}">Cek sekarang</a>
    </aside>
</section>

<section class="admin-quick-grid">
    @foreach($quickActions as [$label, $hint, $icon, $url])
        <a class="admin-quick-card" href="{{ $url }}">
            <span>{{ $icon }}</span>
            <div>
                <strong>{{ $label }}</strong>
                <small>{{ $hint }}</small>
            </div>
        </a>
    @endforeach
</section>

<section class="admin-stat-grid">
    @foreach($stats as [$label, $value, $hint, $icon, $accent])
        <article class="admin-stat-card" style="--stat-accent: {{ $accent }}">
            <div class="admin-stat-icon">{{ $icon }}</div>
            <span>{{ $label }}</span>
            <strong>{{ $value }}</strong>
            <small>{{ $hint }}</small>
        </article>
    @endforeach
</section>

<section class="admin-dashboard-grid">
    <article class="admin-panel">
        <div class="admin-panel-head">
            <div>
                <span>Statistik</span>
                <h3>Ringkasan Operasional</h3>
            </div>
        </div>
        <div class="admin-bars">
            @foreach($bars as $label => $value)
                <div>
                    <div class="admin-bar-label"><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
                    <div class="admin-bar-track"><i style="width: {{ min(100, max(8, $value * 8)) }}%"></i></div>
                </div>
            @endforeach
        </div>
    </article>

    <article class="admin-panel">
        <div class="admin-panel-head">
            <div>
                <span>Aktivitas</span>
                <h3>Terbaru</h3>
            </div>
            <a href="{{ route('borrowings.index') }}">Semua</a>
        </div>
        <div class="admin-activity-list">
            @forelse($activities as $activity)
                <div class="admin-activity">
                    <b>{{ strtoupper(substr($activity->user->name, 0, 1)) }}</b>
                    <div>
                        <strong>{{ $activity->user->name }}</strong>
                        <span>{{ $activity->book->title }}</span>
                    </div>
                    <em class="{{ $activity->status === 'menunggu' ? 'warn' : 'ok' }}">{{ $activity->status }}</em>
                </div>
            @empty
                <div class="empty">Belum ada aktivitas peminjaman.</div>
            @endforelse
        </div>
    </article>
</section>
