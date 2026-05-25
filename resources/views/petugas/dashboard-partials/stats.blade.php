<div class="card hero">
    <h2>Selamat datang, {{ auth()->user()->name }}</h2>
    <p>Ringkasan perpustakaan hari ini ditampilkan secara cepat agar keputusan operasional lebih mudah diambil.</p>
    <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:18px">
        <a class="btn" href="{{ route('petugas.books.create') }}">Tambah Buku</a>
        <a class="btn soft" href="{{ route('petugas.borrowings.index') }}">Cek Peminjaman</a>
    </div>
</div>

<div class="grid grid-4" style="margin-top:18px">
    <div class="card panel stat"><strong>{{ $totalBooks }}</strong><span>Total buku</span></div>
    <div class="card panel stat"><strong>{{ $totalUsers }}</strong><span>Total user</span></div>
    <div class="card panel stat"><strong>{{ $totalBorrowings }}</strong><span>Total peminjaman</span></div>
    <div class="card panel stat"><strong>{{ $totalReturns }}</strong><span>Total pengembalian</span></div>
    <div class="card panel stat"><strong>{{ $availableBooks }}</strong><span>Buku tersedia</span></div>
    <div class="card panel stat"><strong>{{ $borrowedBooks }}</strong><span>Buku dipinjam</span></div>
    <div class="card panel stat"><strong>{{ $pendingBorrowings }}</strong><span>Menunggu approval</span></div>
</div>

<div class="grid grid-2" style="margin-top:18px">
    <div class="card panel">
        <h2 style="margin-top:0">Grafik Statistik</h2>
        <div style="display:grid;gap:13px">
            @foreach(['Buku' => $totalBooks, 'User' => $totalUsers, 'Pinjam' => $totalBorrowings, 'Kembali' => $totalReturns] as $label => $value)
                <div>
                    <div style="display:flex;justify-content:space-between;font-weight:800"><span>{{ $label }}</span><span>{{ $value }}</span></div>
                    <div style="height:12px;border-radius:999px;background:var(--soft);overflow:hidden"><div style="width:{{ min(100, $value * 8) }}%;height:100%;background:linear-gradient(90deg,var(--brown-dark),var(--brown))"></div></div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card panel">
        <h2 style="margin-top:0">Aktivitas Terbaru</h2>
        <div class="grid">
            @forelse($activities as $activity)
                <div style="display:flex;justify-content:space-between;gap:12px;border-bottom:1px solid var(--line);padding-bottom:10px">
                    <div><strong>{{ $activity->user->name }}</strong><div class="muted">{{ $activity->book->title }}</div></div>
                    <span class="badge {{ $activity->status === 'menunggu' ? 'warn' : 'success' }}">{{ $activity->status }}</span>
                </div>
            @empty
                <div class="empty">Belum ada aktivitas peminjaman.</div>
            @endforelse
        </div>
    </div>
</div>
